<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $order->id }}</title>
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
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #1e3a8a;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        .details-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .details-table td {
            padding: 5px;
            vertical-align: top;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .items-table th, .items-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .items-table th {
            background-color: #f3f4f6;
            color: #333;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9fafb;
        }
        .payment-info {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9fafb;
            border: 1px dashed #ccc;
        }
        .payment-info h3 {
            margin-top: 0;
            color: #1e3a8a;
        }
        .signature {
            margin-top: 50px;
            width: 300px;
            float: right;
            text-align: center;
        }
        /* Clearfix */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PORTABLE CAMP</h1>
        <p>Container Modification & Knock Down</p>
        <p>JL. Vinca II block G1.No 20, BSD CITY, Tangerang Selatan</p>
        <p>Telp: +62 89653000693 (Robert Manalu)</p>
    </div>

    <table class="details-table">
        <tr>
            <td style="width: 50%;">
                <strong>Tagihan Kepada Yth:</strong><br>
                {{ $order->user->name }}<br>
                {{ $order->user->email }}<br>
                @if($order->delivery_address)
                    <strong>Lokasi Pengiriman:</strong><br>
                    {{ $order->delivery_address }}
                @endif
            </td>
            <td style="width: 50%;" class="text-right">
                <h2 style="margin:0; color:#1e3a8a;">INVOICE</h2>
                <strong>No Invoice:</strong> INV-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}<br>
                <strong>Tanggal:</strong> {{ $order->created_at->format('d F Y') }}<br>
                <strong>Status:</strong>
                @if($order->status === 'Paid')
                    <span style="color: green;">LUNAS</span>
                @else
                    <span style="color: red;">BELUM LUNAS</span>
                @endif
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Deskripsi Produk</th>
                <th>Qty</th>
                <th>Harga Satuan (Rp)</th>
                <th>Total Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product_name }}</td>
                <td>{{ $item->qty }}</td>
                <td class="text-right">{{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($item->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            @if($order->delivery_fee > 0)
            <tr>
                <td colspan="4" class="text-right">Biaya Pengiriman</td>
                <td class="text-right">{{ number_format($order->delivery_fee, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Tagihan</td>
                <td class="text-right">{{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="clearfix">
        <div style="float: left; width: 50%;">
            <div class="payment-info">
                <h3>Informasi Pembayaran</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-start;">
                    <div style="flex: 1; min-width: 220px;">
                        <p>Silakan lakukan pembayaran ke rekening berikut atau scan QRIS di samping:</p>
                        <p>
                            <strong>Bank:</strong> BCA<br>
                            <strong>No Rekening:</strong> 8990163163<br>
                            <strong>Atas Nama:</strong> Robert Manalu<br>
                            <strong>NMID:</strong> ID1026523650889
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 220px; text-align: center;">
                        @if(file_exists(public_path('img/qris-invoice.png')))
                            <img src="{{ 'file://' . str_replace('\\', '/', public_path('img/qris-invoice.png')) }}" alt="QRIS Portable Camp" style="width: 170px; height: auto; border: 1px solid #ccc; border-radius: 12px; background: #fff;">
                        @else
                            <div style="padding: 1rem; border: 1px dashed #9ca3af; border-radius: 12px; color: #475569; font-size: 12px;">
                                QRIS image tidak ditemukan.<br>
                                Letakkan file di <strong>public/img/qris-invoice.png</strong>
                            </div>
                        @endif
                        <p style="margin-top: 0.75rem; font-size: 12px; color: #475569;">Scan untuk bayar via QRIS</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="signature">
            <p>Hormat Kami,</p>
            <br><br><br><br>
            <p><strong>Robert Manalu</strong><br>Portable Camp</p>
        </div>
    </div>
</body>
</html>
