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
        $uid = $this->uid();

        abort_if($saving_goal->user_id !== $uid, 403);

        $data = $request->validate([
            'amount'     => ['required', 'numeric', 'min:1'],
            'date'       => ['required', 'date'],
            'note'       => ['nullable', 'string', 'max:255'],
            'method'     => ['nullable', 'string', 'max:50'],
            // optional, kalau mau tarik dari akun tertentu
            'account_id' => ['nullable', 'integer'],
        ]);

        $data['user_id']        = $uid;
        $data['saving_goal_id'] = $saving_goal->id;
        $data['amount']         = (float) $data['amount'];

        $account = null;

        // Kalau account_id dikirim -> cek kepemilikan & saldo
        if (! empty($data['account_id'])) {
            $account = Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->first();

            abort_if(! $account, 403);

            if ((float) $account->balance < (float) $data['amount']) {
                return response()->json([
                    'message' => 'Saldo akun tidak cukup.',
                ], 422);
            }
        }

        $deposit = DB::transaction(function () use ($data, $saving_goal, $account) {
            // buat deposit baru
            $deposit = $saving_goal->deposits()->create($data);

            // kalau pakai account -> kurangi saldo
            if ($account) {
                Account::where('id', $account->id)
                    ->decrement('balance', (float) $data['amount']);
            }

            return $deposit;
        });

        return response()->json([
            'message' => 'Deposit added',
            'data'    => $deposit,
        ], 201);
    }
}
