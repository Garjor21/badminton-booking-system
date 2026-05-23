@extends('layouts.app')

@section('title', 'Pembayaran Booking')

@section('content')
<div class="container mx-auto mt-10 max-w-lg">
    <h2 class="text-2xl font-bold text-green-700 mb-6">Form Pembayaran Booking</h2>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-md rounded px-6 py-6 border border-gray-200">
        <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Booking Info -->
            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700">Lapangan</label>
                <div class="text-gray-900">{{ $order->booking->field->name ?? '-' }}</div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700">Tanggal</label>
                <div class="text-gray-900">{{ $order->booking->date }}</div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-gray-700">Waktu</label>
                <div class="text-gray-900">{{ $order->booking->start_time }} - {{ $order->booking->end_time }}</div>
            </div>

            <!-- Payment Method -->
            <div class="mb-4">
                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                <select name="payment_method" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-green-500">
                    <option value="Transfer BCA" selected>Transfer BCA</option>
                    <option value="Transfer BRI">Transfer BRI</option>
                    <option value="Transfer Mandiri">Transfer Mandiri</option>
                    <option value="COD">Bayar di Tempat (COD)</option>
                </select>
            </div>

            <!-- Upload -->
            <div class="mb-4">
                <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Pembayaran</label>
                <input type="file" name="payment_proof" accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-green-500" required>
                <p class="text-xs text-gray-500 mt-1">Format: JPG/JPEG/PNG, maksimal 2MB</p>
            </div>

            <!-- Submit -->
            <div class="mt-6 text-center">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-2 rounded">
                    Kirim Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

