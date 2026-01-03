<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AccountController extends Controller
{
    // 1. Show the list (Index)
    // In app/Http/Controllers/AccountController.php

    public function index()
        {
            $uid = auth()->id() ?? 1;

            $accounts = Account::where('user_id', $uid)
                ->with(['latestIncome', 'latestExpense'])
                // Add this line to load history for the scrollable view:
                ->with(['transactions' => function($q) {
                    $q->limit(50); // Limit to last 50 transactions for performance
                }])
                ->get();

            return view('accounts.index', compact('accounts'));
        }

    // 2. Show the form (Create)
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

            // C. Send BOTH to the view
            return view('accounts.create', compact('banks', 'ewallets'));
        }

    // 3. Save the data (Store)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'balance' => 'required|numeric',
            'description' => 'nullable'
        ]);

        Account::create([
            'user_id'     => 1, // sementara karena belum ada auth
            'name'        => $request->name,
            'type'        => $request->type,
            'balance'     => $request->balance,
            'description' => $request->description,
        ]);
        

        return redirect()->route('accounts.index')
                // Update this line below:
                ->with('success', 'Congratulations! Your account has been successfully created.');
    }

    // 4. Show Detail Page
    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    // 5. Show Edit Form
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

    // 6. Update Data
    public function update(Request $request, Account $account)
    {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'description' => 'nullable'
        ]);

        // Standard update (we will handle balance changes separately if needed later)
        $account->update([
            'name'        => $request->name,
            'type'        => $request->type,
            'description' => $request->description,
        ]);
        

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil diperbarui');
    }

    // 7. Delete Data
    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Akun berhasil dihapus');
    }
}