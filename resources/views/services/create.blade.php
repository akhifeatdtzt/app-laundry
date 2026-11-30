@extends('layouts.app')

@section('title', 'Tambah Layanan - Manajemen Laundry')
@section('header', 'Tambah Layanan Laundry')

@section('content')
    <div class="max-w-2xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form action="{{ route('services.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Layanan</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Contoh: Cuci Setrika" required
                       class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="price_per_kg" class="block text-sm font-medium text-slate-700 mb-1.5">Harga per Kg (Rp)</label>
                    <input type="number" name="price_per_kg" id="price_per_kg" value="{{ old('price_per_kg') }}" placeholder="Contoh: 7000" min="1000" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('price_per_kg') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="estimated_days" class="block text-sm font-medium text-slate-700 mb-1.5">Estimasi Pengerjaan (Hari)</label>
                    <input type="number" name="estimated_days" id="estimated_days" value="{{ old('estimated_days', 2) }}" min="1" max="30" required
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('estimated_days') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Simpan Layanan
                </button>
                <a href="{{ route('services.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection