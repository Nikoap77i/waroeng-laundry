<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $categoryId = $request->input('category');
        $categories = GalleryCategory::orderBy('name')->get();

        $galleries = Gallery::with('category')
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(12, ['*'], 'gallery_page')
            ->withQueryString();

        return view('public.gallery', compact('categories', 'galleries', 'categoryId'));
    }
}
