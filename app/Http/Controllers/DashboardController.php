<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use App\Models\SavingGoalDeposit;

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
    }
}
