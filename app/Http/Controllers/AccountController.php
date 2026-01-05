<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AccountController extends Controller
{
<<<<<<< HEAD
    // 1. Show
    public function index()
        {
            $uid = auth()->id();

            $accounts = Account::where('user_id', $uid)
                ->with(['latestIncome', 'latestExpense'])
                ->with(['transactions' => function($q) {
                    $q->limit(50); // Limit 50
                }])
                ->get();
        //return response()->json($accounts); //postman tes
=======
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

>>>>>>> main
        return view('accounts.index', compact('accounts'));
        }

<<<<<<< HEAD
    // 2. Create
=======
    /**
     * Tampilkan form buat akun baru.
     */
>>>>>>> main
    public function create()
        {
            // Banks API
            $response = Http::withoutVerifying()->get('https://raw.githubusercontent.com/mul14/gudang-data/master/bank/bank.json');
            $banks = $response->json(); 

<<<<<<< HEAD
            //E-Wallets
            $ewallets = [
                ['name' => 'GoPay', 'code' => 'GOPAY'],
                ['name' => 'OVO', 'code' => 'OVO'],
                ['name' => 'DANA', 'code' => 'DANA'],
                ['name' => 'ShopeePay', 'code' => 'SHOPEEPAY'],
            ];

            return view('accounts.create', compact('banks', 'ewallets'));
        }

    // 3. Store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'balance' => 'required|numeric',
            'description' => 'nullable'
=======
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
>>>>>>> main
        ]);

        Account::create([
            'user_id'     => auth()->id(),
            'name'        => $request->name,
            'type'        => $request->type,
            'balance'     => $request->balance,
            'description' => $request->description,
        ]);
        

<<<<<<< HEAD
        return redirect()->route('accounts.index')
                ->with('success', 'Congratulations! Your account has been successfully created.');
    }

    // 4. Detail
    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    // 5. Edit
    public function edit(Account $account)
        {
            $response = Http::withoutVerifying()->get('https://raw.githubusercontent.com/mul14/gudang-data/master/bank/bank.json');
            $banks = $response->json(); 

            $ewallets = [
                ['name' => 'GoPay', 'code' => 'GOPAY'],
                ['name' => 'OVO', 'code' => 'OVO'],
                ['name' => 'DANA', 'code' => 'DANA'],
                ['name' => 'ShopeePay', 'code' => 'SHOPEEPAY'],
            ];

            return view('accounts.edit', compact('account', 'banks', 'ewallets'));
=======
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
>>>>>>> main
        }

    // 6. Update
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'description' => 'nullable'
        ]);

<<<<<<< HEAD
        $account->update([
            'name'        => $request->name,
            'type'        => $request->type,
            'description' => $request->description,
        ]);
        

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil diperbarui');
    }

    // 7. Delete
    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Akun berhasil dihapus');
=======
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
>>>>>>> main
    }
}
