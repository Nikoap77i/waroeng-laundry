<?php

namespace App\Http\Controllers;

use App\Http\Requests\Public\AddToCartRequest;
use App\Http\Requests\Public\UpdateCartRequest;
use App\Models\LaundryService;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $summary = $this->buildCartSummary();

        $addonServices = LaundryService::with('category')
            ->active()
            ->whereHas('category', fn ($q) => $q->where('is_addon', true))
            ->get();

        $activePromotions = Promotion::active()->orderByDesc('discount')->get();
        $lipatService = LaundryService::active()->where('name', 'like', '%Lipat%')->first();
        $selfServices = LaundryService::active()->where('pricing_type', LaundryService::PRICING_PER_USE)->get();

        return view('public.cart', array_merge($summary, compact(
            'addonServices',
            'activePromotions',
            'lipatService',
            'selfServices'
        )));
    }

    public function store(AddToCartRequest $request): RedirectResponse|JsonResponse
    {
        $service = LaundryService::with('category')->active()->findOrFail($request->validated('laundry_service_id'));
        $quantity = (float) $request->validated('quantity');
        $notes = $request->validated('notes');

        $cart = session('cart', []);
        $key = (string) $service->id;

        if (isset($cart[$key])) {
            $newQty = $service->isPerKg()
                ? round($cart[$key]['quantity'] + $quantity, 1)
                : (int) ($cart[$key]['quantity'] + $quantity);

            if ($service->isPerKg() && $service->max_weight && $newQty > (float) $service->max_weight) {
                return back()->withErrors(['quantity' => "Total berat untuk {$service->name} maksimal {$service->max_weight} kg."]);
            }

            $cart[$key]['quantity'] = $newQty;
            if ($notes) {
                $cart[$key]['notes'] = $notes;
            }
        } else {
            $cart[$key] = [
                'laundry_service_id' => $service->id,
                'name' => $service->name,
                'pricing_type' => $service->pricing_type,
                'is_addon' => $service->isAddon(),
                'unit' => $service->unit,
                'estimated_time' => $service->estimated_time,
                'price' => (float) $service->price,
                'extra_kg_price' => $service->extra_kg_price !== null ? (float) $service->extra_kg_price : null,
                'max_weight' => $service->max_weight !== null ? (float) $service->max_weight : null,
                'package_weight' => $service->package_weight,
                'package_price' => $service->package_price !== null ? (float) $service->package_price : null,
                'quantity' => $quantity,
                'notes' => $notes,
            ];
        }

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json($this->buildCartSummary());
        }

        return redirect()->route('cart.index')
            ->with('success', "{$service->name} ditambahkan ke keranjang.");
    }

    public function update(UpdateCartRequest $request, string $key): RedirectResponse|JsonResponse
    {
        $cart = session('cart', []);

        if (! isset($cart[$key])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Item tidak ditemukan.'], 404);
            }

            return redirect()->route('cart.index')->withErrors(['cart' => 'Item keranjang tidak ditemukan.']);
        }

        $cart[$key]['quantity'] = (float) $request->validated('quantity');
        if ($request->has('notes')) {
            $cart[$key]['notes'] = $request->validated('notes');
        }

        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json($this->buildCartSummary());
        }

        return redirect()->route('cart.index')->with('success', 'Jumlah item keranjang diperbarui.');
    }

    public function selectPromo(Request $request): RedirectResponse|JsonResponse
    {
        $promoId = $request->input('promotion_id');

        if (blank($promoId)) {
            session()->forget('cart_promo_id');
        } else {
            $promo = Promotion::active()->find($promoId);
            if ($promo) {
                session(['cart_promo_id' => $promo->id]);
            } else {
                session()->forget('cart_promo_id');
            }
        }

        if ($request->expectsJson()) {
            return response()->json($this->buildCartSummary());
        }

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, string $key): RedirectResponse|JsonResponse
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        if ($request->expectsJson()) {
            return response()->json($this->buildCartSummary());
        }

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    private function buildCartSummary(): array
    {
        $rawCart = session('cart', []);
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
            $billedWeight = $service->isPerKg() ? $service->calculateBilledWeight($qty) : null;
            $lineSubtotal = $service->calculatePrice($qty);
            $subtotal += $lineSubtotal;

            if (! $service->isAddon()) {
                $hasMainService = true;
            }
            if ($service->isSelfService()) {
                $hasSelfService = true;
            }

            $cart[$key] = [
                'laundry_service_id' => $service->id,
                'name' => $service->name,
                'pricing_type' => $service->pricing_type,
                'is_addon' => $service->isAddon(),
                'unit' => $service->unit,
                'estimated_time' => $service->estimated_time,
                'price' => (float) $service->price,
                'extra_kg_price' => $service->extra_kg_price !== null ? (float) $service->extra_kg_price : null,
                'max_weight' => $service->max_weight !== null ? (float) $service->max_weight : null,
                'package_weight' => $service->package_weight,
                'package_price' => $service->package_price !== null ? (float) $service->package_price : null,
                'quantity' => $qty,
                'billed_weight' => $billedWeight,
                'subtotal' => $lineSubtotal,
                'notes' => $item['notes'] ?? null,
            ];
        }

        $selectedPromoId = session('cart_promo_id');
        $selectedPromo = $selectedPromoId ? Promotion::active()->find($selectedPromoId) : null;
        if (! $selectedPromo) {
            session()->forget('cart_promo_id');
        }

        $discountAmount = $selectedPromo
            ? min((float) $selectedPromo->discount, $subtotal)
            : 0.0;
        $total = max(0.0, $subtotal - $discountAmount);

        return compact(
            'cart',
            'subtotal',
            'selectedPromo',
            'discountAmount',
            'total',
            'hasMainService',
            'hasSelfService'
        );
    }
}
