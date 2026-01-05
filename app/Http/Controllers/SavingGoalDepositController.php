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
            'account_id' => ['nullable', 'integer'],
        ]);

        $data['user_id']        = $uid;
        $data['saving_goal_id'] = $saving_goal->id;
        $data['amount']         = (float) $data['amount'];

<<<<<<< HEAD
        // Validasi Akun (Cek saldo cukup atau tidak)
        if (!empty($data['account_id'])) {
            $acc = Account::where('id', $data['account_id'])->where('user_id', $uid)->first();
            abort_if(!$acc, 403);

            if ((int)$acc->balance < (int)$data['amount']) {
                return back()->withErrors(['amount' => 'Saldo akun tidak cukup.'])->withInput();
=======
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
>>>>>>> main
            }
        }

        DB::transaction(function () use ($data, $saving_goal) {
            // 1. Simpan Data Tabungan
            SavingGoalDeposit::create($data);

<<<<<<< HEAD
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
=======
            if (! empty($data['account_id'])) {
                Account::where('id', $data['account_id'])
                    ->decrement('balance', (float) $data['amount']);
>>>>>>> main
            }
        });

        return redirect()
            ->route('saving_goals.show', $saving_goal)
            ->with('success', 'Tabungan berhasil ditambahkan.');
    }
}