<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['items' => User::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('users.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => ['required', Rule::in(['admin', 'kasir'])],
        ]);

        User::create($data); // password di-hash otomatis oleh cast 'hashed'
        return redirect()->route('users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('users.form', ['item' => User::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id_user, 'id_user')],
            'password' => 'nullable|string|min:6',
            'role'     => ['required', Rule::in(['admin', 'kasir'])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        return redirect()->route('users.index')->with('success', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id_user === $request->user()->id_user) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun yang sedang dipakai.']);
        }

        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Pengguna tidak bisa dihapus karena sudah punya riwayat penjualan.']);
        }

        return redirect()->route('users.index')->with('success', 'Pengguna dihapus.');
    }
}
