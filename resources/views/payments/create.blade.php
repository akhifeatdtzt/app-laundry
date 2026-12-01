@extends('layouts.app')

@section('title', 'Pembayaran Transaksi - Manajemen Laundry')
@section('header', 'Pembayaran Transaksi')

@section('content')
    <div class="mb-6">
        <a href="{{ route('transactions.show', $transaction) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Detail Transaksi
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-5xl">
        <!-- Kolom Kiri: Ringkasan Tagihan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-4 h-fit">
            <div class="pb-4 border-b border-slate-200">
                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">No. Invoice</p>
                <h2 class="text-lg font-bold text-slate-900 mt-0.5">{{ $transaction->invoice_number }}</h2>
            </div>

            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Pelanggan</span>
                    <span class="font-medium text-slate-900">{{ $transaction->customer->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Layanan</span>
                    <span class="font-medium text-slate-900">{{ $transaction->service->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Berat</span>
                    <span class="font-medium text-slate-900">{{ number_format($transaction->weight, 2, ',', '.') }} kg</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Tarif / Kg</span>
                    <span class="font-medium text-slate-900">Rp {{ number_format($transaction->price_per_kg, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-700">Total Tagihan</span>
                <span class="text-xl font-bold text-sky-700">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Kolom Kanan: Form Input Pembayaran -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6">
            <h3 class="font-semibold text-slate-800 mb-1">Input Pembayaran Pelanggan</h3>
            <p class="text-xs text-slate-500 mb-6">Masukkan nominal uang yang diterima dari pelanggan untuk melunasi transaksi.</p>

            <form action="{{ route('payments.store', $transaction) }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="payment_method" class="block text-sm font-medium text-slate-700 mb-1.5">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="Tunai" {{ old('payment_method') === 'Tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                    </select>
                    @error('payment_method') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="amount_paid" class="block text-sm font-medium text-slate-700">Nominal Uang Dibayar (Rp)</label>
                        <button type="button" onclick="setExactAmount()"
                                class="text-xs font-medium text-sky-600 hover:text-sky-700 cursor-pointer">
                            Gunakan Uang Pas
                        </button>
                    </div>
                    <input type="number" name="amount_paid" id="amount_paid"
                           min="{{ $transaction->total_price }}"
                           value="{{ old('amount_paid') }}"
                           placeholder="Minimal Rp {{ number_format($transaction->total_price, 0, ',', '.') }}"
                           required autofocus
                           class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-base font-semibold focus:outline-none focus:ring-2 focus:ring-sky-500">
                    @error('amount_paid') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Kotak Kalkulasi Kembalian Otomatis -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">Uang Kembalian</p>
                        <p id="change-status" class="text-xs text-slate-400 mt-0.5">Masukkan nominal pembayaran</p>
                    </div>
                    <p id="change-amount" class="text-xl font-bold text-slate-800">Rp 0</p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                        Simpan & Tandai Lunas
                    </button>
                    <a href="{{ route('transactions.show', $transaction) }}"
                       class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        const totalPrice = {{ $transaction->total_price }};
        const amountInput = document.getElementById('amount_paid');
        const changeAmount = document.getElementById('change-amount');
        const changeStatus = document.getElementById('change-status');

        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function calculateChange() {
            const paid = parseFloat(amountInput.value) || 0;
            const diff = paid - totalPrice;

            if (paid === 0) {
                changeAmount.textContent = 'Rp 0';
                changeAmount.className = 'text-xl font-bold text-slate-800';
                changeStatus.textContent = 'Masukkan nominal pembayaran';
                changeStatus.className = 'text-xs text-slate-400 mt-0.5';
            } else if (diff < 0) {
                changeAmount.textContent = '- ' + formatRupiah(Math.abs(diff));
                changeAmount.className = 'text-xl font-bold text-rose-600';
                changeStatus.textContent = 'Nominal pembayaran masih kurang';
                changeStatus.className = 'text-xs text-rose-500 mt-0.5';
            } else {
                changeAmount.textContent = formatRupiah(diff);
                changeAmount.className = 'text-xl font-bold text-emerald-600';
                changeStatus.textContent = diff === 0 ? 'Uang pas' : 'Kembalian untuk pelanggan';
                changeStatus.className = 'text-xs text-emerald-600 mt-0.5';
            }
        }

        function setExactAmount() {
            amountInput.value = totalPrice;
            calculateChange();
        }

        amountInput.addEventListener('input', calculateChange);
        calculateChange();
    </script>
@endsection