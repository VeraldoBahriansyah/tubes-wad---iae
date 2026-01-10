<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class BudgetController extends Controller
{
    private function uid(): int
    {
        return (int) (auth()->id() ?? 1);
    }

    private function rupiah($n): string
    {
        return 'Rp ' . number_format((float)$n, 0, ',', '.');
    }

    private function periodFromYm(string $ym): Carbon
    {
        return Carbon::createFromFormat('Y-m', $ym)->startOfMonth();
    }

    public function index(Request $request)
    {
        $uid = $this->uid();

        $ym = $request->query('period', now()->format('Y-m'));
        $period = $this->periodFromYm($ym);
        $start = $period->copy()->startOfMonth();
        $end   = $period->copy()->endOfMonth();

        $budgets = Budget::where('user_id', $uid)
            ->whereDate('period', $period->toDateString())
            ->orderByDesc('id')
            ->get();

        
        $spentMap = Pengeluaran::where('user_id', $uid)
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('kategori as category, SUM(nominal) as spent')
            ->groupBy('kategori')
            ->pluck('spent', 'category');

        $cards = $budgets->map(function ($b) use ($spentMap) {
            $spent = (int) ($spentMap[$b->category] ?? 0);
            $amount = max(1, (int) $b->amount);
            $pct = (int) floor(($spent / $amount) * 100);
            $remaining = (int) $b->amount - $spent;

            if ($pct <= 80) {
                $statusText = 'Aman';
                $chipClass = 'bg-emerald-100 text-emerald-700';
                $barClass  = 'bg-emerald-600';
            } elseif ($pct <= 100) {
                $statusText = 'Hampir habis';
                $chipClass = 'bg-amber-100 text-amber-700';
                $barClass  = 'bg-amber-400';
            } else {
                $statusText = 'Terlampaui';
                $chipClass = 'bg-rose-100 text-rose-700';
                $barClass  = 'bg-red-600';
            }

            return (object) [
                'id' => $b->id,
                'category' => $b->category,
                'amount' => (int) $b->amount,
                'spent' => $spent,
                'percent' => max(0, $pct),
                'remaining' => $remaining,
                'statusText' => $statusText,
                'chipClass' => $chipClass,
                'barClass' => $barClass,
            ];
        });

        $totalBudget = (int) $budgets->sum('amount');
        $totalSpent  = (int) $cards->sum('spent');
        $totalPct    = $totalBudget > 0 ? (int) floor(($totalSpent / $totalBudget) * 100) : 0;

        $periodOptions = Budget::where('user_id', $uid)
            ->select('period')
            ->distinct()
            ->orderByDesc('period')
            ->get()
            ->map(fn($x) => $x->period->format('Y-m'))
            ->values()
            ->all();

        if (!in_array($ym, $periodOptions, true)) array_unshift($periodOptions, $ym);

        return view('budgets.index', [
            'ym' => $ym,
            'periodLabel' => $period->translatedFormat('F Y'),
            'periodOptions' => $periodOptions,
            'totalBudget' => $totalBudget,
            'totalSpent' => $totalSpent,
            'totalPct' => max(0, $totalPct),
            'cards' => $cards,
            'rupiah' => fn($n) => $this->rupiah($n),
        ]);
    }

    public function create(Request $request)
    {
        $uid = $this->uid();

        $categories = Pengeluaran::where('user_id', $uid)
            ->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori')->toArray();

        if (count($categories) === 0) {
            $categories = ['Makanan & Minuman', 'Transportasi', 'Hiburan', 'Belanja'];
        }

        $ym = $request->query('period', now()->format('Y-m'));

        return view('budgets.create', compact('categories', 'ym'));
    }

    public function store(Request $request)
    {
        $uid = $this->uid();

        $data = $request->validate([
            'category' => ['required','string','max:120'],
            'amount'   => ['required','numeric','min:1'],
            'period'   => ['required','date_format:Y-m'],
        ]);

        $period = $this->periodFromYm($data['period'])->toDateString();

        $request->validate([
            'category' => [
                Rule::unique('budgets', 'category')->where(fn($q) => $q
                    ->where('user_id', $uid)
                    ->whereDate('period', $period)
                ),
            ]
        ], [
            'category.unique' => 'Periode harus unik untuk setiap kategori.',
        ]);

        Budget::create([
            'user_id' => $uid,
            'category' => $data['category'],
            'amount' => (int) $data['amount'],
            'period' => $period,
        ]);

        return redirect()->route('budgets.index', ['period' => $data['period']])
            ->with('success', 'Anggaran berhasil ditambahkan.');
    }
  
    public function edit(Budget $budget)
    {
        $uid = $this->uid();

       
        if ($budget->user_id !== $uid) {
            abort(403);
        }

        
        $categories = Pengeluaran::where('user_id', $uid)
            ->select('kategori')->distinct()->orderBy('kategori')->pluck('kategori')->toArray();

        if (count($categories) === 0) {
            $categories = ['Makanan & Minuman', 'Transportasi', 'Hiburan', 'Belanja'];
        }

        
        $ym = $budget->period->format('Y-m');

        return view('budgets.edit', compact('budget', 'categories', 'ym'));
    }

    public function update(Request $request, Budget $budget)
    {
        $uid = $this->uid();

        if ($budget->user_id !== $uid) {
            abort(403);
        }

        $data = $request->validate([
            'category' => ['required', 'string', 'max:120'],
            'amount'   => ['required', 'numeric', 'min:1'],
            'period'   => ['required', 'date_format:Y-m'],
        ]);

        $periodDate = $this->periodFromYm($data['period'])->toDateString();

        
        $request->validate([
            'category' => [
                Rule::unique('budgets', 'category')->where(fn($q) => $q
                    ->where('user_id', $uid)
                    ->whereDate('period', $periodDate)
                )->ignore($budget->id), 
            ]
        ], [
            'category.unique' => 'Anggaran untuk kategori dan periode ini sudah ada.',
        ]);

        $budget->update([
            'category' => $data['category'],
            'amount'   => (int) $data['amount'],
            'period'   => $periodDate,
        ]);

        return redirect()->route('budgets.index', ['period' => $data['period']])
            ->with('success', 'Anggaran berhasil diperbarui.');
    }

    public function destroy(Budget $budget)
    {
        $uid = $this->uid();
        abort_if($budget->user_id !== $uid, 403);

        $budget->delete();

        return back()->with('success', 'Anggaran berhasil dihapus.');
    }
}
