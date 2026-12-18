<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return view('kategori.index', ['items' => Kategori::withCount('produk')->orderBy('nama_kategori')->get()]);
    }

    public function create()
    {
        return view('kategori.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        Kategori::create($request->validate(['nama_kategori' => 'required|string|max:100']));
        return redirect()->route('kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('kategori.form', ['item' => Kategori::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        Kategori::findOrFail($id)->update($request->validate(['nama_kategori' => 'required|string|max:100']));
        return redirect()->route('kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(string $id)
    {
        // Produk terkait otomatis menjadi tanpa kategori (ON DELETE SET NULL)
        Kategori::findOrFail($id)->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori dihapus.');
    }
}
