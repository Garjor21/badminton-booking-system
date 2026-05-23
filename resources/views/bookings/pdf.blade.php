<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Booking</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <h2>Riwayat Booking - {{ auth()->user()->name }}</h2>
    <p>Tanggal: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bookings as $booking)
            <tr>
                <td>{{ $booking->field->name }}</td>
                <td>{{ $booking->date }}</td>
                <td>{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                <td>
                    @if($booking->order)
                        {{ ucfirst($booking->order->status) }}
                    @else
                        Belum Bayar
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

