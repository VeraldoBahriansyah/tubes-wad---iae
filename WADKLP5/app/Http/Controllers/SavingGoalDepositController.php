<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\SavingGoal;
use App\Models\SavingGoalDeposit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingGoalDepositController extends Controller
{
    private function uid(): int
    {
        return (int) (auth()->id() ?? 1);
    }

    public function create(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $accounts = Account::where('user_id', $uid)->orderBy('name')->get();

        return view('saving_goals.deposits.create', [
            'goal' => $saving_goal,
            'accounts' => $accounts,
        ]);
    }

    public function store(Request $request, SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $data = $request->validate([
            'amount'     => 'required|numeric|min:1',
            'date'       => 'required|date',
            'method'     => 'required|in:Simpan,Transfer',
            'note'       => 'nullable|string|max:255',
            'account_id' => 'nullable|integer',
        ]);

        $data['user_id'] = $uid;
        $data['saving_goal_id'] = $saving_goal->id;
        $data['amount'] = (int) $data['amount'];

        // account optional, tapi kalau dipilih -> kurangi saldo (biar nyambung ke akun keuangan & dashboard)
        if (!empty($data['account_id'])) {
            $acc = Account::where('id', $data['account_id'])->where('user_id', $uid)->first();
            abort_if(!$acc, 403);

            // optional: cegah saldo minus
            if ((int)$acc->balance < (int)$data['amount']) {
                return back()->withErrors(['amount' => 'Saldo akun tidak cukup.'])->withInput();
            }
        }

        DB::transaction(function () use ($data) {
            SavingGoalDeposit::create($data);

            if (!empty($data['account_id'])) {
                Account::where('id', $data['account_id'])
                    ->decrement('balance', (int)$data['amount']);
            }
        });

        return redirect()->route('saving_goals.show', $saving_goal)
            ->with('success', 'Tabungan berhasil ditambahkan.');
    }
}
