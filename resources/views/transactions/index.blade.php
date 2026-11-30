@extends('layouts.app')

@section('title', 'Data Transaksi - Manajemen Laundry')
@section('header', 'Data Transaksi Laundry')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Toolbar Filter & Tambah -->
        <div class="p-6 border-b border-slate-200 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari no. invoice / pelanggan..."
                       class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">

                <select name="status" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
                    <option value="">Semua Status</option>
                    @foreach (['Menunggu', 'Diproses', 'Selesai', 'Sudah Diambil'] as $st)
                        <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition cursor-pointer">
                    Filter
                </button>
            </form>

            <a href="{{ route('transactions.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition">
                + Tambah Transaksi
            </a>
        </div>

        <!-- Tabel Transaksi -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">No. Invoice</th>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Layanan & Berat</th>
                        <th class="px-6 py-3.5">Tgl Masuk / Estimasi</th>
                        <th class="px-6 py-3.5">Total Harga</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Pembayaran</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($transactions as $trx)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">{{ $trx->invoice_number }}</td>
                            <td class="px-6 py-4">
                                <p class="font-medium text-slate-800">{{ $trx->customer->name }}</p>
                                <p class="text-xs text-slate-400">{{ $trx->customer->phone }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-slate-800">{{ $trx->service->name }}</p>
                                <p class="text-xs text-slate-500">{{ number_format($trx->weight, 2, ',', '.') }} kg &times; Rp {{ number_format($trx->price_per_kg, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 whitespace-nowrap">
                                <p>Masuk: {{ $trx->entry_date->format('d/m/Y') }}</p>
                                <p class="text-slate-400">Est: {{ $trx->estimated_completion->format('d/m/Y') }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($trx->total_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'Menunggu' => 'bg-slate-100 text-slate-700',
                                        'Diproses' => 'bg-amber-100 text-amber-700',
                                        'Selesai' => 'bg-sky-100 text-sky-700',
                                        'Sudah Diambil' => 'bg-emerald-100 text-emerald-700',
                                    ];
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColors[$trx->status] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $trx->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($trx->payment && $trx->payment->payment_status === 'Lunas')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Lunas</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-rose-100 text-rose-700">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('transactions.show', $trx) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-lg transition">
                                    Detail
                                </a>
                                <form action="{{ route('transactions.destroy', $trx) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                Belum ada transaksi laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($transactions->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection