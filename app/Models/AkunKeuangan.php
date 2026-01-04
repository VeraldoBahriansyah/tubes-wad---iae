<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AkunKeuangan extends Model
{
    protected $fillable = ['user_id','nama','tipe','saldo'];

    public function pemasukans(): HasMany
    {
        return $this->hasMany(Pemasukan::class);
    }
}
