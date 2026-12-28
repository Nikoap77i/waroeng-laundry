<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $galleries = Gallery::with('category')->latest()->take(3)->get();

        return view('public.about', compact('galleries'));
    }
}
