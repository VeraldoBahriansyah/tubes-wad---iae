<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemasukan;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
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

    /**
     * List pemasukan dengan filter & pagination.
     */
    public function index(Request $request)
    {
        $uid = $this->uid();

        $q = Pemasukan::query()
            ->where('user_id', $uid)
            ->with(['account:id,name,type,balance']);

        // filters optional
        if ($request->filled('account_id')) {
            $q->where('account_id', $request->account_id);
        }
        if ($request->filled('kategori')) {
            $q->where('kategori', $request->kategori);
        }
        if ($request->filled('metode')) {
            $q->where('metode', $request->metode);
        }

        // filter periode YYYY-MM (misal 2025-01)
        if ($request->filled('period')) {
            [$y, $m] = explode('-', $request->period);
            $q->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
        }

        // filter range tanggal
        if ($request->filled('date_from')) {
            $q->whereDate('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $q->whereDate('tanggal', '<=', $request->date_to);
        }

        $data = $q->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate((int) $request->get('per_page', 10));

        return response()->json($data);
    }

    /**
     * Tambah pemasukan baru + update saldo akun (+).
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'account_id' => ['required', 'integer'],
            'kategori'   => ['required', 'string', 'max:120'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string'],
        ]);

        $account = Account::where('id', $data['account_id'])
            ->where('user_id', $uid)
            ->firstOrFail();

        $created = DB::transaction(function () use ($data, $uid, $account) {
            $income = Pemasukan::create([
                'user_id'    => $uid,
                'account_id' => $data['account_id'],
                'kategori'   => $data['kategori'],
                'metode'     => $data['metode'],
                'tanggal'    => $data['tanggal'],
                'nominal'    => $data['nominal'],
                'catatan'    => $data['catatan'] ?? null,
            ]);

            // update saldo akun (+)
            $account->balance = (float) $account->balance + (float) $data['nominal'];
            $account->save();

            return $income->load('account:id,name,type,balance');
        });

        return response()->json([
            'message' => 'Pemasukan berhasil ditambahkan',
            'data'    => $created,
        ], 201);
    }

    /**
     * Detail satu pemasukan.
     */
    public function show(Pemasukan $income)
    {
        $uid = $this->uid();
        abort_if($income->user_id !== $uid, 403);

        return response()->json(
            $income->load('account:id,name,type,balance')
        );
    }

    /**
     * Update pemasukan + rekonsiliasi saldo akun.
     */
    public function update(Request $request, Pemasukan $income)
    {
        $uid = $this->uid();
        abort_if($income->user_id !== $uid, 403);

        $data = $request->validate([
            'account_id' => ['required', 'integer'],
            'kategori'   => ['required', 'string', 'max:120'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string'],
        ]);

        $newAccount = Account::where('id', $data['account_id'])
            ->where('user_id', $uid)
            ->firstOrFail();

        DB::transaction(function () use ($income, $data, $newAccount, $uid) {
            $oldAccountId = (int) $income->account_id;
            $oldNominal   = (float) $income->nominal;

            // jika pindah akun, balikin saldo lama dulu
            if ($oldAccountId !== (int) $data['account_id']) {
                $oldAccount = Account::where('id', $oldAccountId)
                    ->where('user_id', $uid)
                    ->firstOrFail();

                $oldAccount->balance = (float) $oldAccount->balance - $oldNominal;
                $oldAccount->save();

                $newAccount->balance = (float) $newAccount->balance + (float) $data['nominal'];
                $newAccount->save();
            } else {
                // akun sama: adjust delta
                $delta = (float) $data['nominal'] - $oldNominal;
                $newAccount->balance = (float) $newAccount->balance + $delta;
                $newAccount->save();
            }

            $income->update([
                'account_id' => $data['account_id'],
                'kategori'   => $data['kategori'],
                'metode'     => $data['metode'],
                'tanggal'    => $data['tanggal'],
                'nominal'    => $data['nominal'],
                'catatan'    => $data['catatan'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Pemasukan berhasil diupdate',
            'data'    => $income->fresh()->load('account:id,name,type,balance'),
        ]);
    }

    /**
     * Hapus pemasukan + rollback saldo akun.
     */
    public function destroy(Pemasukan $income)
    {
        $uid = $this->uid();
        abort_if($income->user_id !== $uid, 403);

        DB::transaction(function () use ($income, $uid) {
            $account = Account::where('id', $income->account_id)
                ->where('user_id', $uid)
                ->firstOrFail();

            // reverse saldo (-)
            $account->balance = (float) $account->balance - (float) $income->nominal;
            $account->save();

            $income->delete();
        });

        return response()->json([
            'message' => 'Pemasukan berhasil dihapus',
        ]);
    }

    /**
     * Ringkasan total pemasukan dalam periode tertentu.
     */
    public function summary(Request $request)
    {
        $uid = $this->uid();

        $q = Pemasukan::where('user_id', $uid);

        if ($request->filled('period')) {
            [$y, $m] = explode('-', $request->period);
            $q->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
        }
        if ($request->filled('date_from')) {
            $q->whereDate('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $q->whereDate('tanggal', '<=', $request->date_to);
        }

        $total = (float) $q->sum('nominal');

        return response()->json([
            'period'       => $request->get('period'),
            'total_income' => $total,
        ]);
    }
}
