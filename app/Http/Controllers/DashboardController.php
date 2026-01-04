<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = auth()->id() ?? 1;

        // 1. Ambil semua akun user
        $accounts = Account::where('user_id', $uid)->orderBy('name')->get();

        // 2. Hitung Total Saldo Berjalan (Sum dari semua akun)
        $totalBalance = $accounts->sum('balance');

        // 3. Kirim data ke view 'dashboard'
        return view('dashboard', compact('accounts', 'totalBalance'));
    }
}