<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    protected $fillable = ['pendaftar_id', 'jenis', 'nama_file', 'path', 'ukuran', 'status'];

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public static function labelJenis(string $jenis): string
    {
        return match ($jenis) {
            'cv' => 'Curriculum Vitae (CV)',
            'pengantar' => 'Surat Pengantar Kampus/Sekolah',
            'ktp' => 'Scan KTP / Kartu Pelajar',
            'transkrip' => 'Transkrip Nilai / Rapor',
        };
    }
}
