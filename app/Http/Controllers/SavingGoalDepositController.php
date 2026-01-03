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

        // Validasi Akun (Cek saldo cukup atau tidak)
        if (!empty($data['account_id'])) {
            $acc = Account::where('id', $data['account_id'])->where('user_id', $uid)->first();
            abort_if(!$acc, 403);

            if ((int)$acc->balance < (int)$data['amount']) {
                return back()->withErrors(['amount' => 'Saldo akun tidak cukup.'])->withInput();
            }
        }

        DB::transaction(function () use ($data, $saving_goal) {
            // 1. Simpan Data Tabungan
            SavingGoalDeposit::create($data);

            // 2. Jika pakai Akun Keuangan -> Kurangi Saldo & Catat Transaksi
            if (!empty($data['account_id'])) {
                
                // A. Kurangi Saldo (Sudah ada di kodemu sebelumnya)
                Account::where('id', $data['account_id'])
                    ->decrement('balance', (int)$data['amount']);

                // B. [BARU] Catat ke Tabel Transaksi (Supaya muncul di History/Dashboard)
                Transaction::create([
                    'user_id'     => $data['user_id'],
                    'account_id'  => $data['account_id'],
                    'type'        => 'expense', // Dianggap pengeluaran karena uang keluar dari dompet
                    'amount'      => (int)$data['amount'],
                    'date'        => $data['date'],
                    'description' => 'Tabungan: ' . $saving_goal->title, // Contoh: "Tabungan: Beli HP"
                    'category'    => 'Tabungan',
                ]);
            }
        });

        return redirect()->route('saving_goals.show', $saving_goal)
            ->with('success', 'Tabungan berhasil ditambahkan.');
    }
}