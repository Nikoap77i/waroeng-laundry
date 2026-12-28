<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('orderDetails.laundryService')
            ->whereIn('status', [Order::STATUS_CONFIRMED, Order::STATUS_PROCESSING])
            ->orderBy('created_at')
            ->get();

        return view('public.queue', compact('orders'));
    }
}
