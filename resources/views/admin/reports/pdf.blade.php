<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi PDF</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        h2 { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi Booking Lapangan</h2>

    <p>Tanggal Cetak: {{ now()->format('d-m-Y H:i') }}</p>
    @if($date)
        <p>Filter Tanggal: {{ $date }}</p>
    @elseif($month)
        <p>Filter Bulan: {{ $month }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Validasi</th>
                <th>Lapangan</th>
                <th>Jam</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $order->updated_at->format('d M Y H:i') }}</td>
                <td>{{ optional($order->booking->field)->name }}</td>
                <td>{{ optional($order->booking)->start_time }} - {{ optional($order->booking)->end_time }}</td>
                <td>Rp{{ number_format(optional($order->booking->field)->price ?? 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p style="text-align: right; margin-top: 10px;"><strong>Total: Rp{{ number_format($total) }}</strong></p>
</body>
</html>

