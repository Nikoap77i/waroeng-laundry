<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateArrivalRequest;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\UpdatePickupDeliveryRequest;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\PickupDelivery;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $search = trim((string) $request->input('search'));
        $deliveryCategory = $request->input('delivery_category');
        $pickupDate = $request->input('pickup_date');
        $pickupSlot = $request->input('pickup_slot');
        $deliveryDate = $request->input('delivery_date');
        $deliverySlot = $request->input('delivery_slot');

        $query = Order::with('pickupDelivery')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('order_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            }))
            ->when($deliveryCategory, function ($q) use ($deliveryCategory) {
                if ($deliveryCategory === 'self_dropoff') {
                    $q->whereDoesntHave('pickupDelivery');
                } elseif (in_array($deliveryCategory, PickupDelivery::SERVICE_TYPES, true)) {
                    $q->whereHas('pickupDelivery', fn ($pd) => $pd->where('service_type', $deliveryCategory));
                }
            })
            ->when($pickupDate || $pickupSlot, function ($q) use ($pickupDate, $pickupSlot) {
                $q->whereHas('pickupDelivery', function ($pd) use ($pickupDate, $pickupSlot) {
                    $pd->whereIn('service_type', [PickupDelivery::TYPE_PICKUP, PickupDelivery::TYPE_PICKUP_DELIVERY]);
                    if ($pickupDate) {
                        $pd->whereDate('pickup_date', $pickupDate);
                    }
                    if ($pickupSlot) {
                        $pd->where('pickup_slot', $pickupSlot);
                    }
                });
            })
            ->when($deliveryDate || $deliverySlot, function ($q) use ($deliveryDate, $deliverySlot) {
                $q->whereHas('pickupDelivery', function ($pd) use ($deliveryDate, $deliverySlot) {
                    $pd->whereIn('service_type', [PickupDelivery::TYPE_DELIVERY, PickupDelivery::TYPE_PICKUP_DELIVERY]);
                    if ($deliveryDate) {
                        $pd->whereDate('delivery_date', $deliveryDate);
                    }
                    if ($deliverySlot) {
                        $pd->where('delivery_slot', $deliverySlot);
                    }
                });
            });

        $hasScheduleFilter = $pickupDate || $pickupSlot || $deliveryDate || $deliverySlot;

        if ($hasScheduleFilter) {
            $query->leftJoin('pickup_deliveries as pd_sort', 'orders.id', '=', 'pd_sort.order_id')
                ->select('orders.*');

            if ($pickupDate || $pickupSlot) {
                $query->orderBy('pd_sort.pickup_date')
                    ->orderByRaw("CASE pd_sort.pickup_slot WHEN 'pagi' THEN 1 WHEN 'siang' THEN 2 WHEN 'sore' THEN 3 WHEN 'malam' THEN 4 ELSE 5 END");
            }
            if ($deliveryDate || $deliverySlot) {
                $query->orderBy('pd_sort.delivery_date')
                    ->orderByRaw("CASE pd_sort.delivery_slot WHEN 'pagi' THEN 1 WHEN 'siang' THEN 2 WHEN 'sore' THEN 3 WHEN 'malam' THEN 4 ELSE 5 END");
            }
        } else {
            $query->latest('orders.created_at');
        }

        $orders = $query->paginate(12)->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'status',
            'search',
            'deliveryCategory',
            'pickupDate',
            'pickupSlot',
            'deliveryDate',
            'deliverySlot'
        ));
    }

    public function show(Order $order): View
    {
        $order->load(['orderDetails.laundryService', 'promotion', 'pickupDelivery']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = $request->validated('status');

        if (! $order->canTransitionTo($newStatus)) {
            return back()->with('error', "Status pesanan tidak dapat diubah dari {$order->status} ke {$newStatus}.");
        }

        $order->update(['status' => $newStatus]);

        return back()->with('success', "Status pesanan {$order->order_code} diperbarui menjadi {$newStatus}.");
    }

    public function markArrived(Order $order): RedirectResponse
    {
        $order->update(['arrived_at' => now()]);

        return back()->with('success', "Kedatangan pelanggan untuk {$order->order_code} dicatat.");
    }

    public function markExpired(Order $order): RedirectResponse
    {
        if (! in_array($order->status, [Order::STATUS_PENDING, Order::STATUS_CONFIRMED], true)) {
            return back()->with('error', 'Hanya pesanan Pending atau Confirmed yang dapat ditandai Expired.');
        }

        $order->update(['status' => Order::STATUS_EXPIRED]);

        return back()->with('success', "Pesanan {$order->order_code} ditandai sebagai Expired.");
    }

    public function updateArrival(UpdateArrivalRequest $request, Order $order): RedirectResponse
    {
        $arrivalAt = Carbon::parse($request->validated('arrival_date') . ' ' . $request->validated('arrival_time'));

        $updates = ['arrival_at' => $arrivalAt];
        if ($order->status === Order::STATUS_EXPIRED) {
            $updates['status'] = Order::STATUS_PENDING;
        }

        $order->update($updates);

        return back()->with('success', 'Jam kedatangan berhasil diperbarui.');
    }

    public function updateDetailWeight(Request $request, Order $order, OrderDetail $orderDetail): RedirectResponse
    {
        if ($orderDetail->order_id !== $order->id) {
            abort(404);
        }

        $request->merge([
            'quantity' => str_replace(',', '.', (string) $request->input('quantity')),
        ]);

        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.1', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $orderDetail, $validated) {
            $service = $orderDetail->laundryService;
            $qty = (float) $validated['quantity'];
            $billedWeight = $service && $service->isPerKg() ? $service->calculateBilledWeight($qty) : null;
            $subtotal = $service ? $service->calculatePrice($qty) : round((float) $orderDetail->price * $qty, 2);

            $orderDetail->update([
                'quantity' => $qty,
                'billed_weight' => $billedWeight,
                'subtotal' => $subtotal,
            ]);

            $order->load(['orderDetails', 'promotion']);
            $newSubtotal = (float) $order->orderDetails->sum('subtotal');
            $discount = $order->promotion ? min((float) $order->promotion->discount, $newSubtotal) : (float) $order->discount_amount;
            $discount = min($discount, $newSubtotal);
            $newTotal = max(0, round($newSubtotal - $discount, 2));

            $order->update([
                'subtotal_price' => $newSubtotal,
                'discount_amount' => $discount,
                'total_price' => $newTotal,
            ]);
        });

        return back()->with('success', 'Berat/jumlah dan total pesanan berhasil dihitung ulang.');
    }

    public function updatePickupDelivery(UpdatePickupDeliveryRequest $request, Order $order): RedirectResponse
    {
        if (! $order->pickupDelivery) {
            return back()->with('error', 'Pesanan ini tidak memiliki data antar-jemput.');
        }

        $data = $request->validated();
        if (! empty($data['pickup_date'])) {
            $data['pickup_date'] = Carbon::parse($data['pickup_date'])->startOfDay();
        }
        if (! empty($data['delivery_date'])) {
            $data['delivery_date'] = Carbon::parse($data['delivery_date'])->startOfDay();
        }

        $order->pickupDelivery->update($data);

        return back()->with('success', 'Jadwal & status antar-jemput berhasil diperbarui.');
    }

    public function destroyPickupDelivery(Order $order): RedirectResponse
    {
        if (! $order->pickupDelivery) {
            return back()->with('error', 'Pesanan ini tidak memiliki data antar-jemput.');
        }

        $order->pickupDelivery->delete();

        return back()->with('success', 'Data antar-jemput dihapus (di luar area / dibatalkan).');
    }
}
