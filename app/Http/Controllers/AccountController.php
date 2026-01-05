<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    /**
     * Ambil ID user yang sedang login.
     * Kalau tidak ada user yang login -> 401 (harusnya tidak terjadi
     * karena route dilindungi middleware 'auth').
     */
    private function uid(): int
    {
        if (! auth()->check()) {
            abort(401); // Unauthorized
        }

        return (int) auth()->id();
    }

    /**
     * Tampilkan daftar akun keuangan milik user.
     */
    public function index()
    {
        $uid = $this->uid();

        $accounts = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        return view('accounts.index', compact('accounts'));
    }

    /**
     * Tampilkan form buat akun baru.
     */
    public function create()
    {
        return view('accounts.create');
    }

    /**
     * Simpan akun baru.
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'type'        => ['required', 'string', 'max:60'],
            'balance'     => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
        ]);

        $data['user_id'] = $uid;
        $data['balance'] = $data['balance'] ?? 0;

        Account::create($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    /**
     * Detail satu akun.
     */
    public function show(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);

        return view('accounts.show', compact('account'));
    }

    /**
     * Form edit akun.
     */
    public function edit(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);

        return view('accounts.edit', compact('account'));
    }

    /**
     * Update data akun.
     */
    public function update(Request $request, Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'type'        => ['required', 'string', 'max:60'],
            'balance'     => ['nullable', 'numeric'],
            'description' => ['nullable', 'string'],
        ]);

        // Kalau balance tidak diisi, jangan timpa saldo yang sudah ada
        if (! array_key_exists('balance', $data) || $data['balance'] === null) {
            unset($data['balance']);
        }

        $account->update($data);

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil diupdate.');
    }

    /**
     * Hapus akun.
     */
    public function destroy(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);

        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
