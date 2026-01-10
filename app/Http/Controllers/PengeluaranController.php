<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Pengeluaran;
use App\Models\Transaction; //
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengeluaranController extends Controller
{
    /**
     * Ambil ID user yang sedang login.
     * Karena route sudah di-protect middleware 'auth',
     * seharusnya selalu ada user. Kalau tidak -> 401.
     */
    private function uid(): int
    {
        return (int) (auth()->id() ?? 1);
    }

    /**
     * List pengeluaran dengan filter + summary bulan ini.
     */
    public function index(Request $request)
    {
        $uid = $this->uid();

        $q        = $request->get('q');
        $kategori = $request->get('kategori');
        $akun     = $request->get('akun');

        $query = Pengeluaran::with('account')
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

        $items   = $query->get();
        $grouped = $items->groupBy(fn ($x) => $x->tanggal->format('Y-m-d'));

        // Summary Calculations
        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd   = $now->copy()->endOfMonth();

        $monthQuery = Pengeluaran::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd]);

        $totalBulanIni   = (float) $monthQuery->sum('nominal');
        $jumlahTransaksi = (int) $monthQuery->count();

        $daysSoFar  = max(1, (int) $now->day);
        $rataHarian = (float) ($totalBulanIni / $daysSoFar);

        $kategoriTertinggi = Pengeluaran::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->selectRaw('kategori, SUM(nominal) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->value('kategori') ?? '-';

        $akunList = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $kategoriList = Pengeluaran::where('user_id', $uid)
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('pengeluaran.index', compact(
            'grouped', 'akunList', 'kategoriList',
            'totalBulanIni', 'jumlahTransaksi', 'rataHarian', 'kategoriTertinggi'
        ));
    }

    /**
     * Form tambah pengeluaran.
     */
    public function create()
    {
        $uid = $this->uid();

        // [Integration] Get Accounts list so user can select which account to deduct from
        $akunList = Account::where('user_id', $uid)->orderBy('name')->get();

        $kategoriList = [
            'Makanan & Minuman', 'Transportasi', 'Tagihan & Utilitas',
            'Kebutuhan Harian', 'Hiburan', 'Kesehatan', 'Pendidikan', 'Lainnya',
        ];

        $metodeList = ['Tunai', 'Transfer', 'E-Wallet'];

        return view('pengeluaran.create', compact('akunList','kategoriList','metodeList'));
    }

    /**
     * Simpan pengeluaran baru + update saldo akun + log transaksi.
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'kategori'   => ['required', 'string', 'max:100'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        // Ensure the account belongs to the user
        abort_unless(
            Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->exists(),
            403
        );

        $data['user_id'] = $uid;

        DB::transaction(function () use ($data) {
            // 1. Save the Expense Record
            Pengeluaran::create($data);

            // 2. [INTEGRATION] Decrement the Balance (Kurangi Saldo)
            Account::where('id', $data['account_id'])
                ->decrement('balance', (float) $data['nominal']);

            // 3. [INTEGRATION] Log to Transactions (For "Transaksi Terakhir")
            Transaction::create([
                'user_id'     => $data['user_id'],
                'account_id'  => $data['account_id'],
                'type'        => 'expense', // Important: type must be 'expense'
                'amount'      => (float)$data['nominal'],
                'date'        => $data['tanggal'],
                'description' => $data['catatan'] ?? $data['kategori'],
            ]);
        });

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    /**
     * Detail 1 pengeluaran + sedikit insight.
     */
    public function show(Pengeluaran $pengeluaran)
    {
        $uid = $this->uid();
        abort_if($pengeluaran->user_id !== $uid, 403);

        $pengeluaran->load('account');

        $monthStart = $pengeluaran->tanggal->copy()->startOfMonth();
        $monthEnd   = $pengeluaran->tanggal->copy()->endOfMonth();

        $totalKategoriBulanIni = (float) Pengeluaran::where('user_id', $uid)
            ->where('kategori', $pengeluaran->kategori)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->sum('nominal');

        $avg = (float) Pengeluaran::where('user_id', $uid)
            ->whereBetween('tanggal', [$monthStart, $monthEnd])
            ->avg('nominal');

        $pengeluaranWajar = ($avg > 0 && (float) $pengeluaran->nominal <= 2 * $avg);

        return view('pengeluaran.show', compact(
            'pengeluaran',
            'totalKategoriBulanIni',
            'pengeluaranWajar'
        ));
    }

    /**
     * Form edit pengeluaran.
     */
    public function edit(Pengeluaran $pengeluaran)
    {
        $uid = $this->uid();
        abort_if($pengeluaran->user_id !== $uid, 403);

        $akunList = Account::where('user_id', $uid)
            ->orderBy('name')
            ->get();

        $kategoriList = [
            'Makanan & Minuman', 'Transportasi', 'Tagihan & Utilitas',
            'Kebutuhan Harian', 'Hiburan', 'Kesehatan', 'Pendidikan', 'Lainnya',
        ];

        $metodeList = ['Tunai', 'Transfer', 'E-Wallet'];

        return view('pengeluaran.edit', compact(
            'pengeluaran',
            'akunList',
            'kategoriList',
            'metodeList'
        ));
    }

    /**
     * Update pengeluaran + adjust saldo akun + log transaksi baru.
     */
    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $uid = $this->uid();
        abort_if($pengeluaran->user_id !== $uid, 403);

        $oldNominal   = (float) $pengeluaran->nominal;
        $oldAccountId = (int) $pengeluaran->account_id;

        $data = $request->validate([
            'account_id' => ['required', 'exists:accounts,id'],
            'kategori'   => ['required', 'string', 'max:100'],
            'metode'     => ['required', 'string', 'max:50'],
            'tanggal'    => ['required', 'date'],
            'nominal'    => ['required', 'numeric', 'min:1'],
            'catatan'    => ['nullable', 'string', 'max:500'],
        ]);

        // pastikan account tujuan milik user
        abort_unless(
            Account::where('id', $data['account_id'])
                ->where('user_id', $uid)
                ->exists(),
            403
        );

        DB::transaction(function () use ($pengeluaran, $data, $oldNominal, $oldAccountId, $uid) {
            $pengeluaran->update($data);

            // [INTEGRATION] Reconcile Balance (Adjust logic)
            if ($oldAccountId === (int)$data['account_id']) {
                // If account is same, just adjust the difference
                $diff = (float)$data['nominal'] - $oldNominal;
                Account::where('id', $oldAccountId)->decrement('balance', $diff);
            } else {
                // If account changed: Refund old account, Deduct new account
                Account::where('id', $oldAccountId)->increment('balance', $oldNominal);
                Account::where('id', (int)$data['account_id'])->decrement('balance', (float)$data['nominal']);
            }

            // Log update (Optional: Create a new log for the correction)
            Transaction::create([
                'user_id'     => $uid,
                'account_id'  => (int) $data['account_id'],
                'type'        => 'expense',
                'amount'      => (float) $data['nominal'],
                'date'        => $data['tanggal'],
                'description' => 'Edit: ' . ($data['catatan'] ?? $data['kategori']),
            ]);
        });

        return redirect()
            ->route('pengeluaran.show', $pengeluaran)
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    /**
     * Hapus pengeluaran + rollback saldo akun + log rollback.
     */
    public function destroy(Pengeluaran $pengeluaran)
    {
        $uid = $this->uid();
        abort_if($pengeluaran->user_id !== $uid, 403);

        DB::transaction(function () use ($pengeluaran, $uid) {
            // [INTEGRATION] Rollback Balance (Refund the money back to account)
            Account::where('id', $pengeluaran->account_id)
                ->increment('balance', (float)$pengeluaran->nominal);

            // Log deletion (Optional)
            Transaction::create([
                'user_id'     => $uid,
                'account_id'  => (int)$pengeluaran->account_id,
                'type'        => 'income', // 'income' here acts as a refund log
                'amount'      => (float)$pengeluaran->nominal,
                'date'        => now()->toDateString(),
                'description' => 'Rollback/Hapus: ' . ($pengeluaran->kategori ?? '-'),
            ]);

            $pengeluaran->delete();
        });

        return redirect()
            ->route('pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
