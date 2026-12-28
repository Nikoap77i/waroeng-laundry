<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::active()
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('public.testimonials', compact('testimonials'));
    }
}
