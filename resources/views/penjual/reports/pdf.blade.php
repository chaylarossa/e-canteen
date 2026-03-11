<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
<h3>Laporan Pesanan {{ $seller->stand->name ?? '' }}</h3>
<table>
    <thead><tr><th>Kode</th><th>Siswa</th><th>Metode</th><th>Status Bayar</th><th>Total</th><th>Tanggal</th></tr></thead>
    <tbody>
    @foreach($orders as $order)
        <tr>
            <td>{{ $order->order_code }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->payment_method }}</td>
            <td>{{ $order->payment_status }}</td>
            <td>Rp {{ number_format($order->total_price,0,',','.') }}</td>
            <td>{{ $order->created_at }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
