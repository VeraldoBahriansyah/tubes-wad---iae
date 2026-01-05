<?php

namespace App\Models;

use App\Models\SavingGoalDeposit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingGoal extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'target_amount',
        'start_date',
        'end_date',
        'image_path',
        'note',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date'    => 'date',
        'end_date'      => 'date',
        'target_amount' => 'decimal:2',
    ];

    /**
     * User pemilik saving goal ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Semua setoran (deposits) ke saving goal ini.
     */
    public function deposits(): HasMany
    {
        return $this->hasMany(SavingGoalDeposit::class);
    }

    /**
     * Total nominal yang sudah disetor ke saving goal ini.
     */
    public function getSavedAmountAttribute(): int
    {
        return (int) $this->deposits()->sum('amount');
    }

    /**
     * Persentase progress (0 - 100) terhadap target_amount.
     */
    public function getProgressPercentAttribute(): int
    {
        $target = max(1, (int) $this->target_amount);
        $pct    = (int) floor(($this->saved_amount / $target) * 100);

        return max(0, min(100, $pct));
    }
}
