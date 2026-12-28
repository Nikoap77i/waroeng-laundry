<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\CheckoutRequest;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\PickupDelivery;
use App\Models\Promotion;
use App\Services\ScheduleHelper;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $rawCart = session('cart', []);

        if (empty($rawCart)) {
            return redirect()->route('services.index')
                ->withErrors(['cart' => 'Keranjang Anda masih kosong. Silakan pilih layanan laundry terlebih dahulu.']);
        }

        $serviceIds = collect($rawCart)->pluck('laundry_service_id')->all();
        $services = LaundryService::with('category')->active()->whereIn('id', $serviceIds)->get()->keyBy('id');

        $cart = [];
        $subtotal = 0.0;
        $hasMainService = false;
        $hasSelfService = false;

        foreach ($rawCart as $key => $item) {
            $service = $services->get($item['laundry_service_id']);
            if (! $service) {
                continue;
            }
            $qty = (float) $item['quantity'];
            $lineSubtotal = $service->calculatePrice($qty);
            $subtotal += $lineSubtotal;
            if (! $service->isAddon()) {
                $hasMainService = true;
            }
            if ($service->isSelfService()) {
                $hasSelfService = true;
            }
            $cart[$key] = array_merge($item, [
                'billed_weight' => $service->isPerKg() ? $service->calculateBilledWeight($qty) : null,
                'subtotal' => $lineSubtotal,
            ]);
        }

        if (! $hasMainService) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Minimal satu layanan utama harus dipilih. Add-on tidak dapat dipesan sendiri.']);
        }

        $selectedPromoId = session('cart_promo_id');
        $activePromo = $selectedPromoId ? Promotion::active()->find($selectedPromoId) : null;
        $discountAmount = $activePromo ? min((float) $activePromo->discount, $subtotal) : 0.0;
        $total = max(0.0, $subtotal - $discountAmount);

        $slotsToday = ScheduleHelper::slotsForDate(now());

        return view('public.checkout', compact(
            'cart',
            'subtotal',
            'activePromo',
            'discountAmount',
            'total',
            'hasSelfService',
            'slotsToday'
        ));
    }

    public function store(CheckoutRequest $request): RedirectResponse|JsonResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('services.index')
                ->withErrors(['cart' => 'Keranjang kosong. Silakan pilih minimal satu layanan laundry.']);
        }

        $data = $request->validated();
        $phone = $this->normalizePhone($data['phone']);
        $promoId = $data['promotion_id'] ?? session('cart_promo_id');

        $order = DB::transaction(function () use ($cart, $data, $phone, $promoId) {
            $serviceIds = collect($cart)->pluck('laundry_service_id')->all();
            $services = LaundryService::with('category')->active()->whereIn('id', $serviceIds)->get()->keyBy('id');

            if ($services->isEmpty()) {
                abort(422, 'Layanan yang dipilih tidak tersedia.');
            }

            $subtotalPrice = 0.0;
            $itemsToInsert = [];

            foreach ($cart as $item) {
                $service = $services->get($item['laundry_service_id']);
                if (! $service) {
                    continue;
                }

                $qty = (float) $item['quantity'];
                $billedWeight = $service->isPerKg() ? $service->calculateBilledWeight($qty) : null;
                $subtotal = $service->calculatePrice($qty);
                $subtotalPrice += $subtotal;

                $itemsToInsert[] = [
                    'laundry_service_id' => $service->id,
                    'quantity' => $qty,
                    'billed_weight' => $billedWeight,
                    'price' => (float) $service->price,
                    'subtotal' => $subtotal,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            if (empty($itemsToInsert)) {
                abort(422, 'Minimal satu layanan aktif harus dipilih.');
            }

            $promotion = $promoId ? Promotion::active()->find($promoId) : null;
            $discountAmount = $promotion
                ? min((float) $promotion->discount, $subtotalPrice)
                : 0.0;
            $totalPrice = max(0.0, round($subtotalPrice - $discountAmount, 2));

            $serviceType = ($data['area'] === 'lidah_kulon' && ! empty($data['service_type']))
                ? $data['service_type']
                : null;
            $needsPickup = in_array($serviceType, [PickupDelivery::TYPE_PICKUP, PickupDelivery::TYPE_PICKUP_DELIVERY], true);
            $needsDelivery = in_array($serviceType, [PickupDelivery::TYPE_DELIVERY, PickupDelivery::TYPE_PICKUP_DELIVERY], true);

            $arrivalAt = (! $needsPickup && ! empty($data['arrival_date']) && ! empty($data['arrival_time']))
                ? Carbon::parse("{$data['arrival_date']} {$data['arrival_time']}")
                : null;

            $order = Order::create([
                'order_code' => $this->generateOrderCode(),
                'customer_name' => $data['customer_name'],
                'phone' => $phone,
                'address' => $data['address'],
                'subtotal_price' => $subtotalPrice,
                'promotion_id' => $promotion?->id,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'status' => Order::STATUS_PENDING,
                'notes' => $data['notes'] ?? null,
                'arrival_at' => $arrivalAt,
            ]);

            foreach ($itemsToInsert as $line) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'laundry_service_id' => $line['laundry_service_id'],
                    'quantity' => $line['quantity'],
                    'billed_weight' => $line['billed_weight'],
                    'price' => $line['price'],
                    'subtotal' => $line['subtotal'],
                    'notes' => $line['notes'],
                ]);
            }

            if ($serviceType !== null) {
                PickupDelivery::create([
                    'order_id' => $order->id,
                    'service_type' => $serviceType,
                    'pickup_address' => $needsPickup ? $data['pickup_address'] : null,
                    'delivery_address' => $needsDelivery ? $data['delivery_address'] : null,
                    'pickup_date' => $needsPickup ? Carbon::parse($data['pickup_date'])->startOfDay() : null,
                    'pickup_slot' => $needsPickup ? $data['pickup_slot'] : null,
                    'delivery_date' => $needsDelivery ? Carbon::parse($data['delivery_date'])->startOfDay() : null,
                    'delivery_slot' => $needsDelivery ? $data['delivery_slot'] : null,
                    'pickup_status' => $needsPickup ? PickupDelivery::STATUS_PENDING : null,
                    'delivery_status' => $needsDelivery ? PickupDelivery::STATUS_PENDING : null,
                    'pickup_fee' => 0,
                    'deliver_fee' => 0,
                    'notes' => $data['notes'] ?? null,
                ]);
            }

            return $order->load(['orderDetails.laundryService', 'promotion', 'pickupDelivery']);
        });

        session()->forget(['cart', 'cart_promo_id']);

        $whatsappNumber = $this->normalizePhone((string) config('waroeng.whatsapp_number'));
        $message = $this->buildWhatsAppSummary($order);
        $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . urlencode($message);

        session()->flash('order_success', [
            'order_code' => $order->order_code,
            'whatsapp_url' => $whatsappUrl,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'order_code' => $order->order_code,
                'whatsapp_url' => $whatsappUrl,
                'redirect_url' => route('home'),
            ]);
        }

        return redirect()->route('home');
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    private function generateOrderCode(): string
    {
        $prefix = 'WL-' . now()->format('Ymd') . '-';

        do {
            $code = $prefix . strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function buildWhatsAppSummary(Order $order): string
    {
        $lines = [
            "Halo Waroeng Laundry, saya ingin konfirmasi pesanan:",
            "Kode Pesanan: {$order->order_code}",
            "Nama: {$order->customer_name}",
            "WhatsApp: {$order->phone}",
            "Alamat: {$order->address}",
            "",
            "Rincian Layanan:",
        ];

        foreach ($order->orderDetails as $detail) {
            $qty = rtrim(rtrim((string) $detail->quantity, '0'), '.');
            $service = $detail->laundryService;
            $name = $service?->name ?? 'Layanan';
            $unit = $service?->unit ?? '';
            $sub = number_format((float) $detail->subtotal, 0, ',', '.');

            if ($detail->billed_weight) {
                $lines[] = "- {$name} ({$qty} kg, ditagih {$detail->billed_weight} kg) = Rp {$sub}";
            } else {
                $lines[] = "- {$name} ({$qty} {$unit}) = Rp {$sub}";
            }
        }

        $lines[] = "";
        $lines[] = "Subtotal: Rp " . number_format((float) $order->subtotal_price, 0, ',', '.');

        if ((float) $order->discount_amount > 0) {
            $promoTitle = $order->promotion?->title ?? 'Promo';
            $lines[] = "Potongan ({$promoTitle}): - Rp " . number_format((float) $order->discount_amount, 0, ',', '.');
        }

        $lines[] = "Estimasi Total: Rp " . number_format((float) $order->total_price, 0, ',', '.');

        if ($order->arrival_at) {
            $lines[] = "Jam Kedatangan di Outlet: " . $order->arrival_at->format('d M Y, H:i') . " WIB";
        }

        if ($order->pickupDelivery) {
            $pd = $order->pickupDelivery;
            $typeLabel = match ($pd->service_type) {
                PickupDelivery::TYPE_PICKUP => 'Penjemputan (Gratis - Lidah Kulon)',
                PickupDelivery::TYPE_DELIVERY => 'Pengantaran (Gratis - Lidah Kulon)',
                PickupDelivery::TYPE_PICKUP_DELIVERY => 'Jemput & Antar (Gratis - Lidah Kulon)',
                default => $pd->service_type,
            };
            $lines[] = "Antar-Jemput: {$typeLabel}";
            if ($pd->pickup_date) {
                $lines[] = "Jadwal Jemput: " . $pd->pickup_date->format('d M Y') . " - " . ScheduleHelper::slotLabel($pd->pickup_slot, $pd->pickup_date);
            }
            if ($pd->delivery_date) {
                $lines[] = "Jadwal Antar: " . $pd->delivery_date->format('d M Y') . " - " . ScheduleHelper::slotLabel($pd->delivery_slot, $pd->delivery_date);
            }
        }

        if ($order->notes) {
            $lines[] = "Catatan: {$order->notes}";
        }

        $lines[] = "";
        $lines[] = "*Harga di website bersifat estimasi. Harga pasti akan diinformasikan admin melalui WhatsApp atau langsung di outlet.*";

        return implode("\n", $lines);
    }
}
