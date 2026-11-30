@extends('layouts.app')

@section('title', 'Detail Transaksi - Manajemen Laundry')
@section('header', 'Detail Transaksi')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('transactions.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Transaksi
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            @if (!$transaction->payment || $transaction->payment->payment_status !== 'Lunas')
                <a href="{{ route('payments.create', $transaction) }}"
                   class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium rounded-lg transition">
                    Proses Pembayaran
                </a>
            @endif

            <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
               class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg transition">
                Cetak Struk
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Utama Transaksi -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs p-6 space-y-6">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Nomor Invoice</p>
                    <h2 class="text-2xl font-bold text-slate-900 mt-1">{{ $transaction->invoice_number }}</h2>
                </div>
                <div class="text-right">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400 mb-1">Status Pembayaran</p>
                    @if ($transaction->payment && $transaction->payment->payment_status === 'Lunas')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Lunas</span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">Belum Dibayar</span>
                    @endif
                </div>
            </div>

            <!-- Data Pelanggan & Waktu -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Data Pelanggan</p>
                    <p class="font-semibold text-slate-900 text-base">{{ $transaction->customer->name }}</p>
                    <p class="text-slate-600 mt-1">{{ $transaction->customer->phone }}</p>
                    <p class="text-slate-500 mt-1">{{ $transaction->customer->address }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">Jadwal Pengerjaan</p>
                    <p class="text-slate-600">Tanggal Masuk: <strong class="text-slate-900">{{ $transaction->entry_date->format('d M Y') }}</strong></p>
                    <p class="text-slate-600 mt-1">Estimasi Selesai: <strong class="text-slate-900">{{ $transaction->estimated_completion->format('d M Y') }}</strong></p>
                </div>
            </div>

            <!-- Rincian Layanan & Biaya -->
            <div class="border-t border-slate-200 pt-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Rincian Layanan</p>
                <div class="bg-slate-50 rounded-lg p-4 space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-600">Jenis Layanan</span>
                        <span class="font-medium text-slate-900">{{ $transaction->service->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Harga per Kilogram</span>
                        <span class="font-medium text-slate-900">Rp {{ number_format($transaction->price_per_kg, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">Berat Cucian</span>
                        <span class="font-medium text-slate-900">{{ number_format($transaction->weight, 2, ',', '.') }} kg</span>
                    </div>
                    <div class="flex justify-between border-t border-slate-200 pt-2.5 text-base font-bold text-slate-900">
                        <span>Total Tagihan</span>
                        <span class="text-sky-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Informasi Pembayaran Jika Sudah Lunas -->
            @if ($transaction->payment)
                <div class="border-t border-slate-200 pt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Detail Pembayaran</p>
                    <div class="bg-emerald-50/70 border border-emerald-200 rounded-lg p-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-600">Metode Pembayaran</span>
                            <span class="font-medium text-slate-900">{{ $transaction->payment->payment_method }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Tanggal Bayar</span>
                            <span class="font-medium text-slate-900">{{ $transaction->payment->payment_date->format('d M Y, H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-600">Uang Dibayarkan</span>
                            <span class="font-medium text-slate-900">Rp {{ number_format($transaction->payment->amount_paid, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-emerald-700">
                            <span>Uang Kembalian</span>
                            <span>Rp {{ number_format(max(0, $transaction->payment->amount_paid - $transaction->total_price), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Panel Update Status Pengerjaan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 h-fit">
            <h3 class="font-semibold text-slate-800 mb-1">Status Pengerjaan</h3>
            <p class="text-xs text-slate-500 mb-4">Perbarui progres cucian pelanggan di sini.</p>

            <form action="{{ route('transactions.updateStatus', $transaction) }}" method="POST" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Status Saat Ini</label>
                    <select name="status" id="status"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                        @foreach (['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'] as $st)
                            <option value="{{ $st }}" {{ $transaction->status === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition cursor-pointer">
                    Update Status
                </button>
            </form>
        </div>
    </div>
@endsection