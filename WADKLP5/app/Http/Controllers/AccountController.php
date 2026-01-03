<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    // 1. Show the list (Index)
    // In app/Http/Controllers/AccountController.php

    public function index()
    {
        $accounts = Account::with(['latestIncome', 'latestExpense'])
            // 1. Calculate Total Pemasukan (Sum of transactions where type = income)
            ->withSum(['transactions as total_income' => function ($query) {
                $query->where('type', 'income');
            }], 'amount')
            
            // 2. Calculate Total Pengeluaran (Sum of transactions where type = expense)
            ->withSum(['transactions as total_expense' => function ($query) {
                $query->where('type', 'expense');
            }], 'amount')
            
            ->get();

        return view('accounts.index', compact('accounts'));
    }

    // 2. Show the form (Create)
    public function create()
    {
        return view('accounts.create');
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
        

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil ditambahkan');
    }

    // 4. Show Detail Page
    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    // 5. Show Edit Form
    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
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
            'balance'     => $request->balance,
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