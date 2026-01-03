<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'balance',
        'description',
    ];

    // 1. This is the MISSING PART causing your error
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    // 2. Helper for "Pemasukan Terakhir"
    public function latestIncome(): HasOne
    {
        return $this->hasOne(Transaction::class)->ofMany('date', 'max')
                    ->where('type', 'income');
    }

    // 3. Helper for "Pengeluaran Terakhir"
    public function latestExpense(): HasOne
    {
        return $this->hasOne(Transaction::class)->ofMany('date', 'max')
                    ->where('type', 'expense');
    }
}