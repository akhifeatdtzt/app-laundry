@extends('layouts.app')

@section('title', 'Data Layanan - Manajemen Laundry')
@section('header', 'Data Layanan Laundry')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-800">Daftar Paket Layanan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola jenis cucian, tarif per kilogram, dan estimasi waktu selesai</p>
            </div>
            <a href="{{ route('services.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition">
                + Tambah Layanan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5 w-16">No</th>
                        <th class="px-6 py-3.5">Nama Layanan</th>
                        <th class="px-6 py-3.5">Harga / Kg</th>
                        <th class="px-6 py-3.5">Estimasi Pengerjaan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($services as $index => $service)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-500">{{ $services->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $service->name }}</td>
                            <td class="px-6 py-4 font-medium text-sky-700">Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $service->estimated_days }} Hari</td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('services.edit', $service) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-lg transition">
                                    Edit
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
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
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                Belum ada jenis layanan laundry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($services->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $services->links() }}
            </div>
        @endif
    </div>
@endsection