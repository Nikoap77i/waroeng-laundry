<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLaundryServiceRequest;
use App\Http\Requests\Admin\UpdateLaundryServiceRequest;
use App\Models\LaundryService;
use App\Models\ServiceCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaundryServiceController extends Controller
{
    public function index(): View
    {
        $services = LaundryService::with('category')->latest()->paginate(10);

        return view('admin.laundry-services.index', compact('services'));
    }

    public function create(): View
    {
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.laundry-services.create', compact('categories'));
    }

    public function store(StoreLaundryServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        LaundryService::create($data);

        return redirect()->route('admin.laundry-services.index')
            ->with('success', 'Layanan laundry berhasil ditambahkan.');
    }

    public function edit(LaundryService $laundryService): View
    {
        $categories = ServiceCategory::orderBy('name')->get();

        return view('admin.laundry-services.edit', compact('laundryService', 'categories'));
    }

    public function update(UpdateLaundryServiceRequest $request, LaundryService $laundryService): RedirectResponse
    {
        $data = $request->validated();
        $data['is_featured'] = $request->boolean('is_featured');
        $laundryService->update($data);

        return redirect()->route('admin.laundry-services.index')
            ->with('success', 'Layanan laundry berhasil diperbarui.');
    }

    public function destroy(LaundryService $laundryService): RedirectResponse
    {
        if ($laundryService->orderDetails()->exists()) {
            return back()->with('error', 'Layanan pernah dipesan dan tidak dapat dihapus. Silakan nonaktifkan status layanan.');
        }

        $laundryService->delete();

        return redirect()->route('admin.laundry-services.index')
            ->with('success', 'Layanan laundry berhasil dihapus.');
    }
}
