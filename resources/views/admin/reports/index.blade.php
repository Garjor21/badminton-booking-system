@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Laporan Transaksi Booking</h2>

    <form method="GET" class="mb-4 flex flex-wrap items-center gap-4">
        <label>Tanggal:</label>
        <input type="date" name="date" value="{{ $date }}" class="border p-2 rounded">

        <label>Bulan:</label>
        <input type="month" name="month" value="{{ $month }}" class="border p-2 rounded">

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Filter</button>

        <a href="{{ route('admin.reports.pdf', ['date' => $date, 'month' => $month]) }}"
           class="ml-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
           Export PDF
        </a>
    </form>

    <div class="bg-white p-4 rounded shadow">
        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Lapangan</th>
                    <th class="p-2 border">Jam</th>
                    <th class="p-2 border">Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="p-2 border">{{ $order->updated_at->format('d M Y') }}</td>
                    <td class="p-2 border">{{ optional($order->booking->field)->name }}</td>
                    <td class="p-2 border">{{ optional($order->booking)->start_time }} - {{ optional($order->booking)->end_time }}</td>
                    <td class="p-2 border">Rp{{ number_format(optional($order->booking->field)->price ?? 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-gray-500 py-4">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="text-right font-semibold mt-4">
            Total Pendapatan: Rp{{ number_format($total) }}
        </div>
    </div>
</div>
@endsection
