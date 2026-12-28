<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::active()
            ->orderBy('category')
            ->latest()
            ->get()
            ->groupBy('category');

        return view('public.faq', compact('faqs'));
    }
}
