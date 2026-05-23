@extends('layouts.app')

@section('title', 'Edit Lapangan')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4 text-green-700">Edit Lapangan</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4">
            <strong>Ada kesalahan:</strong>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.fields.update', $field->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Nama Lapangan</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ $field->name }}" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Harga per Jam (Rp)</label>
            <input type="number" name="price" class="w-full border rounded px-3 py-2" value="{{ $field->price }}" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Ganti Gambar</label>
            <input type="file" name="image" class="w-full border rounded px-3 py-2">
            @if($field->image)
                <p class="mt-2"><strong>Gambar sekarang:</strong></p>
                <img src="{{ asset('storage/' . $field->image) }}" alt="Lapangan" class="w-48 mt-2 rounded shadow">
            @endif
        </div>

        <div class="flex justify-end">
            <a href="{{ route('admin.fields.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded mr-2">Batal</a>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Perbarui</button>
        </div>
    </form>
</div>
@endsection

