<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingGoalDepositApiController extends Controller
{
    /**
     * Ambil ID user dari token Sanctum.
     */
    private function uid(): int
    {
        $id = auth()->id();

        if ($id === null) {
            abort(401); // Unauthorized
        }

        return (int) $id;
    }

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    /**
     * Tambah deposit ke saving goal via API.
     * Route: PUT /api/goals/{saving_goal}/contribute
     */
    public function store(Request $request, SavingGoal $saving_goal)
{
    abort_if($saving_goal->user_id !== auth()->id(), 403);

    $data = $request->validate([
        'amount' => 'required|numeric|min:1',
        'date'   => 'required|date',
        'note'   => 'nullable|string|max:255',
    ]);

    $data['user_id'] = auth()->id();

    $deposit = $saving_goal->deposits()->create($data);

    return response()->json([
        'message' => 'Deposit added',
        'data' => $deposit
    ], 201);
}

}
