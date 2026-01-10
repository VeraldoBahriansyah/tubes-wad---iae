<?php

namespace App\Models;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Account extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'type',
        'balance',
        'description',
    ];
    public function transactions()
        {
            return $this->hasMany(Transaction::class)->orderBy('date', 'desc')->orderBy('id', 'desc');
        }

    public function latestIncome(): HasOne
        {
            // Cari ID tertinggi
            return $this->hasOne(Transaction::class)->ofMany(['id' => 'max'], function ($query) {
                $query->where('type', 'income');
            });
        }

public function latestExpense(): HasOne
    {
        // Cari ID tertinggi
        return $this->hasOne(Transaction::class)->ofMany(['id' => 'max'], function ($query) {
            $query->where('type', 'expense');
        });
    }
}
