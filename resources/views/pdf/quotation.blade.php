<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Penawaran - {{ $order->id }}</title>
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
        .footer {
            margin-top: 50px;
            font-size: 12px;
            color: #666;
        }
        .signature {
            margin-top: 50px;
            width: 300px;
            float: right;
            text-align: center;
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
                <strong>Kepada Yth:</strong><br>
                {{ $order->user->name }}<br>
                {{ $order->user->email }}<br>
                @if($order->delivery_address)
                    <strong>Lokasi Pengiriman:</strong><br>
                    {{ $order->delivery_address }}
                @endif
            </td>
            <td style="width: 50%;" class="text-right">
                <strong>No Penawaran:</strong> QUO-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}<br>
                <strong>Tanggal:</strong> {{ $order->created_at->format('d F Y') }}<br>
            </td>
        </tr>
    </table>

    <p>Dengan hormat,<br>Berikut ini adalah rincian penawaran harga untuk produk kami:</p>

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
                <td colspan="4" class="text-right">Total Keseluruhan</td>
                <td class="text-right">{{ number_format($order->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <strong>Syarat & Ketentuan:</strong>
        <ol>
            <li>Harga dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya.</li>
            <li>Pembayaran penuh (100%) sebelum barang dikirim.</li>
            <li>Waktu pengerjaan disesuaikan dengan antrean dan kesepakatan tertulis.</li>
        </ol>
    </div>

    <div class="signature">
        <p>Hormat Kami,</p>
        <br><br><br><br>
        <p><strong>Robert Manalu</strong><br>Portable Camp</p>
    </div>
</body>
</html>
