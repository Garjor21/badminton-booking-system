@extends('layouts.app')

@section('title', 'Kelola Data Lapangan')

@section('content')
<div class="mb-6 text-right">
    <a href="{{ route('admin.fields.create') }}"
       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow inline-block">
        + Tambah Lapangan Baru
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($fields as $field)
        <div class="bg-white rounded-lg shadow-md overflow-hidden border border-gray-200">
            <img src="{{ asset('storage/' . $field->image) }}"
                 alt="{{ $field->name }}"
                 class="w-full h-40 object-cover bg-gray-100">

            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-800">{{ $field->name }}</h3>
                <p class="text-sm text-gray-600 mb-3">
                    Harga: <span class="text-green-600 font-semibold">Rp {{ number_format($field->price) }}/jam</span>
                </p>

                <div class="flex justify-between">
                    <a href="{{ route('admin.fields.edit', $field->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-sm">
                        ✏️ Edit
                    </a>

                    <form action="{{ route('admin.fields.destroy', $field->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                            🗑 Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-3 text-center text-gray-500 text-sm">
            Belum ada data lapangan yang tersedia.
        </div>
    @endforelse
</div>
@endsection
