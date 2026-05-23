@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="container mx-auto py-6">
    <h2 class="text-2xl font-bold text-green-700 mb-6">Dashboard Pengguna</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Total Booking --}}
        <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded">
            <h3 class="text-lg font-semibold text-green-800">Total Booking</h3>
            <p class="text-3xl text-green-700 mt-2">
                {{ \App\Models\Booking::where('user_id', Auth::id())->count() }}
            </p>
        </div>

        {{-- Terakhir Booking --}}
        <div class="bg-yellow-100 border-l-4 border-yellow-500 p-4 rounded">
            <h3 class="text-lg font-semibold text-yellow-800">Terakhir Booking</h3>
            @php
                $lastBooking = \App\Models\Booking::where('user_id', Auth::id())->latest()->first();
            @endphp
            <p class="mt-2 text-yellow-700">
                {{ $lastBooking && $lastBooking->booking_date 
                    ? \Carbon\Carbon::parse($lastBooking->booking_date)->format('d M Y') 
                    : 'Belum pernah booking' }}
            </p>
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('bookings.create') }}"
           class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded shadow">
            Booking Lapangan Sekarang
        </a>
    </div>
</div>
@endsection

