<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::active()
            ->orderByDesc('discount')
            ->paginate(6)
            ->withQueryString();

        return view('public.promotions', compact('promotions'));
    }
}
