@extends('layouts.app')

@section('title', 'Data Pelanggan - Manajemen Laundry')
@section('header', 'Data Pelanggan')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Toolbar Atas: Pencarian & Tombol Tambah -->
        <div class="p-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form action="{{ route('customers.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-80">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau no. telepon..."
                       class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-sky-500">
                <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition cursor-pointer">
                    Cari
                </button>
            </form>

            <a href="{{ route('customers.create') }}"
               class="inline-flex items-center justify-center px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium rounded-lg transition">
                + Tambah Pelanggan
            </a>
        </div>

        <!-- Tabel Pelanggan -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5 w-16">No</th>
                        <th class="px-6 py-3.5">Nama Pelanggan</th>
                        <th class="px-6 py-3.5">No. Telepon</th>
                        <th class="px-6 py-3.5">Alamat</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($customers as $index => $customer)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-500">{{ $customers->firstItem() + $index }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $customer->name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $customer->phone }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ $customer->address }}</td>
                            <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('customers.edit', $customer) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 rounded-lg transition">
                                    Edit
                                </a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($customers->hasPages())
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
@endsection