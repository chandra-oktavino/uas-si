@extends('layouts.app')
@section('title', 'Pengguna')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Pengguna</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @foreach($items as $i)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $i->nama }}</td>
            <td>{{ $i->username }}</td>
            <td><span class="badge bg-{{ $i->role === 'admin' ? 'dark' : 'secondary' }}">{{ $i->role }}</span></td>
            <td class="text-end">
                <a href="{{ route('users.edit', $i->id_user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                @if($i->id_user !== auth()->user()->id_user)
                <form method="POST" action="{{ route('users.destroy', $i->id_user) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table></div></div>
@endsection
