<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SavingGoalApiController extends Controller
{
    private function uid()
    {
        return auth()->id();
    }

    public function index()
    {
        $goals = SavingGoal::where('user_id', $this->uid())
            ->withSum('deposits as saved_amount', 'amount')
            ->latest()
            ->get()
            ->map(function ($g) {
                $target = max(1, $g->target_amount);
                $saved = $g->saved_amount ?? 0;

                return [
                    'id' => $g->id,
                    'name' => $g->title,
                    'target_amount' => $g->target_amount,
                    'saved_amount' => $saved,
                    'progress' => floor(($saved / $target) * 100),
                    'image' => $g->image_path
                        ? asset('storage/' . $g->image_path)
                        : null,
                    'start_date' => $g->start_date,
                    'end_date' => $g->end_date,
                ];
            });

        return response()->json($goals);
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'name'          => 'required|string|max:120',
        'target_amount' => 'required|numeric|min:1',
        'start_date'    => 'nullable|date',
        'end_date'      => 'nullable|date|after_or_equal:start_date',
        'note'          => 'nullable|string|max:255',
        'image'         => 'nullable|image|max:3072',
    ]);

    $data = [
        'user_id'       => $this->uid(),
        'type'          => 'Tabungan Bebas',
        'title'         => $validated['name'], 
        'target_amount' => $validated['target_amount'],
        'start_date'    => $validated['start_date'] ?? null,
        'end_date'      => $validated['end_date'] ?? null,
        'note'          => $validated['note'] ?? null,
    ];

    if ($request->hasFile('image')) {
        $data['image_path'] =
            $request->file('image')->store('saving_goals', 'public');
    }

    $goal = SavingGoal::create($data);

    return response()->json([
        'message' => 'Saving goal created',
        'data' => $goal
    ], 201);
}


    public function show(SavingGoal $saving_goal)
    {
        abort_if($saving_goal->user_id !== $this->uid(), 403);

        $saving_goal->load('deposits');

        $saved = $saving_goal->deposits->sum('amount');
        $target = max(1, $saving_goal->target_amount);

        return response()->json([
            'id' => $saving_goal->id,
            'name' => $saving_goal->title,
            'target_amount' => $saving_goal->target_amount,
            'saved_amount' => $saved,
            'progress' => floor(($saved / $target) * 100),
            'note' => $saving_goal->note,
            'image' => $saving_goal->image_path
                ? asset('storage/' . $saving_goal->image_path)
                : null,
            'deposits' => $saving_goal->deposits
        ]);
    }

    public function update(Request $request, SavingGoal $saving_goal)
{
    abort_if($saving_goal->user_id !== $this->uid(), 403);

    $validated = $request->validate([
        'name'  => 'required|string|max:120',
        'note'  => 'nullable|string|max:255',
        'image' => 'nullable|image|max:3072',
    ]);

    $data = [
        'title' => $validated['name'], 
        'note'  => $validated['note'] ?? null,
    ];

    if ($request->hasFile('image')) {
        if ($saving_goal->image_path) {
            Storage::disk('public')->delete($saving_goal->image_path);
        }
        $data['image_path'] =
            $request->file('image')->store('saving_goals', 'public');
    }

    $saving_goal->update($data);

    return response()->json([
        'message' => 'Saving goal updated',
        'data'    => $saving_goal
    ]);
}


    public function destroy(SavingGoal $saving_goal)
    {
        abort_if($saving_goal->user_id !== $this->uid(), 403);

        if ($saving_goal->image_path) {
            Storage::disk('public')->delete($saving_goal->image_path);
        }

        $saving_goal->delete();

        return response()->json([
            'message' => 'Saving goal deleted'
        ]);
    }

    public function progress(SavingGoal $saving_goal)
{
    abort_if($saving_goal->user_id !== $this->uid(), 403);

    $saved = $saving_goal->deposits()->sum('amount');
    $target = max(1, $saving_goal->target_amount);

    return response()->json([
        'id' => $saving_goal->id,
        'name' => $saving_goal->title,
        'target_amount' => $saving_goal->target_amount,
        'saved_amount' => $saved,
        'progress_percent' => floor(($saved / $target) * 100),
    ]);
}

}
