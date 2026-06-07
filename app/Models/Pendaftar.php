<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftar extends Model
{
    protected $fillable = [
        'kode_pendaftaran', 'user_id', 'nama_lengkap', 'nim_nis', 'email',
        'no_whatsapp', 'institusi', 'alamat', 'tanggal_mulai', 'tanggal_selesai',
        'bidang_minat', 'status', 'catatan_admin', 'diverifikasi_at',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'diverifikasi_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public static function generateKode(): string
    {
        $tahun = now()->year;
        $last = self::whereYear('created_at', $tahun)->count() + 1;
        return sprintf('INH-%d-%04d', $tahun, $last);
    }
}
