<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingGoal extends Model
{
    protected $fillable = [
        'user_id','title','type','target_amount',
        'start_date','end_date','image_path','note',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function deposits(): HasMany
    {
        return $this->hasMany(SavingGoalDeposit::class);
    }

    public function getSavedAmountAttribute(): int
    {
        return (int) $this->deposits()->sum('amount');
    }

    public function getProgressPercentAttribute(): int
    {
        $target = max(1, (int) $this->target_amount);
        $pct = (int) floor(($this->saved_amount / $target) * 100);
        return max(0, min(100, $pct));
    }
}
