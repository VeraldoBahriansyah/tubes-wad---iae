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
    public function transactions()
        {
            return $this->hasMany(Transaction::class)->orderBy('date', 'desc')->orderBy('id', 'desc');
        }

    // 2. Helper for "Pemasukan Terakhir"
    public function latestIncome(): HasOne
        {
            // Cari ID tertinggi (paling baru) KHUSUS untuk yang type='income'
            return $this->hasOne(Transaction::class)->ofMany(['id' => 'max'], function ($query) {
                $query->where('type', 'income');
            });
        }

    // 3. Helper for "Pengeluaran Terakhir"
public function latestExpense(): HasOne
    {
        // Cari ID tertinggi (paling baru) KHUSUS untuk yang type='expense'
        return $this->hasOne(Transaction::class)->ofMany(['id' => 'max'], function ($query) {
            $query->where('type', 'expense');
        });
    }
}