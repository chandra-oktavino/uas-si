<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'id_kategori' => 'nullable|exists:kategori,id_kategori',
            'nama_produk' => 'required|string|max:150',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $items = Produk::with('kategori')
            ->when($request->q, fn ($q, $s) => $q->where('nama_produk', 'like', "%{$s}%"))
            ->orderBy('nama_produk')
            ->paginate(15)
            ->withQueryString();

        return view('produk.index', compact('items'));
    }

    public function create()
    {
        return view('produk.form', ['item' => null, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function store(Request $request)
    {
        Produk::create($request->validate($this->rules()));
        return redirect()->route('produk.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('produk.form', ['item' => Produk::findOrFail($id), 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function update(Request $request, string $id)
    {
        Produk::findOrFail($id)->update($request->validate($this->rules()));
        return redirect()->route('produk.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(string $id)
    {
        try {
            Produk::findOrFail($id)->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Produk tidak bisa dihapus karena sudah dipakai di transaksi penjualan.']);
        }
        return redirect()->route('produk.index')->with('success', 'Produk dihapus.');
    }
}
