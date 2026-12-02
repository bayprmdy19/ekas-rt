<?php

namespace App\Http\Controllers;

use App\Models\Administrasi;
use App\Models\Pengaduan;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SuratController extends Controller
{
    /**
     * Tampilkan Halaman Manajemen Pengajuan Surat untuk Admin RT
     */
    public function index(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect()->route('warga.dashboard')->with('error', 'Akses khusus untuk Pengurus RT.');
        }

        Administrasi::ensureSuratColumnsExist();

        $surats = Administrasi::orderBy('created_at', 'desc')->get();

        // Ringkasan data metrik
        $totalSurat = $surats->count();
        $totalMenunggu = $surats->filter(fn($s) => in_array(strtolower($s->status), ['menunggu', 'pending']))->count();
        $totalDisetujui = $surats->filter(fn($s) => in_array(strtolower($s->status), ['disetujui', 'selesai']))->count();
        $totalDitolak = $surats->filter(fn($s) => strtolower($s->status) === 'ditolak')->count();

        // Data warga untuk dropdown pembuatan surat manual
        $wargaList = Warga::orderBy('nama_lengkap')->get();

        if ($request->wantsJson() || $request->ajax()) {
            $formattedSurats = $surats->map(function ($item) {
                $warga = $item->warga ?: ($item->warga_id ? null : Warga::where('nama_lengkap', $item->nama_pengaju)->first());
                $namaPengajuDisplay = $item->warga ? $item->warga->nama_lengkap : ($item->nama_pengaju ?: 'Warga Telah Dihapus');

                $ttlDefault = '';
                if ($warga) {
                    $tglStr = $warga->tanggal_lahir ? $warga->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '';
                    $ttlDefault = trim(($warga->tempat_lahir ?? '') . ($warga->tempat_lahir && $tglStr ? ', ' : '') . $tglStr);
                }

                $maksudList = is_array($item->maksud_surat) ? array_values(array_filter($item->maksud_surat)) : [];
                if (empty($maksudList)) {
                    $firstMaksud = trim(($item->jenis_surat ?: 'Surat Pengantar RT') . ($item->keperluan && $item->keperluan !== $item->jenis_surat ? ' — ' . $item->keperluan : ''));
                    if (!empty($item->tujuan_surat) && $item->tujuan_surat !== '-') {
                        $firstMaksud .= ' (Tujuan: ' . $item->tujuan_surat . ')';
                    }
                    $maksudList = [$firstMaksud];
                }

                return [
                    'id' => $item->id,
                    'nomor_surat' => $item->nomor_surat ?: $item->nomor_surat_display,
                    'nama_pengaju' => $namaPengajuDisplay,
                    'tempat_tanggal_lahir' => $item->tempat_tanggal_lahir ?: ($ttlDefault ?: '-'),
                    'agama' => $item->agama ?: ($warga?->agama ?: '-'),
                    'pekerjaan' => $item->pekerjaan ?: ($warga?->pekerjaan ?: '-'),
                    'jenis_kelamin' => $item->jenis_kelamin ?: ($warga?->jenis_kelamin ?: '-'),
                    'no_kk' => $item->no_kk ?: ($warga?->no_kk ?: ($warga?->berkasKk?->nomor_kk ?: '-')),
                    'nik' => $item->nik ?: ($warga?->nik ?: '-'),
                    'kewarganegaraan' => $item->kewarganegaraan ?: ($warga?->kewarganegaraan ?: 'Indonesia'),
                    'status_perkawinan' => $item->status_perkawinan ?: ($warga?->status_perkawinan ?: '-'),
                    'nomor_rumah' => $item->nomor_rumah,
                    'nomor_whatsapp' => $item->nomor_whatsapp ?: ($warga?->no_hp ?: '-'),
                    'jenis_surat' => $item->jenis_surat,
                    'tujuan_surat' => $item->tujuan_surat ?: '-',
                    'keterangan_detail' => $item->keterangan_detail ?: '-',
                    'maksud_surat' => $maksudList,
                    'keperluan' => $item->keperluan,
                    'tanggal' => $item->created_at ? $item->created_at->format('Y-m-d') : '-',
                    'tanggal_lengkap' => $item->created_at ? $item->created_at->locale('id')->translatedFormat('d F Y') : '-',
                    'tanggal_formatted' => $item->created_at ? $item->created_at->locale('id')->translatedFormat('d M Y') : '-',
                    'status' => $item->status,
                    'status_label' => $item->status_label,
                    'catatan' => $item->catatan ?: '-',
                    'cetak_url' => route('admin.surat.cetak', $item->id),
                    'nik_pemohon' => $item->nik ?: ($warga?->nik ?: '-'),
                    'no_hp_pemohon' => $item->nomor_whatsapp ?: ($warga?->no_hp ?: ''),
                    'blok_pemohon' => $warga?->blok ?: ($item->nomor_rumah ?: '-'),
                    'status_tinggal' => $warga?->status_tinggal ?: 'tetap',
                ];
            });

            return response()->json([
                'success' => true,
                'surats' => $formattedSurats,
                'totalSurat' => $totalSurat,
                'totalMenunggu' => $totalMenunggu,
                'totalDisetujui' => $totalDisetujui,
                'totalDitolak' => $totalDitolak,
            ]);
        }

        return view('admin.surat.index', compact(
            'surats',
            'totalSurat',
            'totalMenunggu',
            'totalDisetujui',
            'totalDitolak',
            'wargaList'
        ));
    }

    /**
     * Tambah Pengajuan Surat Baru oleh Admin
     */
    public function store(Request $request)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        Administrasi::ensureSuratColumnsExist();

        $validated = $request->validate([
            'nama_pengaju' => 'required|string|max:100',
            'nomor_rumah' => 'required|string|max:50',
            'nomor_whatsapp' => 'nullable|string|max:20',
            'tempat_tanggal_lahir' => 'nullable|string|max:150',
            'agama' => 'nullable|string|max:50',
            'pekerjaan' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:30',
            'no_kk' => 'nullable|string|max:30',
            'nik' => 'nullable|string|max:30',
            'kewarganegaraan' => 'nullable|string|max:50',
            'status_perkawinan' => 'nullable|string|max:50',
            'jenis_surat' => 'required|string|max:100',
            'tujuan_surat' => 'nullable|string|max:255',
            'keterangan_detail' => 'nullable|string',
            'keperluan' => 'required|string',
            'nomor_surat' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
            'status' => 'required|in:menunggu,pending,disetujui,ditolak',
        ]);

        $status = in_array($validated['status'], ['pending', 'menunggu']) ? 'menunggu' : $validated['status'];

        $warga = Warga::where('nama_lengkap', $validated['nama_pengaju'])
            ->orWhere('no_hp', $validated['nomor_whatsapp'] ?? '')
            ->first();

        $defaultTtl = '';
        if ($warga) {
            $tglStr = $warga->tanggal_lahir ? $warga->tanggal_lahir->translatedFormat('d F Y') : '';
            $defaultTtl = trim(($warga->tempat_lahir ?? '') . ($warga->tempat_lahir && $tglStr ? ', ' : '') . $tglStr);
        }

        $maksudList = [$validated['jenis_surat'] . ($validated['keperluan'] ? ' (' . $validated['keperluan'] . ')' : '')];

        $adminCols = array_flip(Schema::getColumnListing('administrasis'));
        $surat = Administrasi::create(array_intersect_key([
            'user_id' => $warga?->user_id,
            'warga_id' => $warga?->id,
            'nama_pengaju' => $validated['nama_pengaju'],
            'tempat_tanggal_lahir' => $validated['tempat_tanggal_lahir'] ?? ($defaultTtl ?: null),
            'agama' => $validated['agama'] ?? $warga?->agama,
            'pekerjaan' => $validated['pekerjaan'] ?? $warga?->pekerjaan,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? $warga?->jenis_kelamin,
            'no_kk' => $validated['no_kk'] ?? ($warga?->no_kk ?: $warga?->berkasKk?->nomor_kk),
            'nik' => $validated['nik'] ?? $warga?->nik,
            'kewarganegaraan' => $validated['kewarganegaraan'] ?? ($warga?->kewarganegaraan ?: 'Indonesia'),
            'status_perkawinan' => $validated['status_perkawinan'] ?? $warga?->status_perkawinan,
            'nomor_rumah' => $validated['nomor_rumah'],
            'nomor_whatsapp' => $validated['nomor_whatsapp'] ?? ($warga?->no_hp ?? null),
            'jenis_surat' => $validated['jenis_surat'],
            'tujuan_surat' => $validated['tujuan_surat'] ?? null,
            'keterangan_detail' => $validated['keterangan_detail'] ?? null,
            'maksud_surat' => $maksudList,
            'keperluan' => $validated['keperluan'],
            'nomor_surat' => $validated['nomor_surat'] ?: null,
            'catatan' => $validated['catatan'] ?: '-',
            'status' => $status,
        ], $adminCols));

        // Jika nomor surat belum diisi, generate otomatis
        if (empty($surat->nomor_surat)) {
            $surat->nomor_surat = $surat->nomor_surat_display;
            $surat->save();
        }

        // Sinkronkan ke tabel Pengaduan agar Portal Warga juga terhubung
        $pengaduanCols = array_flip(Schema::getColumnListing('pengaduans'));
        Pengaduan::create(array_intersect_key([
            'user_id' => $warga?->user_id,
            'warga_id' => $warga?->id,
            'administrasi_id' => $surat->id,
            'nomor_rumah' => $surat->nomor_rumah,
            'nama_pelapor' => $surat->nama_pengaju,
            'tempat_tanggal_lahir' => $surat->tempat_tanggal_lahir,
            'agama' => $surat->agama,
            'pekerjaan' => $surat->pekerjaan,
            'jenis_kelamin' => $surat->jenis_kelamin,
            'no_kk' => $surat->no_kk,
            'nik' => $surat->nik,
            'kewarganegaraan' => $surat->kewarganegaraan,
            'status_perkawinan' => $surat->status_perkawinan,
            'nomor_whatsapp' => $surat->nomor_whatsapp,
            'kategori' => 'Administrasi Surat',
            'judul_laporan' => $surat->jenis_surat,
            'isi_laporan' => $surat->keperluan,
            'tujuan_surat' => $surat->tujuan_surat,
            'keterangan_detail' => $surat->keterangan_detail,
            'maksud_surat' => $maksudList,
            'status' => $status === 'disetujui' ? 'selesai' : 'diterima',
            'selesai_at' => $status === 'disetujui' ? Carbon::now() : null,
        ], $pengaduanCols));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pengajuan surat berhasil ditambahkan.',
                'surat' => $surat
            ]);
        }

        return redirect()->route('admin.surat.index')->with('success', 'Pengajuan surat berhasil ditambahkan.');
    }

    /**
     * Perbarui Data Pengajuan Surat
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        Administrasi::ensureSuratColumnsExist();

        $validated = $request->validate([
            'nama_pengaju' => 'required|string|max:100',
            'nomor_rumah' => 'required|string|max:50',
            'jenis_surat' => 'required|string|max:100',
            'keperluan' => 'required|string',
            'nomor_surat' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
            'status' => 'required|in:menunggu,pending,disetujui,ditolak',
        ]);

        $surat = Administrasi::findOrFail($id);
        $status = in_array($validated['status'], ['pending', 'menunggu']) ? 'menunggu' : $validated['status'];

        $surat->update([
            'nama_pengaju' => $validated['nama_pengaju'],
            'nomor_rumah' => $validated['nomor_rumah'],
            'jenis_surat' => $validated['jenis_surat'],
            'keperluan' => $validated['keperluan'],
            'nomor_surat' => $validated['nomor_surat'] ?: $surat->nomor_surat_display,
            'catatan' => $validated['catatan'] ?: '-',
            'status' => $status,
        ]);

        // Sinkronkan ke tabel Pengaduan warga
        Pengaduan::where('judul_laporan', $surat->jenis_surat)
            ->where('nomor_rumah', $surat->nomor_rumah)
            ->update([
                'status' => $status === 'disetujui' ? 'selesai' : 'diterima',
                'selesai_at' => $status === 'disetujui' ? Carbon::now() : null,
            ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Data surat {$surat->nomor_surat} berhasil diperbarui.",
                'surat' => $surat
            ]);
        }

        return redirect()->route('admin.surat.index')->with('success', "Data surat berhasil diperbarui.");
    }

    /**
     * Ubah Status Pengajuan Surat (Menunggu, Disetujui, Ditolak)
     */
    public function updateStatus(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        Administrasi::ensureSuratColumnsExist();

        $validated = $request->validate([
            'status' => 'required|in:menunggu,pending,disetujui,ditolak',
            'catatan' => 'nullable|string',
            'nomor_surat' => 'nullable|string|max:100',
        ]);

        $surat = Administrasi::findOrFail($id);
        $status = in_array($validated['status'], ['pending', 'menunggu']) ? 'menunggu' : $validated['status'];

        if (!empty($validated['nomor_surat'])) {
            $surat->nomor_surat = $validated['nomor_surat'];
        } elseif (empty($surat->nomor_surat)) {
            $surat->nomor_surat = $surat->nomor_surat_display;
        }

        $surat->status = $status;
        if (isset($validated['catatan'])) {
            $surat->catatan = $validated['catatan'];
        }
        $surat->save();

        // Sinkronkan ke Pengaduan warga: jika disetujui, status di portal warga otomatis jadi 'selesai'
        $hasAdminIdCol = Schema::hasColumn('pengaduans', 'administrasi_id');
        $pengaduanQuery = $hasAdminIdCol ? Pengaduan::where('administrasi_id', $surat->id) : null;
        if (!$pengaduanQuery || !$pengaduanQuery->exists()) {
            $pengaduanQuery = Pengaduan::where('judul_laporan', $surat->jenis_surat)
                ->where('nomor_rumah', $surat->nomor_rumah);
        }
        $pengaduanQuery->update([
            'status' => $status === 'disetujui' ? 'selesai' : ($status === 'ditolak' ? 'diproses' : 'diterima'),
            'selesai_at' => $status === 'disetujui' ? Carbon::now() : null,
        ]);

        $msg = "Status surat \"{$surat->jenis_surat}\" ({$surat->nama_pengaju}) berhasil diperbarui menjadi {$surat->status_label}.";

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'surat' => [
                    'id' => $surat->id,
                    'nomor_surat' => $surat->nomor_surat,
                    'status' => $surat->status,
                    'status_label' => $surat->status_label,
                    'catatan' => $surat->catatan ?: '-',
                ]
            ]);
        }

        return redirect()->route('admin.surat.index')->with('success', $msg);
    }

    /**
     * Hapus Pengajuan Surat
     */
    public function destroy($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        Administrasi::ensureSuratColumnsExist();

        $surat = Administrasi::findOrFail($id);
        $jenis = $surat->jenis_surat;
        $surat->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Surat \"{$jenis}\" berhasil dihapus."
            ]);
        }

        return redirect()->route('admin.surat.index')->with('success', "Surat \"{$jenis}\" berhasil dihapus.");
    }

    /**
     * Kirim Surat Resmi ke Pemohon & Sinkronkan ke Portal Warga
     */
    public function kirim(Request $request, $id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        Administrasi::ensureSuratColumnsExist();

        $surat = Administrasi::findOrFail($id);

        $request->validate([
            'no_hp' => 'nullable|string|max:25',
            'pesan' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        // Otomatis ubah status ke 'disetujui' jika sebelumnya masih menunggu
        if ($surat->status !== 'disetujui') {
            $surat->status = 'disetujui';
            if (empty($surat->nomor_surat)) {
                $surat->nomor_surat = $surat->nomor_surat_display;
            }
        }

        $catatanKirim = 'Surat telah dikirimkan ke pemohon pada ' . Carbon::now()->translatedFormat('d F Y, H:i') . ' WIB';
        $surat->catatan = $request->filled('catatan') ? $request->catatan : $catatanKirim;
        $surat->save();

        // Sinkronkan ke model Pengaduan agar akun pemohon di Portal Warga langsung mendapat status 'selesai' dan tombol download surat
        $pengaduanCols = array_flip(Schema::getColumnListing('pengaduans'));
        $hasAdminIdCol = isset($pengaduanCols['administrasi_id']);
        $aduan = ($hasAdminIdCol ? Pengaduan::where('administrasi_id', $surat->id)->first() : null)
            ?: Pengaduan::where('judul_laporan', $surat->jenis_surat)
                ->where('nomor_rumah', $surat->nomor_rumah)
                ->first();

        if ($aduan) {
            $aduan->update(array_intersect_key([
                'administrasi_id' => $surat->id,
                'status' => 'selesai',
                'selesai_at' => Carbon::now(),
            ], $pengaduanCols));
        } else {
            Pengaduan::create(array_intersect_key([
                'user_id' => $surat->user_id,
                'warga_id' => $surat->warga_id,
                'administrasi_id' => $surat->id,
                'nomor_rumah' => $surat->nomor_rumah,
                'nama_pelapor' => $surat->nama_pengaju,
                'tempat_tanggal_lahir' => $surat->tempat_tanggal_lahir,
                'agama' => $surat->agama,
                'pekerjaan' => $surat->pekerjaan,
                'jenis_kelamin' => $surat->jenis_kelamin,
                'no_kk' => $surat->no_kk,
                'nik' => $surat->nik,
                'kewarganegaraan' => $surat->kewarganegaraan,
                'status_perkawinan' => $surat->status_perkawinan,
                'nomor_whatsapp' => $surat->nomor_whatsapp,
                'kategori' => 'Administrasi Surat',
                'judul_laporan' => $surat->jenis_surat,
                'isi_laporan' => $surat->keperluan,
                'tujuan_surat' => $surat->tujuan_surat,
                'keterangan_detail' => $surat->keterangan_detail,
                'maksud_surat' => $surat->maksud_surat,
                'status' => 'selesai',
                'selesai_at' => Carbon::now(),
            ], $pengaduanCols));
        }

        $warga = Warga::where('nama_lengkap', $surat->nama_pengaju)
            ->orWhere('nomor_rumah', $surat->nomor_rumah)
            ->first();

        $phone = $request->no_hp ?: ($warga?->no_hp ?: '');
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($cleanPhone, '0')) {
            $cleanPhone = '62' . substr($cleanPhone, 1);
        }

        $cetakUrl = route('admin.surat.cetak', $surat->id);
        $pesanTeks = $request->pesan ?: "Yth. {$surat->nama_pengaju},\n\nPermohonan {$surat->jenis_surat} Anda (Nomor: {$surat->nomor_surat}) telah selesai diterbitkan dan disetujui oleh Pengurus RT.009 RW.03 Utan Jaya, Kel. Pondok Jaya.\n\nKeperluan: {$surat->keperluan}\nDokumen resmi dapat dilihat dan diunduh melalui tautan berikut:\n{$cetakUrl}\n\nTerima kasih.\nPengurus RT.009 RW.03 Utan Jaya";

        $waUrl = !empty($cleanPhone) ? "https://wa.me/{$cleanPhone}?text=" . urlencode($pesanTeks) : null;

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Surat \"{$surat->jenis_surat}\" berhasil dikirim ke pemohon ({$surat->nama_pengaju}).",
                'surat' => [
                    'id' => $surat->id,
                    'status' => $surat->status,
                    'status_label' => $surat->status_label,
                    'catatan' => $surat->catatan,
                    'nomor_surat' => $surat->nomor_surat,
                ],
                'whatsapp_url' => $waUrl,
            ]);
        }

        return redirect()->route('admin.surat.index')->with('success', "Surat \"{$surat->jenis_surat}\" berhasil dikirim ke pemohon.");
    }

    /**
     * Tampilan Cetak / Unduh Surat Resmi RT oleh Admin
     */
    public function cetak($id)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect()->route('warga.dashboard')->with('error', 'Akses ditolak.');
        }

        Administrasi::ensureSuratColumnsExist();

        $surat = Administrasi::findOrFail($id);
        $wargaProfile = $surat->warga ?: ($surat->warga_id ? null : Warga::where('nama_lengkap', $surat->nama_pengaju)->first());

        $namaPelaporDisplay = $surat->warga ? $surat->warga->nama_lengkap : ($surat->nama_pengaju ?: 'Warga Telah Dihapus');

        // Buat objek mock/wrapper yang kompatibel dengan template cetak.blade.php
        $pengaduan = (object)[
            'id' => $surat->id,
            'nama_pelapor' => $namaPelaporDisplay,
            'tempat_tanggal_lahir' => $surat->tempat_tanggal_lahir,
            'agama' => $surat->agama,
            'pekerjaan' => $surat->pekerjaan,
            'jenis_kelamin' => $surat->jenis_kelamin,
            'no_kk' => $surat->no_kk,
            'nik' => $surat->nik,
            'kewarganegaraan' => $surat->kewarganegaraan,
            'status_perkawinan' => $surat->status_perkawinan,
            'nomor_rumah' => $surat->nomor_rumah,
            'nomor_whatsapp' => $surat->nomor_whatsapp,
            'judul_laporan' => $surat->jenis_surat,
            'tujuan_surat' => $surat->tujuan_surat,
            'keterangan_detail' => $surat->keterangan_detail,
            'maksud_surat' => $surat->maksud_surat,
            'isi_laporan' => $surat->keperluan,
            'status' => $surat->status,
            'selesai_at' => $surat->updated_at,
        ];

        $nomorSurat = $surat->nomor_surat ?: $surat->nomor_surat_display;
        $user = Auth::user();

        return view('warga.surat.cetak', compact(
            'surat',
            'pengaduan',
            'nomorSurat',
            'wargaProfile',
            'user'
        ));
    }
}
