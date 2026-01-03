<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SavingGoalController extends Controller
{
    private function uid(): int
    {
        return (int) (auth()->id() ?? 1);
    }

    public function index()
    {
        $uid = $this->uid();

        $goals = SavingGoal::where('user_id', $uid)
            ->withSum('deposits as saved_sum', 'amount')
            ->orderByDesc('id')
            ->get()
            ->map(function ($g) {
                $saved  = (int) ($g->saved_sum ?? 0);
                $target = max(1, (int) $g->target_amount);

                $g->saved_amount     = $saved;
                $g->progress_percent = max(0, min(100, (int) floor(($saved / $target) * 100)));

                return $g;
            });

        return view('saving_goals.index', compact('goals'));
    }

    public function create()
    {
        return view('saving_goals.create');
    }

    /**
     * Menerima field dari Blade:
     * nama, target_nominal, tanggal_mulai, tanggal_selesai, catatan, foto
     * lalu di-map ke kolom model:
     * title, target_amount, start_date, end_date, note, image_path
     */
    public function store(Request $request)
    {
        $uid = $this->uid();

        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:120'],
            'target_nominal' => ['required', 'numeric', 'min:1'],
            'tanggal_mulai'  => ['nullable', 'date'],
            'tanggal_selesai'=> ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan'        => ['nullable', 'string', 'max:30'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $data = [
            'user_id'        => $uid,
            'type'           => 'Tabungan Bebas',
            'title'          => $validated['nama'],
            'target_amount'  => $validated['target_nominal'],
            'start_date'     => $validated['tanggal_mulai'] ?? null,
            'end_date'       => $validated['tanggal_selesai'] ?? null,
            'note'           => $validated['catatan'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            $data['image_path'] = $request->file('foto')->store('saving_goals', 'public');
        }

        $goal = SavingGoal::create($data);

        return redirect()
            ->route('saving_goals.show', $goal)
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function show(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $saving_goal->load(['deposits' => function ($q) {
            $q->orderByDesc('date')->orderByDesc('id');
        }]);

        $saved    = (int) $saving_goal->deposits->sum('amount');
        $target   = max(1, (int) $saving_goal->target_amount);
        $progress = max(0, min(100, (int) floor(($saved / $target) * 100)));

        return view('saving_goals.show', [
            'goal'     => $saving_goal,
            'saved'    => $saved,
            'progress' => $progress,
        ]);
    }

    public function edit(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        return view('saving_goals.edit', ['goal' => $saving_goal]);
    }

    public function update(Request $request, SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        // ✅ Ikutin naming dari Blade edit (kalau sama kayak create)
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'max:120'],
            'catatan' => ['nullable', 'string', 'max:30'],
            'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $data = [
            'title' => $validated['nama'],
            'note'  => $validated['catatan'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            if ($saving_goal->image_path) {
                Storage::disk('public')->delete($saving_goal->image_path);
            }
            $data['image_path'] = $request->file('foto')->store('saving_goals', 'public');
        }

        $saving_goal->update($data);

        return redirect()
            ->route('saving_goals.show', $saving_goal)
            ->with('success', 'Target berhasil diupdate.');
    }

    public function destroy(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        if ($saving_goal->image_path) {
            Storage::disk('public')->delete($saving_goal->image_path);
        }

        $saving_goal->delete();

        return redirect()
            ->route('saving_goals.index')
            ->with('success', 'Target berhasil dihapus.');
    }

    public function exportCsv(): StreamedResponse
{
    $goals = SavingGoal::with('deposits')->get();

    $filename = 'target_tabungan.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"$filename\"",
    ];

    return response()->stream(function () use ($goals) {
        $handle = fopen('php://output', 'w');

        // HEADER CSV
        fputcsv($handle, [
            'Judul',
            'Target',
            'Terkumpul',
            'Progress (%)',
            'Jumlah Setoran'
        ]);

        // DATA
        foreach ($goals as $goal) {
            fputcsv($handle, [
                $goal->title,
                $goal->target_amount,
                $goal->saved_amount,
                $goal->progress_percent,
                $goal->deposits->count(),
            ]);
        }

        fclose($handle);
    }, 200, $headers);
}

}

