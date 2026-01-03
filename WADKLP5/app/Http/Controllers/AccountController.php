<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    private function uid(): int
    {
        return (int) (auth()->id() ?? 1);
    }

    public function index()
    {
        $uid = $this->uid();
        $accounts = Account::where('user_id', $uid)->orderBy('name')->get();
        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        return view('accounts.create');
    }

    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'name'        => ['required','string','max:120'],
            'type'        => ['required','string','max:60'],
            'balance'     => ['nullable','numeric'],
            'description' => ['nullable','string'],
        ]);

        $data['user_id'] = $uid;
        $data['balance'] = $data['balance'] ?? 0;

        Account::create($data);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function show(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);

        $data = $request->validate([
            'name'        => ['required','string','max:120'],
            'type'        => ['required','string','max:60'],
            'balance'     => ['nullable','numeric'],
            'description' => ['nullable','string'],
        ]);

        if (!array_key_exists('balance', $data) || $data['balance'] === null) {
            unset($data['balance']); // biar gak nimpah saldo kalau kamu gak input
        }

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil diupdate.');
    }

    public function destroy(Account $account)
    {
        abort_if($account->user_id !== $this->uid(), 403);
        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil dihapus.');
    }
}
