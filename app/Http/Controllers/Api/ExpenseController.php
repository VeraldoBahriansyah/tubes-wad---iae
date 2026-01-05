<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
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
     * List pengeluaran dengan filter & pagination.
     */
    public function index(Request $request)
    {
        $uid = $this->uid();

        $q = Pengeluaran::query()
            ->where('user_id', $uid)
            ->with(['account:id,name,type,balance']);

        if ($request->filled('account_id')) {
            $q->where('account_id', $request->account_id);
        }
        if ($request->filled('kategori')) {
            $q->where('kategori', $request->kategori);
        }
        if ($request->filled('metode')) {
            $q->where('metode', $request->metode);
        }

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

        $data = $q->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate((int) $request->get('per_page', 10));

        return response()->json($data);
    }

    /**
     * Tambah pengeluaran baru + update saldo akun (-).
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'account_id' => ['required', 'integer'],
            'kategori'   => ['required', 'string', 'max:100'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:0.01'], // decimal(15,2)
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        $account = Account::where('id', $data['account_id'])
            ->where('user_id', $uid)
            ->firstOrFail();

        $created = DB::transaction(function () use ($data, $uid, $account) {
            $expense = Pengeluaran::create([
                'user_id'    => $uid,
                'account_id' => $data['account_id'],
                'tanggal'    => $data['tanggal'],
                'kategori'   => $data['kategori'],
                'metode'     => $data['metode'],
                'nominal'    => $data['nominal'],
                'catatan'    => $data['catatan'] ?? null,
            ]);

            // update saldo akun (-)
            $account->balance = (float) $account->balance - (float) $data['nominal'];
            $account->save();

            return $expense->load('account:id,name,type,balance');
        });

        return response()->json([
            'message' => 'Pengeluaran berhasil ditambahkan',
            'data'    => $created,
        ], 201);
    }

    /**
     * Detail satu pengeluaran.
     */
    public function show(Pengeluaran $expense)
    {
        $uid = $this->uid();
        abort_if($expense->user_id !== $uid, 403);

        return response()->json(
            $expense->load('account:id,name,type,balance')
        );
    }

    /**
     * Update pengeluaran + rekonsiliasi saldo akun.
     */
    public function update(Request $request, Pengeluaran $expense)
    {
        $uid = $this->uid();
        abort_if($expense->user_id !== $uid, 403);

        $data = $request->validate([
            'account_id' => ['required', 'integer'],
            'kategori'   => ['required', 'string', 'max:100'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:0.01'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        $newAccount = Account::where('id', $data['account_id'])
            ->where('user_id', $uid)
            ->firstOrFail();

        DB::transaction(function () use ($expense, $data, $newAccount, $uid) {
            $oldAccountId = (int) $expense->account_id;
            $oldNominal   = (float) $expense->nominal;

            if ($oldAccountId !== (int) $data['account_id']) {
                $oldAccount = Account::where('id', $oldAccountId)
                    ->where('user_id', $uid)
                    ->firstOrFail();

                // balikin dulu pengeluaran lama ke akun lama (+)
                $oldAccount->balance = (float) $oldAccount->balance + $oldNominal;
                $oldAccount->save();

                // kurangi pengeluaran baru di akun baru (-)
                $newAccount->balance = (float) $newAccount->balance - (float) $data['nominal'];
                $newAccount->save();
            } else {
                // akun sama: delta pengeluaran
                $delta = (float) $data['nominal'] - $oldNominal; // kalau naik, saldo berkurang lagi
                $newAccount->balance = (float) $newAccount->balance - $delta;
                $newAccount->save();
            }

            $expense->update([
                'account_id' => $data['account_id'],
                'tanggal'    => $data['tanggal'],
                'kategori'   => $data['kategori'],
                'metode'     => $data['metode'],
                'nominal'    => $data['nominal'],
                'catatan'    => $data['catatan'] ?? null,
            ]);
        });

        return response()->json([
            'message' => 'Pengeluaran berhasil diupdate',
            'data'    => $expense->fresh()->load('account:id,name,type,balance'),
        ]);
    }

    /**
     * Hapus pengeluaran + rollback saldo akun.
     */
    public function destroy(Pengeluaran $expense)
    {
        $uid = $this->uid();
        abort_if($expense->user_id !== $uid, 403);

        DB::transaction(function () use ($expense, $uid) {
            $account = Account::where('id', $expense->account_id)
                ->where('user_id', $uid)
                ->firstOrFail();

            // reverse saldo (+) karena expense dibatalkan
            $account->balance = (float) $account->balance + (float) $expense->nominal;
            $account->save();

            $expense->delete();
        });

        return response()->json([
            'message' => 'Pengeluaran berhasil dihapus',
        ]);
    }

    /**
     * Ringkasan total pengeluaran dalam periode tertentu.
     */
    public function summary(Request $request)
    {
        $uid = $this->uid();

        $q = Pengeluaran::where('user_id', $uid);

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
            'period'        => $request->get('period'),
            'total_expense' => $total,
        ]);
    }

    /**
     * Ringkasan pengeluaran per kategori.
     */
    public function byCategory(Request $request)
    {
        $uid = $this->uid();

        $q = Pengeluaran::where('user_id', $uid);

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

        $rows = $q->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'period' => $request->get('period'),
            'data'   => $rows,
        ]);
    }
}
