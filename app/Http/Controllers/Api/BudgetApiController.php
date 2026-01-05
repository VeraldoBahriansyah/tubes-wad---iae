<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;

class BudgetApiController extends Controller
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
     * GET /api/budget
     * List semua budget user (boleh pakai filter period).
     */
    public function index(Request $request)
    {
        $uid = $this->uid();

        $q = Budget::where('user_id', $uid)
            ->orderByDesc('period');

        // filter optional: period=YYYY-MM
        if ($request->filled('period')) {
            [$y, $m] = explode('-', $request->period);
            $q->whereYear('period', (int) $y)
              ->whereMonth('period', (int) $m);
        }

        $budgets = $q->get();

        // hitung realisasi tiap budget
        $data = $budgets->map(function (Budget $budget) use ($uid) {
            [$y, $m] = [$budget->period->year, $budget->period->month];

            $spent = (float) Pengeluaran::where('user_id', $uid)
                ->where('kategori', $budget->category)
                ->whereYear('tanggal', $y)
                ->whereMonth('tanggal', $m)
                ->sum('nominal');

            $limit     = (float) $budget->amount;
            $remaining = max(0, $limit - $spent);
            $percent   = $limit > 0 ? round(($spent / $limit) * 100, 2) : 0;

            $status = 'on_track';
            if ($percent >= 100) {
                $status = 'over_budget';
            } elseif ($percent >= 80) {
                $status = 'warning';
            }

            return [
                'id'           => $budget->id,
                'category'     => $budget->category,
                'amount'       => $limit,
                'period'       => $budget->period->format('Y-m-d'),
                'spent'        => $spent,
                'remaining'    => $remaining,
                'percent_used' => $percent,
                'status'       => $status,
            ];
        });

        return response()->json($data);
    }

    /**
     * POST /api/budget
     * Tambah anggaran.
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'amount'   => ['required', 'numeric', 'min:1'],
            'period'   => ['required', 'date'], // misal kirim "2026-01-01"
        ]);

        $data['user_id'] = $uid;

        $budget = Budget::create($data);

        return response()->json([
            'message' => 'Budget created',
            'data'    => $budget,
        ], 201);
    }

    /**
     * GET /api/budget/{budget}
     * Detail 1 budget + realisasi.
     */
    public function show(Budget $budget)
    {
        $uid = $this->uid();
        abort_if($budget->user_id !== $uid, 403);

        [$y, $m] = [$budget->period->year, $budget->period->month];

        $spent = (float) Pengeluaran::where('user_id', $uid)
            ->where('kategori', $budget->category)
            ->whereYear('tanggal', $y)
            ->whereMonth('tanggal', $m)
            ->sum('nominal');

        $limit     = (float) $budget->amount;
        $remaining = max(0, $limit - $spent);
        $percent   = $limit > 0 ? round(($spent / $limit) * 100, 2) : 0;

        $status = 'on_track';
        if ($percent >= 100) {
            $status = 'over_budget';
        } elseif ($percent >= 80) {
            $status = 'warning';
        }

        return response()->json([
            'id'           => $budget->id,
            'category'     => $budget->category,
            'amount'       => $limit,
            'period'       => $budget->period->format('Y-m-d'),
            'spent'        => $spent,
            'remaining'    => $remaining,
            'percent_used' => $percent,
            'status'       => $status,
        ]);
    }

    /**
     * PUT /api/budget/{budget}
     * Update anggaran.
     */
    public function update(Request $request, Budget $budget)
    {
        $uid = $this->uid();
        abort_if($budget->user_id !== $uid, 403);

        $data = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'amount'   => ['required', 'numeric', 'min:1'],
            'period'   => ['required', 'date'],
        ]);

        $budget->update($data);

        return response()->json([
            'message' => 'Budget updated',
            'data'    => $budget,
        ]);
    }

    /**
     * DELETE /api/budget/{budget}
     */
    public function destroy(Budget $budget)
    {
        $uid = $this->uid();
        abort_if($budget->user_id !== $uid, 403);

        $budget->delete();

        return response()->json([
            'message' => 'Budget deleted',
        ]);
    }

    /**
     * GET /api/budget/{budget}/realization
     */
    public function realization(Budget $budget)
    {
        return $this->show($budget);
    }

    /**
     * GET /api/budget/status
     */
    public function status(Request $request)
    {
        return $this->index($request);
    }
}
