<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use App\Models\SavingGoalDeposit;
use App\Models\Account;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = auth()->id();

        $goals = SavingGoal::where('user_id', $uid)->get()->map(function ($goal) use ($uid) {
            $saved = SavingGoalDeposit::where('saving_goal_id', $goal->id)
                        ->where('user_id', $uid)
                        ->sum('amount');

            $target = (float) $goal->target_amount;
            $percent = $target > 0 ? round(($saved / $target) * 100) : 0;

            return [
                'id' => $goal->id,
                'name' => $goal->title,
                'target' => $target,
                'saved' => $saved,
                'percent' => $percent,
            ];
        });

        return view('dashboard', compact('goals'));
    

        $uid = auth()->id() ?? 1;

        // 1. Ambil semua akun user
        $accounts = Account::where('user_id', $uid)->orderBy('name')->get();

        // 2. Hitung Total Saldo Berjalan (Sum dari semua akun)
        $totalBalance = $accounts->sum('balance');

        // 3. Kirim data ke view 'dashboard'
        return view('dashboard', compact('accounts', 'totalBalance'));
    }
};
    

