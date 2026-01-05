<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Pemasukan;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PemasukanController extends Controller
{
    /**
     * Ambil ID user yang sedang login.
     * Karena route sudah dibungkus middleware 'auth',
     * seharusnya selalu ada user. Kalau tidak -> 401.
     */
    private function uid(): int
    {
        if (! auth()->check()) {
            abort(401); // Unauthorized
        }

        return (int) auth()->id();
    }

    /**
     * List pemasukan dengan filter + summary bulan ini.
     */
    public function index(Request $request)
    {
        $uid = $this->uid();

        $q        = $request->get('q');
        $kategori = $request->get('kategori');
        $akun     = $request->get('akun');

        $query = Pemasukan::with('account')
            ->where('user_id', $uid)
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('kategori', 'like', "%{$q}%")
                    ->orWhere('catatan', 'like', "%{$q}%")
                    ->orWhere('metode', 'like', "%{$q}%");
            });
        }

        if ($kategori && $kategori !== 'all') {
            $query->where('kategori', $kategori);
        }

        if ($akun && $akun !== 'all') {
            $query->where('account_id', $akun);
        }

        $items = $query->get();

        // Summary bulan ini
        $now        = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd   = $now->copy()->endOfMonth();

        $monthQuery = Pemasukan::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd]);

        $totalBulanIni   = (int) $monthQuery->sum('nominal');
        $jumlahTransaksi = (int) $monthQuery->count();

        $daysSoFar  = max(1, (int) $now->day);
        $rataHarian = (int) floor($totalBulanIni / $daysSoFar);

        $kategoriTertinggi = Pemasukan::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->value('kategori') ?? '-';

        $akunList = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $kategoriList = Pemasukan::where('user_id', $uid)
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $grouped = $items->groupBy(fn ($x) => $x->tanggal->format('Y-m-d'));

        return view('pemasukan.index', compact(
            'grouped', 'akunList', 'kategoriList',
            'totalBulanIni', 'jumlahTransaksi', 'rataHarian', 'kategoriTertinggi'
        ));
    }

    /**
     * Form tambah pemasukan.
     */
    public function create()
    {
        $uid = $this->uid();

        $akunList = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $kategoriList = [
            'Gaji', 'Bonus', 'Hadiah', 'Investasi', 'Penjualan', 'Lainnya',
        ];

        $metodeList = ['Tunai', 'Transfer', 'E-Wallet'];

        return view('pemasukan.create', compact('akunList', 'kategoriList', 'metodeList'));
    }

    /**
     * Simpan pemasukan baru + update saldo akun + catat di transactions.
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'kategori'   => ['required', 'string'],
            'metode'     => ['required', 'string'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string'],
        ]);

        $data['user_id'] = $uid;
<<<<<<< HEAD
    
        $created = DB::transaction(function () use ($data) {
            // 1) Simpan ke tabel Pemasukan
            $pemasukan = Pemasukan::create($data);
    
            // 2) Update saldo Account
            Account::where('id', $data['account_id'])
                ->increment('balance', (float)$data['nominal']);
    
            // 3) Simpan ke Transactions (FIXED: Pakai 'description', bukan 'note')
=======

        // pastikan account_id benar-benar milik user yang bersangkutan
        abort_unless(
            Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->exists(),
            403
        );

        $created = DB::transaction(function () use ($data) {
            // 1) simpan ke tabel pemasukans
            $pemasukan = Pemasukan::create($data);

            // 2) update saldo account (balance disimpan di tabel accounts)
            Account::where('id', $data['account_id'])
                ->increment('balance', (float) $data['nominal']);

            // 3) simpan ke tabel transactions (log pemasukan)
>>>>>>> main
            Transaction::create([
                'user_id'     => $data['user_id'],
                'account_id'  => $data['account_id'],
                'type'        => 'income',
                'amount'      => (float)$data['nominal'],
                'date'        => $data['tanggal'],
                'description' => $data['catatan'] ?? $data['kategori'], // Ini kunci agar tidak "Tanpa Keterangan"
            ]);

<<<<<<< HEAD
            return $pemasukan;
=======
            return $pemasukan->load('account');
>>>>>>> main
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pemasukan berhasil ditambahkan.',
                'data'    => $created,
            ], 201);
        }

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    /**
     * Detail 1 pemasukan + sedikit insight.
     */
    public function show(Pemasukan $pemasukan)
    {
        $uid = $this->uid();
        abort_if($pemasukan->user_id !== $uid, 403);

        $pemasukan->load('account');

        $monthStart = $pemasukan->tanggal->copy()->startOfMonth();
        $monthEnd   = $pemasukan->tanggal->copy()->endOfMonth();

        $totalKategoriBulanIni = (int) Pemasukan::where('user_id', $uid)
            ->where('kategori', $pemasukan->kategori)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->sum('nominal');

        $avg = (int) Pemasukan::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->avg('nominal');

        $insight1 = ($avg > 0 && $pemasukan->nominal <= 2 * $avg)
            ? 'Sesuai dengan pola pemasukan normal'
            : 'Pemasukan di atas pola normal';

        return view('pemasukan.show', compact(
            'pemasukan',
            'totalKategoriBulanIni',
            'insight1'
        ));
    }

    /**
     * Form edit pemasukan.
     */
    public function edit(Pemasukan $pemasukan)
    {
        $uid = $this->uid();
        abort_if($pemasukan->user_id !== $uid, 403);

        $akunList = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $kategoriList = ['Gaji', 'Bonus', 'Hadiah', 'Investasi', 'Penjualan', 'Lainnya'];
        $metodeList = ['Tunai', 'Transfer', 'E-Wallet'];

        return view('pemasukan.edit', compact(
            'pemasukan',
            'akunList',
            'kategoriList',
            'metodeList'
        ));
    }

    /**
     * Update pemasukan + adjust saldo akun.
     */
    public function update(Request $request, Pemasukan $pemasukan)
    {
        $uid = $this->uid();
        abort_if($pemasukan->user_id !== $uid, 403);

        $oldNominal   = (float) $pemasukan->nominal;
        $oldAccountId = (int) $pemasukan->account_id;

        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'kategori'   => ['required', 'string', 'max:100'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        // Pastikan account tujuan milik user
        abort_unless(
            Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->exists(),
            403
        );

<<<<<<< HEAD
        DB::transaction(function () use ($pemasukan, $data, $oldNominal, $oldAccountId, $uid) {
            $pemasukan->update($data);

            // Reconcile Balance
            if ($oldAccountId === (int)$data['account_id']) {
                $diff = (float)$data['nominal'] - $oldNominal;
=======
        $updated = DB::transaction(function () use ($pemasukan, $data, $oldNominal, $oldAccountId) {
            // update data pemasukan
            $pemasukan->update($data);

            // sesuaikan saldo akun
            if ($oldAccountId === (int) $data['account_id']) {
                $diff = (float) $data['nominal'] - $oldNominal;
>>>>>>> main
                Account::where('id', $oldAccountId)->increment('balance', $diff);
            } else {
                // pindah akun: kurangi saldo akun lama, tambah ke akun baru
                Account::where('id', $oldAccountId)->decrement('balance', $oldNominal);
                Account::where('id', (int) $data['account_id'])->increment('balance', (float) $data['nominal']);
            }

            // Log update di Transaction (Opsional: Agar history tercatat ada perubahan)
            Transaction::create([
                'user_id'     => $uid,
                'account_id'  => (int)$data['account_id'],
                'type'        => 'income',
                'amount'      => (float)$data['nominal'],
                'date'        => $data['tanggal'],
                'description' => 'Edit: ' . ($data['catatan'] ?? $data['kategori']),
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pemasukan berhasil diperbarui.',
                'data'    => $updated,
            ]);
        }

        return redirect()
            ->route('pemasukan.show', $pemasukan)
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    /**
     * Hapus pemasukan + kurangi saldo akun.
     */
    public function destroy(Request $request, Pemasukan $pemasukan)
    {
        $uid = $this->uid();
        abort_if($pemasukan->user_id !== $uid, 403);

        DB::transaction(function () use ($pemasukan, $uid) {
            // Kembalikan saldo (Kurangi karena ini pemasukan yang dihapus)
            Account::where('id', $pemasukan->account_id)->decrement('balance', (float)$pemasukan->nominal);
            
            // Log penghapusan di Transaction (Opsional)
            Transaction::create([
                'user_id'     => $uid,
                'account_id'  => (int)$pemasukan->account_id,
                'type'        => 'expense', // Expense semu untuk mencatat pengurangan saldo
                'amount'      => (float)$pemasukan->nominal,
                'date'        => now()->toDateString(),
                'description' => 'Rollback/Hapus: ' . ($pemasukan->kategori ?? 'Pemasukan'),
            ]);

            $pemasukan->delete();
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pemasukan berhasil dihapus.',
            ]);
        }

        return redirect()
            ->route('pemasukan.index')
            ->with('success', 'Pemasukan berhasil dihapus.');
    }
}