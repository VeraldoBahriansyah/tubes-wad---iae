<?php

namespace App\Models;

use App\Models\Pemasukan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Catatan:
 * Saat ini, seluruh fitur utama project sudah memakai model Account
 * (bukan AkunKeuangan). Model ini tampak seperti sisa versi lama.
 * Pastikan dulu tidak ada kode lain yang masih memakainya sebelum dihapus.
 */
class AkunKeuangan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama',
        'tipe',
        'saldo',
    ];

    /**
     * Relasi ke user pemilik akun keuangan ini.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke pemasukan.
     *
     * PERINGATAN:
     * Relasi ini mengasumsikan kolom foreign key di tabel pemasukans
     * bernama 'akun_keuangan_id'. Tapi di model Pemasukan sekarang
     * foreign key-nya adalah 'account_id' (ke model Account),
     * jadi relasi ini kemungkinan besar tidak terpakai / tidak valid.
     */
    public function pemasukans(): HasMany
    {
        return $this->hasMany(Pemasukan::class);
    }
}
