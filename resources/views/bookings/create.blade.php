@extends('layouts.app')

@section('title', 'Booking Lapangan')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold text-green-700 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10m-11 4h12M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        </svg>
        Form Booking Lapangan
    </h2>

    {{-- Validation --}}
    @if ($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('bookings.store') }}" class="space-y-5">
        @csrf

        {{-- Lapangan --}}
        <div>
            <label class="block mb-1 font-semibold text-gray-700">Pilih Lapangan</label>
            <select name="field_ids[]" multiple required
                class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-green-300">
                @foreach ($fields as $field)
                    <option value="{{ $field->id }}"
                        {{ isset($prefill['field_id']) && $prefill['field_id'] == $field->id ? 'selected' : '' }}>
                        {{ $field->name }} - Rp{{ number_format($field->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
            <small class="text-gray-500 text-sm">* Tekan CTRL / CMD + klik untuk memilih lebih dari satu lapangan.</small>
        </div>

        {{-- Tanggal Booking --}}
        <div>
            <label class="block mb-1 font-semibold text-gray-700">Tanggal</label>
            <input type="date" name="date" required
                value="{{ $prefill['date'] ?? old('date') ?? now()->toDateString() }}"
                class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-green-300">
        </div>

        {{-- Jam Mulai dan Selesai --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Jam Mulai</label>
                <input type="time" name="start_time" required
                    value="{{ $prefill['start_time'] ?? old('start_time') ?? '08:00' }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-green-300">
            </div>
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Jam Selesai</label>
                <input type="time" name="end_time" required
                    value="{{ $prefill['end_time'] ?? old('end_time') ?? '09:00' }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring focus:ring-green-300">
            </div>
        </div>

        {{-- Submit --}}
        <div class="pt-4 text-right">
            <button type="submit"
                class="inline-flex items-center gap-2 bg-green-600 text-white font-semibold px-5 py-2 rounded shadow hover:bg-green-700 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>
                Booking Sekarang
            </button>
        </div>
    </form>
</div>
@endsection

