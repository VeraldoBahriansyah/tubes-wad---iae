<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'type',
        'amount',
        'date',
        'description',
    ];

    // Optional: Connect back to Account
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}