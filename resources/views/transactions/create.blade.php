@extends('layouts.app')

@section('title', 'Tambah Transaksi - Manajemen Laundry')
@section('header', 'Buat Transaksi Laundry Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-xl border border-slate-200 shadow-xs p-6">
        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Pilih Pelanggan -->
                <div>
                    <label for="customer_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pelanggan</label>
                    <select name="customer_id" id="customer_id" required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Pilih Layanan -->
                <div>
                    <label for="service_id" class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Layanan</label>
                    <select name="service_id" id="service_id" required onchange="calculateTransaction()"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="" data-price="0" data-days="0">-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}"
                                    data-price="{{ $service->price_per_kg }}"
                                    data-days="{{ $service->estimated_days }}"
                                    {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg ({{ $service->estimated_days }} hari)
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Berat Cucian -->
                <div>
                    <label for="weight" class="block text-sm font-medium text-slate-700 mb-1.5">Berat Laundry (Kg)</label>
                    <input type="number" step="0.01" min="0.1" name="weight" id="weight" value="{{ old('weight') }}"
                           placeholder="Contoh: 2.5" required oninput="calculateTransaction()"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('weight') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tanggal Masuk -->
                <div>
                    <label for="entry_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Masuk</label>
                    <input type="date" name="entry_date" id="entry_date" value="{{ old('entry_date', date('Y-m-d')) }}"
                           required onchange="calculateTransaction()"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('entry_date') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Ringkasan Otomatis -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-slate-500">Tarif Layanan</p>
                    <p id="preview_price" class="text-base font-semibold text-slate-800 mt-0.5">Rp 0 / kg</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Estimasi Selesai</p>
                    <p id="preview_completion" class="text-base font-semibold text-slate-800 mt-0.5">-</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Total Biaya Laundry</p>
                    <p id="preview_total" class="text-lg font-bold text-sky-600 mt-0.5">Rp 0</p>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Simpan Transaksi
                </button>
                <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        function calculateTransaction() {
            const serviceSelect = document.getElementById('service_id');
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const pricePerKg = parseFloat(selectedOption.getAttribute('data-price')) || 0;
            const estimatedDays = parseInt(selectedOption.getAttribute('data-days')) || 0;

            const weight = parseFloat(document.getElementById('weight').value) || 0;
            const entryDateVal = document.getElementById('entry_date').value;

            // Format Rupiah
            const formatter = new Intl.NumberFormat('id-ID');
            document.getElementById('preview_price').innerText = 'Rp ' + formatter.format(pricePerKg) + ' / kg';

            const total = Math.round(pricePerKg * weight);
            document.getElementById('preview_total').innerText = 'Rp ' + formatter.format(total);

            // Hitung Estimasi Selesai
            if (entryDateVal && estimatedDays > 0) {
                const date = new Date(entryDateVal);
                date.setDate(date.getDate() + estimatedDays);
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                document.getElementById('preview_completion').innerText = `${day}/${month}/${year}`;
            } else {
                document.getElementById('preview_completion').innerText = '-';
            }
        }

        // Jalankan saat halaman pertama kali dibuka (misal saat validasi gagal / old input)
        document.addEventListener('DOMContentLoaded', calculateTransaction);
    </script>
@endsection