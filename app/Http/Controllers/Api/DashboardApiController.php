<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Budget;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\SavingGoal;
use App\Models\SavingGoalDeposit;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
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
     * GET /api/dashboard/summary
     * Ringkasan: total pemasukan, pengeluaran, saldo.
     */
    public function summary(Request $request)
    {
        $uid = $this->uid();

        // filter dasar
        $incomeQ  = Pemasukan::where('user_id', $uid);
        $expenseQ = Pengeluaran::where('user_id', $uid);

        if ($request->filled('period')) {
            [$y, $m] = explode('-', $request->period);
            $incomeQ->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
            $expenseQ->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
        }
        if ($request->filled('date_from')) {
            $incomeQ->whereDate('tanggal', '>=', $request->date_from);
            $expenseQ->whereDate('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $incomeQ->whereDate('tanggal', '<=', $request->date_to);
            $expenseQ->whereDate('tanggal', '<=', $request->date_to);
        }

        $totalIncome  = (float) $incomeQ->sum('nominal');
        $totalExpense = (float) $expenseQ->sum('nominal');

        // total saldo semua akun (real-time)
        $totalBalance = (float) Account::where('user_id', $uid)->sum('balance');

        return response()->json([
            'period'        => $request->get('period'),
            'total_income'  => $totalIncome,
            'total_expense' => $totalExpense,
            'net_cash_flow' => $totalIncome - $totalExpense, // income - expense
            'total_balance' => $totalBalance,                // jumlah saldo semua akun
        ]);
    }

    /**
     * GET /api/dashboard/charts/income-expense
     * Data grafik pemasukan vs pengeluaran per hari.
     */
    public function incomeExpenseChart(Request $request)
    {
        $uid = $this->uid();

        $incomeQ  = Pemasukan::where('user_id', $uid);
        $expenseQ = Pengeluaran::where('user_id', $uid);

        if ($request->filled('period')) {
            [$y, $m] = explode('-', $request->period);
            $incomeQ->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
            $expenseQ->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
        }
        if ($request->filled('date_from')) {
            $incomeQ->whereDate('tanggal', '>=', $request->date_from);
            $expenseQ->whereDate('tanggal', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $incomeQ->whereDate('tanggal', '<=', $request->date_to);
            $expenseQ->whereDate('tanggal', '<=', $request->date_to);
        }

        // group by tanggal
        $incomeRows = $incomeQ
            ->selectRaw('tanggal, SUM(nominal) as total_income')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy(fn ($row) => $row->tanggal->format('Y-m-d'));

        $expenseRows = $expenseQ
            ->selectRaw('tanggal, SUM(nominal) as total_expense')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy(fn ($row) => $row->tanggal->format('Y-m-d'));

        // gabungkan dua sisi ke satu array (by tanggal)
        $allDates = collect($incomeRows->keys())
            ->merge($expenseRows->keys())
            ->unique()
            ->sort()
            ->values();

        $data = $allDates->map(function (string $date) use ($incomeRows, $expenseRows) {
            $incomeRow  = $incomeRows->get($date);
            $expenseRow = $expenseRows->get($date);

            return [
                'date'    => $date,
                'income'  => $incomeRow  ? (float) $incomeRow->total_income  : 0.0,
                'expense' => $expenseRow ? (float) $expenseRow->total_expense : 0.0,
            ];
        });

        return response()->json([
            'period' => $request->get('period'),
            'data'   => $data,
        ]);
    }

    /**
     * GET /api/dashboard/charts/expense-category
     * Data grafik pengeluaran per kategori.
     */
    public function expenseCategoryChart(Request $request)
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

    /**
     * GET /api/dashboard/budget-status
     * Status semua anggaran (aman/hampir habis/terlampaui).
     *
     * Di sini kita sinkron dengan struktur Budget:
     * - Budget: user_id, category, amount, period (date awal bulan).
     * - Pengeluaran: user_id, kategori, tanggal, nominal.
     * Realisasi dihitung berdasarkan kategori + bulan period budget.
     */
    public function budgetStatus(Request $request)
    {
        $uid = $this->uid();

        // Ambil semua budget milik user (boleh difilter period dashboard kalau mau)
        $budgets = Budget::where('user_id', $uid)->get();

        $data = $budgets->map(function (Budget $budget) use ($uid) {
            // Ambil bulan & tahun dari kolom period (date)
            $period   = $budget->period;
            $year     = (int) $period->year;
            $month    = (int) $period->month;

            // Hitung pengeluaran kategori yang sama pada bulan tersebut
            $spent = (float) Pengeluaran::where('user_id', $uid)
                ->where('kategori', $budget->category)
                ->whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->sum('nominal');

            $limit     = (float) $budget->amount;
            $remaining = max(0, $limit - $spent);
            $percent   = $limit > 0 ? round(($spent / $limit) * 100, 2) : 0.0;

            $status = 'on_track';
            if ($percent >= 100) {
                $status = 'over_budget';
            } elseif ($percent >= 80) {
                $status = 'warning';
            }

            // Untuk kebutuhan dashboard:
            // name  → pakai kategori anggaran
            // period_start / period_end → awal & akhir bulan dari kolom period
            $periodStart = $period->copy()->startOfMonth()->toDateString();
            $periodEnd   = $period->copy()->endOfMonth()->toDateString();

            return [
                'id'           => $budget->id,
                'name'         => $budget->category,
                'limit_amount' => $limit,
                'spent_amount' => $spent,
                'remaining'    => $remaining,
                'percent_used' => $percent,
                'status'       => $status,
                'period_start' => $periodStart,
                'period_end'   => $periodEnd,
            ];
        });

        return response()->json([
            'period' => $request->get('period'), // hanya sebagai info filter global
            'data'   => $data,
        ]);
    }

    /**
     * GET /api/dashboard/goals-progress
     * Progress semua saving goal (target tabungan).
     *
     * Disesuaikan dengan struktur:
     * - SavingGoal: user_id, title, target_amount, start_date, end_date, ...
     * - SavingGoalDeposit: user_id, saving_goal_id, amount, date, ...
     */
    public function goalsProgress(Request $request)
    {
        $uid = $this->uid();

        $goals = SavingGoal::where('user_id', $uid)->get();

        $data = $goals->map(function (SavingGoal $goal) use ($uid) {
            // Total yang sudah disetor ke goal ini
            $saved = (float) SavingGoalDeposit::where('user_id', $uid)
                ->where('saving_goal_id', $goal->id)
                ->sum('amount');

            $target = (float) $goal->target_amount;

            $remaining = max(0, $target - $saved);
            $percent   = $target > 0 ? round(($saved / $target) * 100, 2) : 0.0;

            $status = 'in_progress';
            if ($saved >= $target && $target > 0) {
                $status = 'achieved';
            }

            return [
                'id'               => $goal->id,
                'name'             => $goal->title ?? ('Goal ' . $goal->id),
                'target_amount'    => $target,
                'saved_amount'     => $saved,
                'remaining'        => $remaining,
                'progress_percent' => $percent,
                'status'           => $status,
                'deadline'         => optional($goal->end_date)->toDateString(),
            ];
        });

        return response()->json([
            'data' => $data,
        ]);
    }
}
