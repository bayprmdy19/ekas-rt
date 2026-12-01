<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Administrasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'warga_id',
        'nomor_surat',
        'nomor_rumah',
        'nama_pengaju',
        'tempat_tanggal_lahir',
        'agama',
        'pekerjaan',
        'jenis_kelamin',
        'no_kk',
        'nik',
        'kewarganegaraan',
        'status_perkawinan',
        'nomor_whatsapp',
        'jenis_surat',
        'tujuan_surat',
        'keterangan_detail',
        'maksud_surat',
        'keperluan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'maksud_surat' => 'array',
    ];

    /**
     * Relasi ke model User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Warga (ON DELETE SET NULL)
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    /**
     * Label status standar (Disetujui, Menunggu, Ditolak)
     */
    public function getStatusLabelAttribute(): string
    {
        return match (strtolower($this->status)) {
            'disetujui', 'selesai' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'menunggu', 'pending' => 'Menunggu',
            default => ucfirst($this->status),
        };
    }

    /**
     * Generate otomatis nomor surat jika belum diatur (Format resmi RT.009/03)
     */
    public function getNomorSuratDisplayAttribute(): string
    {
        if (!empty($this->nomor_surat)) {
            return $this->nomor_surat;
        }

        $romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $bulanNum = (int) ($this->created_at ? $this->created_at->format('n') : date('n'));
        $bulanRomawi = $romawi[$bulanNum] ?? 'I';
        $tahun = $this->created_at ? $this->created_at->format('Y') : date('Y');

        return sprintf("%03d/RT.009/03/%s/%s", $this->id, $bulanRomawi, $tahun);
    }
}
