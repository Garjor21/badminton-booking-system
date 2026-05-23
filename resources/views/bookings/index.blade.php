@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-4">Riwayat Booking Lapangan</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full bg-white border text-sm rounded shadow">
        <thead class="bg-green-600 text-white">
            <tr>
                <th class="p-3 border">Lapangan</th>
                <th class="p-3 border">Tanggal</th>
                <th class="p-3 border">Waktu</th>
                <th class="p-3 border">Status</th>
                <th class="p-3 border">Progress</th>
                <th class="p-3 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                @php
                    $order = $booking->order;
                    $status = $order->status ?? 'pending';
                    $progress = match ($status) {
                        'pending' => 20,
                        'paid' => 50,
                        'confirmed' => 100,
                        default => 0,
                    };
                @endphp
                <tr class="hover:bg-gray-50 border-t">
                    <td class="p-3 border">{{ $booking->field->name }}</td>
                    <td class="p-3 border">{{ $booking->date }}</td>
                    <td class="p-3 border">{{ $booking->start_time }} - {{ $booking->end_time }}</td>
                    <td class="p-3 border">
                        @if($status === 'confirmed')
                            <span class="text-green-700 font-semibold">Tervalidasi</span>
                        @elseif($status === 'paid')
                            <span class="text-yellow-600 font-semibold">Menunggu Validasi</span>
                        @else
                            <span class="text-red-600 font-semibold">Belum Bayar</span>
                        @endif
                    </td>
                    <td class="p-3 border">
                        <div class="w-full bg-gray-200 rounded h-3">
                            <div class="bg-green-600 h-3 rounded" style="width: <?php echo $progress; ?>%"></div>
                        </div>
                    </td>
                    <td class="p-3 border space-y-1">
                        @if ($status === 'pending')
                            <a href="{{ route('orders.edit', $order->id) }}"
                               class="block bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs text-center">
                                Bayar Sekarang
                            </a>

                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="block w-full bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs mt-1">
                                    Batalkan
                                </button>
                            </form>
                        @elseif ($status === 'paid')
                            <a href="{{ route('orders.edit', $order->id) }}"
                               class="block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs text-center">
                                Upload Ulang
                            </a>
                        @else
                            <span class="text-gray-400 text-xs">✓</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500 py-4">Belum ada riwayat booking.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

