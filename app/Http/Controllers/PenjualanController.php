<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['user', 'pelanggan'])
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('id_user', $request->user()->id_user))
            ->when($request->dari, fn ($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($request->sampai, fn ($q, $d) => $q->whereDate('tanggal', '<=', $d));

        $total = (clone $query)->sum('total_harga');
        $items = $query->orderByDesc('id_penjualan')->paginate(15)->withQueryString();

        return view('penjualan.index', compact('items', 'total'));
    }

    public function create()
    {
        return view('penjualan.create', [
            'produk'    => Produk::where('stok', '>', 0)->orderBy('nama_produk')->get(['id_produk', 'nama_produk', 'harga', 'stok']),
            'pelanggan' => Pelanggan::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan'        => 'nullable|exists:pelanggan,id_pelanggan',
            'bayar'               => 'required|numeric|min:0',
            'items'               => 'required|array|min:1',
            'items.*.id_produk'   => 'required|integer|distinct|exists:produk,id_produk',
            'items.*.jumlah'      => 'required|integer|min:1',
        ]);

        try {
            $id = DB::transaction(function () use ($data, $request) {
                $total = 0;
                $rows = [];

                foreach ($data['items'] as $item) {
                    // Kunci baris produk agar stok aman dari transaksi bersamaan
                    $produk = Produk::lockForUpdate()->findOrFail($item['id_produk']);

                    if ($produk->stok < $item['jumlah']) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak cukup (sisa {$produk->stok}).");
                    }

                    // Harga selalu diambil dari database, bukan dari browser
                    $subtotal = (float) $produk->harga * (int) $item['jumlah'];
                    $total += $subtotal;

                    $rows[] = [
                        'id_produk' => $produk->id_produk,
                        'jumlah'    => (int) $item['jumlah'],
                        'harga'     => $produk->harga,
                        'subtotal'  => $subtotal,
                    ];

                    $produk->decrement('stok', (int) $item['jumlah']);
                }

                if ((float) $data['bayar'] < $total) {
                    throw new \RuntimeException('Uang bayar kurang dari total belanja.');
                }

                $penjualan = Penjualan::create([
                    'id_user'      => $request->user()->id_user,
                    'id_pelanggan' => $data['id_pelanggan'] ?? null,
                    'tanggal'      => now(),
                    'total_harga'  => $total,
                    'bayar'        => $data['bayar'],
                    'kembalian'    => (float) $data['bayar'] - $total,
                ]);

                $penjualan->details()->createMany($rows);

                return $penjualan->id_penjualan;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }

        return redirect()->route('penjualan.show', $id)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Request $request, string $id)
    {
        $penjualan = Penjualan::with(['user', 'pelanggan', 'details.produk'])->findOrFail($id);

        abort_if(! $request->user()->isAdmin() && $penjualan->id_user !== $request->user()->id_user, 403);

        return view('penjualan.show', compact('penjualan'));
    }

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $penjualan = Penjualan::with('details')->findOrFail($id);

            // Kembalikan stok sebelum transaksi dihapus
            foreach ($penjualan->details as $d) {
                Produk::where('id_produk', $d->id_produk)->increment('stok', $d->jumlah);
            }

            $penjualan->delete(); // detail ikut terhapus (ON DELETE CASCADE)
        });

        return redirect()->route('penjualan.index')->with('success', 'Transaksi dihapus dan stok dikembalikan.');
    }
}
