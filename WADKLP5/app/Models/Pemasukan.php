<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pemasukan extends Model
{
    protected $fillable = [
        'user_id',
        'account_id',
        'kategori',
        'metode',
        'tanggal',
        'nominal',
        'catatan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id'); 
    }
}
