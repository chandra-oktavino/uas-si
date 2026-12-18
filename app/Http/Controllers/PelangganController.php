<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'   => 'required|string|max:100',
            'alamat' => 'nullable|string',
            'no_hp'  => 'nullable|string|max:20',
        ];
    }

    public function index(Request $request)
    {
        $items = Pelanggan::when($request->q, fn ($q, $s) => $q->where('nama', 'like', "%{$s}%"))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('pelanggan.index', compact('items'));
    }

    public function create()
    {
        return view('pelanggan.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        Pelanggan::create($request->validate($this->rules()));
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('pelanggan.form', ['item' => Pelanggan::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        Pelanggan::findOrFail($id)->update($request->validate($this->rules()));
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan diperbarui.');
    }

    public function destroy(string $id)
    {
        // Penjualan terkait otomatis menjadi tanpa pelanggan (ON DELETE SET NULL)
        Pelanggan::findOrFail($id)->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Pelanggan dihapus.');
    }
}
