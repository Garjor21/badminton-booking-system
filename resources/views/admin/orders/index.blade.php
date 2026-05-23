@extends('layouts.app')

@section('title', 'Daftar Order')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Daftar Pembayaran Booking</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white text-sm border shadow-md rounded">
            <thead>
                <tr class="bg-green-600 text-white text-center">
                    <th class="p-2 border">Pengguna</th>
                    <th class="p-2 border">Lapangan</th>
                    <th class="p-2 border">Tanggal</th>
                    <th class="p-2 border">Waktu</th>
                    <th class="p-2 border">Metode</th>
                    <th class="p-2 border">Bukti</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr class="border-t hover:bg-gray-50 text-center">
                        <td class="p-2 border">{{ $order->booking->user->name ?? '-' }}</td>
                        <td class="p-2 border">{{ $order->booking->field->name ?? '-' }}</td>
                        <td class="p-2 border">{{ $order->booking->date }}</td>
                        <td class="p-2 border">{{ $order->booking->start_time }} - {{ $order->booking->end_time }}</td>
                        <td class="p-2 border">{{ $order->payment_method ?? '-' }}</td>
                        <td class="p-2 border">
                            @if ($order->payment_proof)
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" 
                                   class="text-blue-600 underline" target="_blank">Lihat</a>
                            @else
                                <span class="text-gray-400 italic">Belum Ada</span>
                            @endif
                        </td>
                        <td class="p-2 border font-semibold">
                            @if($order->status === 'confirmed')
                                <span class="text-green-600">Tervalidasi</span>
                            @elseif($order->status === 'paid')
                                <span class="text-yellow-600">Menunggu Validasi</span>
                            @else
                                <span class="text-red-600">Belum Bayar</span>
                            @endif
                        </td>
                        <td class="p-2 border">
                            @if($order->status === 'paid')
                                <a href="{{ route('admin.orders.validate', $order->id) }}"
                                   class="bg-green-600 text-white px-3 py-1 rounded text-xs hover:bg-green-700">
                                    Validasi
                                </a>
                            @elseif($order->status === 'confirmed')
                                <span class="text-gray-400 text-xs">✓</span>
                            @else
                                <span class="text-sm text-gray-400 italic">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center p-4 text-gray-500 italic">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
