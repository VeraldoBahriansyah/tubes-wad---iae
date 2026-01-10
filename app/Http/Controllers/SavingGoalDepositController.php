<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\SavingGoal;
use App\Models\SavingGoalDeposit;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SavingGoalDepositController extends Controller
{
    /**
     * Ambil ID user yang sedang login.
     * Route sudah di-protect middleware 'auth',
     * jadi kalau tidak ada user -> 401.
     */
    private function uid(): int
    {
        if (! auth()->check()) {
            abort(401); // Unauthorized
        }

        return (int) auth()->id();
    }

    /**
     * Form tambah setoran (deposit) ke satu saving goal.
     */
    public function create(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $accounts = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        return view('saving_goals.deposits.create', [
            'goal'     => $saving_goal,
            'accounts' => $accounts,
        ]);
    }

    /**
     * Simpan setoran (deposit) ke saving goal tertentu.
     * Optional: bisa mengurangi saldo dari Account kalau account_id diisi.
     */
    public function store(Request $request, SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $data = $request->validate([
            'amount'     => ['required', 'numeric', 'min:1'],
            'date'       => ['required', 'date'],
            'method'     => ['required', 'in:Simpan,Transfer'],
            'note'       => ['nullable', 'string', 'max:255'],
            'account_id' => ['nullable', 'in:bank,ewallet,cash'],
        ]);

        $data['user_id']        = $uid;
        $data['saving_goal_id'] = $saving_goal->id;
        $data['amount']         = (float) $data['amount'];

        if ($data['method'] === 'Transfer' && empty($data['account_id'])) {
        return back()
            ->withErrors(['account_id' => 'Akun wajib dipilih untuk metode Transfer.'])
            ->withInput();
        }

        if ($data['method'] === 'Simpan') {
            $data['account_id'] = null; // paksa null, biar aman
        }

        // account optional, tapi kalau dipilih -> kurangi saldo (biar nyambung ke akun keuangan & dashboard)
        if (! empty($data['account_id'])) {
            $acc = Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->first();

            abort_if(! $acc, 403);

            // optional: cegah saldo minus
            if ((float) $acc->balance < (float) $data['amount']) {
                return back()
                    ->withErrors(['amount' => 'Saldo akun tidak cukup.'])
                    ->withInput();
            }
        }

        DB::transaction(function () use ($data, $uid, $saving_goal) {
            SavingGoalDeposit::create([
                'user_id' => $uid,
                'saving_goal_id' => $saving_goal->id,
                'amount' => (float) $data['amount'],
                'date' => $data['date'],
                'method' => $data['method'],
                'note' => $data['note'] ?? null,
                'account_' => $data['account_type'] ?? null,
            ]);
        });

        return redirect()
            ->route('saving_goals.show', $saving_goal)
            ->with('success', 'Tabungan berhasil ditambahkan.');
    }
}