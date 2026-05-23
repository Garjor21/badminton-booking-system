<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::all();
        return view('admin.fields.index', compact('fields'));
    }

    public function create()
    {
        return view('admin.fields.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'price' => 'required|numeric|min:10000',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $imagePath = $request->file('image')->store('lapangan', 'public');

    Field::create([
        'name' => $request->name,
        'price' => $request->price,
        'image' => $imagePath, // Simpan path saja
    ]);

    return redirect()->route('admin.fields.index')->with('success', 'Lapangan berhasil ditambahkan.');
}


    public function edit(Field $field)
    {
        return view('admin.fields.edit', compact('field'));
    }

    public function update(Request $request, Field $field)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'price' => 'required|numeric|min:10000',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('lapangan', 'public');
        $field->image = $imagePath;
    }

    $field->name = $request->name;
    $field->price = $request->price;
    $field->save();

    return redirect()->route('admin.fields.index')->with('success', 'Lapangan berhasil diperbarui.');
}


    public function destroy(Field $field)
    {
        $field->delete();
        return redirect()->route('admin.fields.index')->with('success', 'Lapangan berhasil dihapus.');
    }
}
