<?php

namespace App\Http\Controllers;

use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SavingGoalController extends Controller
{
    /**
     * Ambil ID user yang sedang login.
     * Route sudah dibungkus middleware 'auth',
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
     * List semua target tabungan milik user + progress ringkas.
     */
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

    /**
     * Form buat target tabungan baru.
     */
    public function create()
    {
        return view('saving_goals.create');
    }

    public function store(Request $request)
    {
        $uid = $this->uid();

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:120'],
            'target_amount' => ['required', 'numeric', 'min:1'],
            'start_date'  => ['nullable', 'date'],
            'end_date'=> ['nullable', 'date', 'after_or_equal:start_date'],
            'note'        => ['nullable', 'string', 'max:30'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $data = [
            'user_id'        => $uid,
            'type'           => 'Tabungan Bebas',
            'title'          => $validated['name'],
            'target_amount'  => $validated['target_amount'],
            'start_date'     => $validated['start_date'] ?? null,
            'end_date'       => $validated['end_date'] ?? null,
            'note'           => $validated['note'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('saving_goals', 'public');
        }

        $goal = SavingGoal::create($data);

        return redirect()
            ->route('saving_goals.show', $goal)
            ->with('success', 'Target tabungan berhasil dibuat.');
    }

    /**
     * Detail 1 saving goal + list deposit + progress.
     */
    public function show(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        $saving_goal->load([
            'deposits' => function ($q) {
                $q->orderByDesc('date')->orderByDesc('id');
            },
        ]);

        $saved    = (int) $saving_goal->deposits->sum('amount');
        $target   = max(1, (int) $saving_goal->target_amount);
        $progress = max(0, min(100, (int) floor(($saved / $target) * 100)));

        return view('saving_goals.show', [
            'goal'     => $saving_goal,
            'saved'    => $saved,
            'progress' => $progress,
        ]);
    }

    /**
     * Form edit target tabungan.
     */
    public function edit(SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        return view('saving_goals.edit', ['goal' => $saving_goal]);
    }

    /**
     * Update judul / catatan / foto saving goal.
     */
    public function update(Request $request, SavingGoal $saving_goal)
    {
        $uid = $this->uid();
        abort_if($saving_goal->user_id !== $uid, 403);

        // 1. Validasi Input (Gunakan nama field sesuai form blade)
        $validated = $request->validate([
            'nama'           => ['required', 'string', 'max:120'],
            'target_nominal' => ['required', 'numeric', 'min:1'],
            'tanggal_mulai'  => ['nullable', 'date'],
            'tanggal_selesai'=> ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'catatan'        => ['nullable', 'string', 'max:30'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        // 2. Mapping data ke Database
        $data = [
            'title'         => $validated['nama'],
            'target_amount' => $validated['target_nominal'],
            'start_date'    => $validated['tanggal_mulai'] ?? null,
            'end_date'      => $validated['tanggal_selesai'] ?? null,
            'note'          => $validated['catatan'] ?? null,
        ];

        // 3. Handle Ganti Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($saving_goal->image_path) {
                Storage::disk('public')->delete($saving_goal->image_path);
            }
            // Simpan foto baru
            $data['image_path'] = $request->file('foto')->store('saving_goals', 'public');
        }

        $saving_goal->update($data);

        return redirect()
            ->route('saving_goals.show', $saving_goal)
            ->with('success', 'Target berhasil diperbarui.');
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

    /**
     * Export daftar saving goal user ke CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $uid = $this->uid();

        $goals = SavingGoal::where('user_id', $uid)
            ->with('deposits')
            ->orderByDesc('id')
            ->get();

        $filename = 'target_tabungan_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($goals) {
            $handle = fopen('php://output', 'w');

            // HEADER CSV
            fputcsv($handle, [
                'Judul',
                'Target',
                'Terkumpul',
                'Progress (%)',
                'Jumlah Setoran',
            ]);

            // DATA
            foreach ($goals as $goal) {
                fputcsv($handle, [
                    $goal->title,
                    $goal->target_amount,
                    $goal->saved_amount,       // accessor dari model
                    $goal->progress_percent,   // accessor dari model
                    $goal->deposits->count(),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
