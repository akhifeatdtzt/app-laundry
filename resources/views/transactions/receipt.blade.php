<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }} - LaundryKu</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f1f5f9;
            color: #000000;
            padding: 20px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Panel Kontrol Layar (Disembunyikan saat dicetak) */
        .no-print {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: system-ui, -apple-system, sans-serif;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .btn {
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background-color: #0284c7;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #0369a1;
        }

        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
        }

        .btn-secondary:hover {
            background-color: #cbd5e1;
        }

        .paper-select {
            padding: 7px 10px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            background: #ffffff;
        }

        /* Container Struk Thermal */
        .receipt-container {
            background: #ffffff;
            width: 80mm;
            padding: 12px 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            font-size: 12px;
            line-height: 1.45;
        }

        .receipt-container.paper-58 {
            width: 58mm;
            padding: 8px 8px;
            font-size: 10.5px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }

        .brand-name {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .paper-58 .brand-name {
            font-size: 14px;
        }

        .divider {
            border-top: 1px dashed #000000;
            margin: 8px 0;
        }

        .row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 6px;
            margin-bottom: 3px;
        }

        .row-label {
            flex-shrink: 0;
        }

        .row-value {
            text-align: right;
            word-break: break-word;
        }

        .status-box {
            border: 1px dashed #000000;
            padding: 4px 6px;
            text-align: center;
            font-weight: bold;
            margin: 8px 0;
        }

        .footer-note {
            margin-top: 10px;
            font-size: 11px;
            text-align: center;
        }

        .paper-58 .footer-note {
            font-size: 9.5px;
        }

        /* Pengaturan Khusus Saat Dicetak / Print Browser */
        @media print {
            @page {
                margin: 0;
            }

            body {
                background: #ffffff;
                padding: 0;
                margin: 0;
                display: block;
            }

            .no-print {
                display: none !important;
            }

            .receipt-container {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Toolbar Kontrol (Tidak ikut tercetak) -->
    <div class="no-print">
        <label for="paperSize" style="font-size: 13px; color: #475569; font-weight: 500;">Ukuran Kertas:</label>
        <select id="paperSize" class="paper-select" onchange="changePaperSize(this.value)">
            <option value="80" selected>Thermal 80mm</option>
            <option value="58">Thermal 58mm</option>
        </select>

        <button type="button" onclick="window.print()" class="btn btn-primary">
            Cetak Struk
        </button>

        <a href="{{ route('transactions.show', $transaction) }}" class="btn btn-secondary">
            Kembali ke Detail
        </a>
    </div>

    <!-- Area Struk Thermal -->
    <div id="receipt" class="receipt-container">
        <!-- Identitas Usaha Laundry -->
        <div class="text-center">
            <div class="brand-name uppercase">LAUNDRYKU</div>
            <div>Jl. Anggrek Mekar No. 12, Surabaya</div>
            <div>Telp / WA: 0812-3456-9999</div>
        </div>

        <div class="divider"></div>

        <!-- Informasi Transaksi & Pelanggan -->
        <div class="row">
            <span class="row-label">No. Nota</span>
            <span class="row-value font-bold">{{ $transaction->invoice_number }}</span>
        </div>
        <div class="row">
            <span class="row-label">Tgl Masuk</span>
            <span class="row-value">{{ $transaction->entry_date->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="row-label">Est. Selesai</span>
            <span class="row-value">{{ $transaction->estimated_completion->format('d/m/Y') }}</span>
        </div>
        <div class="row">
            <span class="row-label">Pelanggan</span>
            <span class="row-value font-bold">{{ $transaction->customer->name }}</span>
        </div>
        <div class="row">
            <span class="row-label">No. Telp</span>
            <span class="row-value">{{ $transaction->customer->phone }}</span>
        </div>

        <div class="divider"></div>

        <!-- Rincian Layanan -->
        <div class="font-bold">{{ $transaction->service->name }}</div>
        <div class="row">
            <span>{{ number_format($transaction->weight, 2, ',', '.') }} kg x Rp {{ number_format($transaction->price_per_kg, 0, ',', '.') }}</span>
            <span class="font-bold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="divider"></div>

        <!-- Total & Rincian Pembayaran -->
        <div class="row font-bold" style="font-size: 1.08em;">
            <span>TOTAL TAGIHAN</span>
            <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
        </div>

        @if ($transaction->payment && $transaction->payment->payment_status === 'Lunas')
            <div class="row">
                <span>Bayar ({{ $transaction->payment->payment_method }})</span>
                <span>Rp {{ number_format($transaction->payment->amount_paid, 0, ',', '.') }}</span>
            </div>
            <div class="row">
                <span>Kembalian</span>
                <span>Rp {{ number_format(max(0, $transaction->payment->amount_paid - $transaction->total_price), 0, ',', '.') }}</span>
            </div>
        @endif

        <!-- Status Pembayaran -->
        <div class="status-box uppercase">
            STATUS: {{ $transaction->payment && $transaction->payment->payment_status === 'Lunas' ? 'LUNAS' : 'BELUM DIBAYAR' }}
        </div>

        <div class="divider"></div>

        <!-- Ucapan Terima Kasih -->
        <div class="footer-note">
            <p class="font-bold">Terima Kasih Telah Menggunakan Jasa Kami</p>
            <p style="margin-top: 3px;">Harap bawa struk ini saat pengambilan cucian.</p>
            <p style="margin-top: 4px;">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <script>
        function changePaperSize(size) {
            const receipt = document.getElementById('receipt');
            if (size === '58') {
                receipt.classList.add('paper-58');
            } else {
                receipt.classList.remove('paper-58');
            }
        }
    </script>
</body>
</html>