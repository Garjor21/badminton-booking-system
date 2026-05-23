@extends('layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<div class="container mx-auto mt-10 max-w-lg">
    <h2 class="text-2xl font-bold mb-6 text-green-700">Upload Bukti Pembayaran</h2>

    {{-- Pesan Error --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Upload --}}
    <form action="{{ route('orders.update', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="payment_proof" class="block font-medium mb-2">Bukti Pembayaran</label>
            <input 
                type="file" 
                name="payment_proof" 
                id="payment_proof" 
                accept="image/*" 
                class="block w-full text-sm text-gray-700 border border-gray-300 rounded p-2"
                onchange="previewImage(event)"
                required
            >
        </div>

        {{-- Preview Gambar --}}
        <div id="preview" class="hidden">
            <p class="text-sm text-gray-600 mb-2">Preview:</p>
            <img id="previewImage" class="rounded shadow max-h-64 object-contain border border-gray-200">
        </div>

        <button type="submit"
            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded shadow">
            Kirim Bukti Pembayaran
        </button>
    </form>
</div>

{{-- JS Preview --}}
<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const image = document.getElementById('previewImage');
        const file = event.target.files[0];

        if (file) {
            preview.classList.remove('hidden');
            image.src = URL.createObjectURL(file);
        } else {
            preview.classList.add('hidden');
            image.src = '';
        }
    }
</script>
@endsection
