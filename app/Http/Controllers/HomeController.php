<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Gallery;
use App\Models\LaundryService;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredServices = LaundryService::with('category')
            ->active()
            ->featured()
            ->latest()
            ->get();

        $promotions = Promotion::active()
            ->latest()
            ->paginate(3, ['*'], 'promo_page')
            ->withQueryString();

        $faqCategories = Faq::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $testimonials = Testimonial::active()
            ->latest()
            ->get();

        $heroGallery = Gallery::latest()->first();

        return view('public.home', compact(
            'featuredServices',
            'promotions',
            'faqCategories',
            'testimonials',
            'heroGallery'
        ));
    }
}
