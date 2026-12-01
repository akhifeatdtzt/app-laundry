<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function create(Transaction $transaction)
    {
        $transaction->load(['customer', 'service', 'payment']);

        // Cegah akses halaman bayar jika transaksi sudah lunas
        if ($transaction->payment && $transaction->payment->payment_status === 'Lunas') {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Transaksi ini sudah lunas dan tidak dapat dibayar ulang.');
        }

        return view('payments.create', compact('transaction'));
    }

    public function store(Request $request, Transaction $transaction)
    {
        $transaction->load('payment');

        // Cegah pencatatan pembayaran ganda di sisi server
        if ($transaction->payment && $transaction->payment->payment_status === 'Lunas') {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Pembayaran gagal: transaksi ini sudah berstatus Lunas.');
        }

        $validated = $request->validate([
            'amount_paid' => ['required', 'integer', 'min:' . $transaction->total_price],
            'payment_method' => ['required', 'string', 'max:50'],
        ], [
            'amount_paid.required' => 'Nominal pembayaran wajib diisi.',
            'amount_paid.integer' => 'Nominal pembayaran harus berupa angka bulat.',
            'amount_paid.min' => 'Nominal pembayaran tidak boleh kurang dari total tagihan (Rp ' . number_format($transaction->total_price, 0, ',', '.') . ').',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        Payment::create([
            'transaction_id' => $transaction->id,
            'amount_paid' => $validated['amount_paid'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'Lunas',
            'payment_date' => now(),
        ]);

        $change = $validated['amount_paid'] - $transaction->total_price;
        $changeFormatted = number_format($change, 0, ',', '.');

        return redirect()->route('transactions.show', $transaction)
            ->with('success', "Pembayaran berhasil dicatat (Lunas). Uang kembalian: Rp {$changeFormatted}.");
    }
}