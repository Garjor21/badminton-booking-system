@extends('layouts.app')

@section('title', 'Cek Jadwal Tersedia')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold mb-4 text-green-700">Cek Jadwal Tersedia</h2>

    <form method="GET" class="flex items-center space-x-4 mb-6">
        <input type="date" name="date" value="{{ $date }}" class="border p-2 rounded">
        <input type="time" name="start_time" value="{{ $startTime }}" class="border p-2 rounded">
        <input type="time" name="end_time" value="{{ $endTime }}" class="border p-2 rounded">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Cek</button>
    </form>

    <table class="table-auto w-full border">
        <thead>
            <tr class="bg-green-700 text-white">
                <th class="px-4 py-2">Lapangan</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($fields as $field)
                @php
                    $booked = $field->bookings->filter(function ($booking) use ($startTime, $endTime) {
                        return !($booking->end_time <= $startTime || $booking->start_time >= $endTime);
                    })->count();
                @endphp
                <tr>
                    <td class="border px-4 py-2">{{ $field->name }}</td>
                    <td class="border px-4 py-2">
                        @if ($booked)
                            <span class="text-red-600 font-semibold">Sudah dibooking</span>
                        @else
                            <span class="text-green-600 font-semibold">Tersedia</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        @if (!$booked)
                            <a href="{{ route('bookings.create.from_availability', [
                                'field_id' => $field->id,
                                'date' => $date,
                                'start_time' => $startTime,
                                'end_time' => $endTime
                            ]) }}"
                               class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                                Booking Sekarang
                            </a>
                        @else
                            <span class="text-sm text-gray-500">Tidak tersedia</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
