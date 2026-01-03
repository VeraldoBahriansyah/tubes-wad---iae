<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingGoalDeposit extends Model
{
    protected $fillable = [
        'user_id','saving_goal_id','account_id',
        'amount','date','method','note'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function goal(): BelongsTo
    {
        return $this->belongsTo(SavingGoal::class, 'saving_goal_id');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
