<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::latest()->paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price_per_kg' => ['required', 'integer', 'min:1000'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'price_per_kg.required' => 'Harga per kilogram wajib diisi.',
            'price_per_kg.min' => 'Harga minimal Rp 1.000.',
            'estimated_days.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimated_days.min' => 'Estimasi pengerjaan minimal 1 hari.',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan laundry berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price_per_kg' => ['required', 'integer', 'min:1000'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'price_per_kg.required' => 'Harga per kilogram wajib diisi.',
            'price_per_kg.min' => 'Harga minimal Rp 1.000.',
            'estimated_days.required' => 'Estimasi pengerjaan wajib diisi.',
            'estimated_days.min' => 'Estimasi pengerjaan minimal 1 hari.',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan laundry berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->transactions()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Layanan laundry berhasil dihapus.');
    }
}