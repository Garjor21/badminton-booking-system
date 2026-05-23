@extends('layouts.app')

@section('title', 'GOR Umbu Dapasapu')

@section('content')
<div class="bg-green-50 min-h-screen py-16 px-6">
    <div class="max-w-4xl mx-auto text-center">

        <h1 class="text-4xl md:text-5xl font-extrabold text-green-800 mb-6">
            Selamat Datang di GOR Umbu Dapasapu Kupang
        </h1>

        <p class="text-lg md:text-xl text-gray-700 mb-8">
            Tempat terbaik untuk menyewa lapangan badminton di Kota Kupang. <br>
            Kami menyediakan fasilitas lengkap dan nyaman untuk latihan maupun pertandingan.
        </p>

        <a href="{{ route('bookings.create') }}"
           class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold text-lg px-6 py-3 rounded-lg shadow-md transition">
            Booking Sekarang
        </a>

        <div class="mt-12">
            <img src="{{ asset('images/GOR_GBU.jpg') }}"
                 alt="Lapangan Badminton"
                 class="rounded-lg shadow-xl mx-auto w-full max-w-3xl border border-green-200">
            <p class="mt-4 text-sm text-gray-500">Lapangan utama GOR Umbu Dapasapu - Fasilitas indoor profesional</p>
        </div>

    </div>
</div>
@endsection
