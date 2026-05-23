@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto mt-8">
    <h2 class="text-2xl font-bold text-green-700 mb-6">Dashboard Admin</h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
        <div class="bg-green-100 p-4 rounded shadow">
            <h3 class="text-gray-600">Total Lapangan</h3>
            <p class="text-2xl text-green-800 font-bold">{{ $totalFields }}</p>
        </div>
        <div class="bg-yellow-100 p-4 rounded shadow">
            <h3 class="text-gray-600">Total Booking</h3>
            <p class="text-2xl text-yellow-800 font-bold">{{ $totalBookings }}</p>
        </div>
        <div class="bg-blue-100 p-4 rounded shadow">
            <h3 class="text-gray-600">Booking Divalidasi</h3>
            <p class="text-2xl text-blue-800 font-bold">{{ $validatedBookings }}</p>
        </div>
        <div class="bg-purple-100 p-4 rounded shadow">
            <h3 class="text-gray-600">Total Pengguna</h3>
            <p class="text-2xl text-purple-800 font-bold">{{ $totalUsers }}</p>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('admin.orders.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
            Lihat & Validasi Pembayaran
        </a>
    </div>
</div>
@endsection

