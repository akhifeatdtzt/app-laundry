<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $transactions = Transaction::with(['customer', 'service', 'payment'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, function ($q, $search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', fn ($qc) => $qc->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions', 'status', 'search'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $services = Service::orderBy('name')->get();

        return view('transactions.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id' => ['required', 'exists:services,id'],
            'weight' => ['required', 'numeric', 'min:0.1', 'max:500'],
            'entry_date' => ['required', 'date'],
        ], [
            'customer_id.required' => 'Silakan pilih pelanggan.',
            'service_id.required' => 'Silakan pilih jenis layanan.',
            'weight.required' => 'Berat cucian wajib diisi.',
            'weight.min' => 'Berat cucian minimal 0.1 kg.',
            'entry_date.required' => 'Tanggal masuk wajib diisi.',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $entryDate = Carbon::parse($validated['entry_date']);

        // Generate Nomor Invoice Unik: INV-YYYYMMDD-XXX
        $todayPrefix = 'INV-' . $entryDate->format('Ymd') . '-';
        $lastTransaction = Transaction::where('invoice_number', 'like', $todayPrefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastTransaction
            ? ((int) substr($lastTransaction->invoice_number, -3)) + 1
            : 1;

        $invoiceNumber = $todayPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Hitung total harga dan estimasi selesai di sisi server
        $totalPrice = (int) round($validated['weight'] * $service->price_per_kg);
        $estimatedCompletion = $entryDate->copy()->addDays($service->estimated_days);

        $transaction = Transaction::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => $validated['customer_id'],
            'service_id' => $service->id,
            'weight' => $validated['weight'],
            'price_per_kg' => $service->price_per_kg,
            'total_price' => $totalPrice,
            'entry_date' => $entryDate->toDateString(),
            'estimated_completion' => $estimatedCompletion->toDateString(),
            'status' => 'Menunggu',
        ]);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil dibuat dengan nomor invoice ' . $invoiceNumber);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'service', 'payment']);
        return view('transactions.show', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Menunggu,Diproses,Selesai,Sudah Diambil'],
        ]);

        $transaction->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pengerjaan berhasil diperbarui menjadi "' . $validated['status'] . '".');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    }
    
    public function receipt(Transaction $transaction)
    {
        $transaction->load(['customer', 'service', 'payment']);
        return view('transactions.receipt', compact('transaction'));
    }
}