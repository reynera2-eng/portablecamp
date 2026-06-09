<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi - {{ $order->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e3a8a;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            color: #1e3a8a;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        .receipt-title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 20px;
        }
        .receipt-number {
            text-align: center;
            font-size: 16px;
            margin-bottom: 25px;
            padding: 10px;
            background-color: #f3f4f6;
            border-radius: 6px;
        }
        .details-table {
            width: 100%;
            margin-bottom: 25px;
        }
        .details-table td {
            padding: 8px;
            vertical-align: top;
            font-size: 13px;
        }
        .label {
            font-weight: bold;
            color: #1e3a8a;
            width: 150px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }
        .items-table th {
            background-color: #1e3a8a;
            color: white;
        }
        .text-right {
            text-align: right;
        }
        .amount-row {
            font-weight: bold;
            background-color: #f9fafb;
        }
        .total-amount {
            font-size: 18px;
            color: #1e3a8a;
        }
        .payment-method {
            margin-top: 30px;
            padding: 15px;
            background-color: #f3f4f6;
            border-left: 4px solid #1e3a8a;
            border-radius: 4px;
        }
        .payment-method h3 {
            margin: 0 0 10px;
            color: #1e3a8a;
            font-size: 14px;
        }
        .payment-method p {
            margin: 5px 0;
            font-size: 13px;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            width: 250px;
            text-align: center;
        }
        .signature-box p {
            margin: 5px 0;
            font-size: 12px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin: 40px 0 5px;
            width: 100%;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px dashed #ccc;
            font-size: 11px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PORTABLE CAMP</h1>
        <p>Container Modification & Knock Down</p>
        <p>JL. Vinca II block G1.No 20, BSD CITY, Tangerang Selatan | Telp: +62 89653000693</p>
    </div>

    <div class="receipt-title">KWITANSI</div>
    
    <div class="receipt-number">
        <strong>Nomor Kwitansi:</strong> KW-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
    </div>

    <table class="details-table">
        <tr>
            <td class="label">Tanggal:</td>
            <td>{{ $order->updated_at->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Diterima Dari:</td>
            <td><strong>{{ $order->user->name }}</strong></td>
        </tr>
        <tr>
            <td class="label">Alamat:</td>
            <td>{{ $order->user->email }}</td>
        </tr>
        <tr>
            <td class="label">Untuk Pembayaran:</td>
            <td>Pesanan Container & Knock Down</td>
        </tr>
        <tr>
            <td class="label">Referensi Order:</td>
            <td>INV-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th style="width: 80px;">Qty</th>
                <th style="width: 120px;" class="text-right">Harga Satuan (Rp)</th>
                <th style="width: 120px;" class="text-right">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @if($order->delivery_fee > 0)
            <tr>
                <td colspan="3" class="text-right"><strong>Biaya Pengiriman:</strong></td>
                <td class="text-right">{{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="amount-row">
                <td colspan="3" class="text-right">TOTAL PEMBAYARAN:</td>
                <td class="text-right total-amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="payment-method">
        <h3>METODE PEMBAYARAN</h3>
        <p><strong>Bank:</strong> BCA</p>
        <p><strong>No Rekening:</strong> 8990163163</p>
        <p><strong>Atas Nama:</strong> Robert Manalu</p>
        <p><strong>Status Pembayaran:</strong> <span style="color: green; font-weight: bold;">LUNAS</span></p>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Penerima</strong></p>
            <div class="signature-line"></div>
            <p>{{ $order->user->name }}</p>
        </div>
        <div class="signature-box">
            <p><strong>Pengesah</strong></p>
            <div class="signature-line"></div>
            <p>Robert Manalu</p>
            <p>Portable Camp</p>
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih atas kepercayaan Anda kepada Portable Camp. Kwitansi ini adalah bukti pembayaran yang sah.</p>
        <p>Dicetak: {{ now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>
