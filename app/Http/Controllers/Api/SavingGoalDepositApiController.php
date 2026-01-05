<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;

class SavingGoalDepositApiController extends Controller
{
    public function store(Request $request, SavingGoal $saving_goal)
    {
        abort_if($saving_goal->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
            'date' => 'required|date',
            'note' => 'nullable|string|max:255',
        ]);

        $deposit = $saving_goal->deposits()->create($data);

        return response()->json([
            'message' => 'Deposit added',
            'data' => $deposit
        ], 201);
    }
}
