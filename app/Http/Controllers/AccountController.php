<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AccountController extends Controller
{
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
        return view('accounts.index', compact('accounts'));
        }

    // 2. Create
    public function create()
        {
            // Banks API
            $response = Http::withoutVerifying()->get('https://raw.githubusercontent.com/mul14/gudang-data/master/bank/bank.json');
            $banks = $response->json(); 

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
        ]);

        Account::create([
            'user_id'     => auth()->id(),
            'name'        => $request->name,
            'type'        => $request->type,
            'balance'     => $request->balance,
            'description' => $request->description,
        ]);
        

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
        }

    // 6. Update
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'description' => 'nullable'
        ]);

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
    }
}
