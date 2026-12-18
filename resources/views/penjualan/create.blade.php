@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
<h4 class="mb-3">Transaksi Penjualan</h4>
<form method="POST" action="{{ route('penjualan.store') }}" id="formKasir">
    @csrf
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-3"><div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-7">
                        <label class="form-label">Produk</label>
                        <select id="selProduk" class="form-select">
                            @foreach($produk as $p)
                                <option value="{{ $p->id_produk }}">{{ $p->nama_produk }} — Rp {{ number_format($p->harga, 0, ',', '.') }} (stok {{ $p->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Qty</label>
                        <input type="number" id="inpQty" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="button" class="btn btn-success" id="btnTambah" {{ $produk->isEmpty() ? 'disabled' : '' }}>+ Tambah</button>
                    </div>
                </div>
            </div></div>

            <div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
                <thead><tr><th>Produk</th><th class="text-end">Harga</th><th style="width:110px">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                <tbody id="cartBody"></tbody>
            </table></div></div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm"><div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Pelanggan (opsional)</label>
                    <select name="id_pelanggan" class="form-select">
                        <option value="">Umum</option>
                        @foreach($pelanggan as $c)
                            <option value="{{ $c->id_pelanggan }}" @selected(old('id_pelanggan') == $c->id_pelanggan)>{{ $c->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex justify-content-between fs-5 mb-3"><span>Total</span><strong id="lblTotal">Rp 0</strong></div>
                <div class="mb-3">
                    <label class="form-label">Uang Bayar (Rp)</label>
                    <input type="number" name="bayar" id="inpBayar" class="form-control" min="0" step="any" value="{{ old('bayar') }}" required>
                </div>
                <div class="d-flex justify-content-between mb-3"><span>Kembalian</span><strong id="lblKembali">Rp 0</strong></div>
                <button class="btn btn-primary w-100" id="btnSimpan" disabled>Simpan Transaksi</button>
            </div></div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    const produk = @json($produk->keyBy('id_produk'));
    const cart = {};   // id_produk -> jumlah
    const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    const cartBody  = document.getElementById('cartBody');
    const lblTotal  = document.getElementById('lblTotal');
    const lblKembali = document.getElementById('lblKembali');
    const inpBayar  = document.getElementById('inpBayar');
    const btnSimpan = document.getElementById('btnSimpan');

    function total() {
        return Object.entries(cart).reduce((s, [id, q]) => s + Number(produk[id].harga) * q, 0);
    }

    function render() {
        cartBody.innerHTML = '';
        let i = 0;
        for (const [id, qty] of Object.entries(cart)) {
            const p = produk[id];
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${p.nama_produk}
                    <input type="hidden" name="items[${i}][id_produk]" value="${id}">
                    <input type="hidden" name="items[${i}][jumlah]" value="${qty}"></td>
                <td class="text-end">${rp(p.harga)}</td>
                <td><input type="number" class="form-control form-control-sm" min="1" max="${p.stok}" value="${qty}" data-id="${id}"></td>
                <td class="text-end">${rp(p.harga * qty)}</td>
                <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger" data-del="${id}">&times;</button></td>`;
            cartBody.appendChild(tr);
            i++;
        }
        if (i === 0) {
            cartBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Keranjang kosong.</td></tr>';
        }
        hitung();
    }

    function hitung() {
        const t = total();
        const bayar = Number(inpBayar.value || 0);
        lblTotal.textContent = rp(t);
        lblKembali.textContent = rp(Math.max(bayar - t, 0));
        btnSimpan.disabled = !(t > 0 && bayar >= t);
    }

    document.getElementById('btnTambah').addEventListener('click', () => {
        const id = document.getElementById('selProduk').value;
        const qty = Math.max(parseInt(document.getElementById('inpQty').value) || 1, 1);
        if (!id) return;
        cart[id] = Math.min((cart[id] || 0) + qty, produk[id].stok);
        document.getElementById('inpQty').value = 1;
        render();
    });

    cartBody.addEventListener('change', e => {
        const id = e.target.dataset.id;
        if (!id) return;
        cart[id] = Math.min(Math.max(parseInt(e.target.value) || 1, 1), produk[id].stok);
        render();
    });

    cartBody.addEventListener('click', e => {
        const id = e.target.dataset.del;
        if (!id) return;
        delete cart[id];
        render();
    });

    inpBayar.addEventListener('input', hitung);
    render();
</script>
@endsection
