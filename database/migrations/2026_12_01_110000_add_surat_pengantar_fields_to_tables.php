<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('wargas', function (Blueprint $table) {
            if (!Schema::hasColumn('wargas', 'agama')) {
                $table->string('agama', 50)->nullable()->after('tanggal_lahir');
            }
            if (!Schema::hasColumn('wargas', 'pekerjaan')) {
                $table->string('pekerjaan', 100)->nullable()->after('agama');
            }
            if (!Schema::hasColumn('wargas', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
            }
            if (!Schema::hasColumn('wargas', 'kewarganegaraan')) {
                $table->string('kewarganegaraan', 50)->nullable()->default('Indonesia')->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('wargas', 'status_perkawinan')) {
                $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
            }
        });

        Schema::table('administrasis', function (Blueprint $table) {
            if (!Schema::hasColumn('administrasis', 'tempat_tanggal_lahir')) {
                $table->string('tempat_tanggal_lahir', 150)->nullable()->after('nama_pengaju');
            }
            if (!Schema::hasColumn('administrasis', 'agama')) {
                $table->string('agama', 50)->nullable()->after('tempat_tanggal_lahir');
            }
            if (!Schema::hasColumn('administrasis', 'pekerjaan')) {
                $table->string('pekerjaan', 100)->nullable()->after('agama');
            }
            if (!Schema::hasColumn('administrasis', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
            }
            if (!Schema::hasColumn('administrasis', 'no_kk')) {
                $table->string('no_kk', 30)->nullable()->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('administrasis', 'nik')) {
                $table->string('nik', 30)->nullable()->after('no_kk');
            }
            if (!Schema::hasColumn('administrasis', 'kewarganegaraan')) {
                $table->string('kewarganegaraan', 50)->nullable()->after('nik');
            }
            if (!Schema::hasColumn('administrasis', 'status_perkawinan')) {
                $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
            }
            if (!Schema::hasColumn('administrasis', 'maksud_surat')) {
                $table->json('maksud_surat')->nullable()->after('keperluan');
            }
        });

        Schema::table('pengaduans', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaduans', 'administrasi_id')) {
                $table->foreignId('administrasi_id')->nullable()->after('warga_id')->constrained('administrasis')->nullOnDelete();
            }
            if (!Schema::hasColumn('pengaduans', 'tempat_tanggal_lahir')) {
                $table->string('tempat_tanggal_lahir', 150)->nullable()->after('nama_pelapor');
            }
            if (!Schema::hasColumn('pengaduans', 'agama')) {
                $table->string('agama', 50)->nullable()->after('tempat_tanggal_lahir');
            }
            if (!Schema::hasColumn('pengaduans', 'pekerjaan')) {
                $table->string('pekerjaan', 100)->nullable()->after('agama');
            }
            if (!Schema::hasColumn('pengaduans', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 30)->nullable()->after('pekerjaan');
            }
            if (!Schema::hasColumn('pengaduans', 'no_kk')) {
                $table->string('no_kk', 30)->nullable()->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('pengaduans', 'nik')) {
                $table->string('nik', 30)->nullable()->after('no_kk');
            }
            if (!Schema::hasColumn('pengaduans', 'kewarganegaraan')) {
                $table->string('kewarganegaraan', 50)->nullable()->after('nik');
            }
            if (!Schema::hasColumn('pengaduans', 'status_perkawinan')) {
                $table->string('status_perkawinan', 50)->nullable()->after('kewarganegaraan');
            }
            if (!Schema::hasColumn('pengaduans', 'maksud_surat')) {
                $table->json('maksud_surat')->nullable()->after('keterangan_detail');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengaduans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaduans', 'administrasi_id')) {
                $table->dropForeign(['administrasi_id']);
            }
            $cols = array_filter([
                'administrasi_id',
                'tempat_tanggal_lahir',
                'agama',
                'pekerjaan',
                'jenis_kelamin',
                'no_kk',
                'nik',
                'kewarganegaraan',
                'status_perkawinan',
                'maksud_surat',
            ], fn ($col) => Schema::hasColumn('pengaduans', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('administrasis', function (Blueprint $table) {
            $cols = array_filter([
                'tempat_tanggal_lahir',
                'agama',
                'pekerjaan',
                'jenis_kelamin',
                'no_kk',
                'nik',
                'kewarganegaraan',
                'status_perkawinan',
                'maksud_surat',
            ], fn ($col) => Schema::hasColumn('administrasis', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('wargas', function (Blueprint $table) {
            $cols = array_filter([
                'agama',
                'pekerjaan',
                'jenis_kelamin',
                'kewarganegaraan',
                'status_perkawinan',
            ], fn ($col) => Schema::hasColumn('wargas', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
