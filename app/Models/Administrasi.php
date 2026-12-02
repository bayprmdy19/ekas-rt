<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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

    /**
     * Pastikan kolom pendukung Surat Pengantar RT.009 RW.03 tersedia di database
     * (idempotent, aman jika migrasi belum dijalankan secara manual).
     */
    public static function ensureSuratColumnsExist(): void
    {
        try {
            if (
                Schema::hasColumn('administrasis', 'maksud_surat') &&
                Schema::hasColumn('administrasis', 'agama') &&
                Schema::hasColumn('pengaduans', 'administrasi_id') &&
                Schema::hasColumn('wargas', 'agama')
            ) {
                return;
            }

            Schema::table('wargas', function (Blueprint $table) {
                if (!Schema::hasColumn('wargas', 'agama')) $table->string('agama', 50)->nullable()->after('tanggal_lahir');
                if (!Schema::hasColumn('wargas', 'pekerjaan')) $table->string('pekerjaan', 100)->nullable()->after('agama');
                if (!Schema::hasColumn('wargas', 'jenis_kelamin')) $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
                if (!Schema::hasColumn('wargas', 'kewarganegaraan')) $table->string('kewarganegaraan', 50)->nullable()->default('Indonesia')->after('jenis_kelamin');
                if (!Schema::hasColumn('wargas', 'status_perkawinan')) $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
            });

            Schema::table('administrasis', function (Blueprint $table) {
                if (!Schema::hasColumn('administrasis', 'tempat_tanggal_lahir')) $table->string('tempat_tanggal_lahir', 150)->nullable()->after('nama_pengaju');
                if (!Schema::hasColumn('administrasis', 'agama')) $table->string('agama', 50)->nullable()->after('tempat_tanggal_lahir');
                if (!Schema::hasColumn('administrasis', 'pekerjaan')) $table->string('pekerjaan', 100)->nullable()->after('agama');
                if (!Schema::hasColumn('administrasis', 'jenis_kelamin')) $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
                if (!Schema::hasColumn('administrasis', 'no_kk')) $table->string('no_kk', 30)->nullable()->after('jenis_kelamin');
                if (!Schema::hasColumn('administrasis', 'nik')) $table->string('nik', 30)->nullable()->after('no_kk');
                if (!Schema::hasColumn('administrasis', 'kewarganegaraan')) $table->string('kewarganegaraan', 50)->nullable()->after('nik');
                if (!Schema::hasColumn('administrasis', 'status_perkawinan')) $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
                if (!Schema::hasColumn('administrasis', 'maksud_surat')) $table->json('maksud_surat')->nullable()->after('keperluan');
            });

            Schema::table('pengaduans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaduans', 'administrasi_id')) $table->foreignId('administrasi_id')->nullable()->after('warga_id')->constrained('administrasis')->nullOnDelete();
                if (!Schema::hasColumn('pengaduans', 'tempat_tanggal_lahir')) $table->string('tempat_tanggal_lahir', 150)->nullable()->after('nama_pelapor');
                if (!Schema::hasColumn('pengaduans', 'agama')) $table->string('agama', 50)->nullable()->after('tempat_tanggal_lahir');
                if (!Schema::hasColumn('pengaduans', 'pekerjaan')) $table->string('pekerjaan', 100)->nullable()->after('agama');
                if (!Schema::hasColumn('pengaduans', 'jenis_kelamin')) $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
                if (!Schema::hasColumn('pengaduans', 'no_kk')) $table->string('no_kk', 30)->nullable()->after('jenis_kelamin');
                if (!Schema::hasColumn('pengaduans', 'nik')) $table->string('nik', 30)->nullable()->after('no_kk');
                if (!Schema::hasColumn('pengaduans', 'kewarganegaraan')) $table->string('kewarganegaraan', 50)->nullable()->after('nik');
                if (!Schema::hasColumn('pengaduans', 'status_perkawinan')) $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
                if (!Schema::hasColumn('pengaduans', 'maksud_surat')) $table->json('maksud_surat')->nullable()->after('keterangan_detail');
            });
        } catch (\Throwable $e) {
            // Abaikan jika tidak diizinkan mengubah skema dari runtime
        }
    }
}
