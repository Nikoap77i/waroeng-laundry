<?php

namespace App\Http\Controllers;

use App\Models\LaundryService;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaundryServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));
        $categoryId = $request->input('category');

        $applySearch = function ($query) use ($search) {
            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            }
        };

        $categories = ServiceCategory::main()->orderBy('name')->get();

        $services = LaundryService::with('category')
            ->active()
            ->whereHas('category', fn ($q) => $q->where('is_addon', false))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->tap($applySearch)
            ->latest()
            ->paginate(8, ['*'], 'service_page')
            ->withQueryString();

        return view('public.services', compact('categories', 'services', 'search', 'categoryId'));
    }
}
