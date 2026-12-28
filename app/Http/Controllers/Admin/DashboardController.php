<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\LaundryService;
use App\Models\Order;
use App\Models\PickupDelivery;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pending_orders' => Order::where('status', Order::STATUS_PENDING)->count(),
            'confirmed_orders' => Order::where('status', Order::STATUS_CONFIRMED)->count(),
            'completed_orders' => Order::where('status', Order::STATUS_COMPLETED)->count(),
            'total_services' => LaundryService::count(),
            'active_promotions' => Promotion::active()->count(),
            'pending_pickups' => PickupDelivery::where('pickup_status', PickupDelivery::STATUS_PENDING)
                ->orWhere('delivery_status', PickupDelivery::STATUS_PENDING)
                ->count(),
            'total_testimonials' => Testimonial::count(),
            'total_galleries' => Gallery::count(),
            'total_faqs' => Faq::count(),
        ];

        $recentOrders = Order::with('pickupDelivery')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
