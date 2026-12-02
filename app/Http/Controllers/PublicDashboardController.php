<?php

namespace App\Http\Controllers;

use App\Models\KasRt;
use App\Models\IuranWarga;
use App\Models\Pengaduan;
use App\Models\Administrasi;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicDashboardController extends Controller
{
    public function index()
    {
        $totalMasuk = KasRt::where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = KasRt::where('jenis', 'keluar')->sum('jumlah');
        $saldoKas = $totalMasuk - $totalKeluar;

        return view('welcome', compact(
            'totalMasuk',
            'totalKeluar',
            'saldoKas'
        ));
    }

    public function storeLayanan(Request $request)
    {
        $user = auth()->user();
        $kategoriLayanan = $request->input('kategori_layanan', '');
        $isLainLain = $kategoriLayanan === 'Lain-lain';
        $isSurat = $isLainLain ||
                   str_contains($kategoriLayanan, 'Surat') ||
                   str_contains($kategoriLayanan, 'KTP') ||
                   str_contains($kategoriLayanan, 'Domisili') ||
                   str_contains($kategoriLayanan, 'SKU') ||
                   str_contains($kategoriLayanan, 'Nikah');

        if (!$user && $isSurat) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['kategori_layanan' => 'Pengajuan administrasi surat hanya tersedia bagi warga yang sudah login. Silakan masuk atau daftar akun warga terlebih dahulu.']);
        }

        // 1. Validasi formulir pengajuan
        $rules = [
            'kategori_layanan' => 'required|string',
            'nomor_rumah' => $user ? 'nullable|string|max:50' : 'required|string|max:50',
            'nama_pemohon' => $user ? 'nullable|string|max:100' : 'required|string|max:100',
            'nomor_whatsapp' => $user ? 'nullable|string|max:20' : 'required|string|max:20',
            'deskripsi' => ($isLainLain || $isSurat) ? 'nullable|string' : 'required|string',
            'foto_lampiran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tempat_tanggal_lahir' => 'nullable|string|max:150',
            'agama' => 'nullable|string|max:50',
            'pekerjaan' => 'nullable|string|max:100',
            'jenis_kelamin' => 'nullable|string|max:30',
            'no_kk' => 'nullable|string|max:20',
            'nik' => 'nullable|string|max:16',
            'kewarganegaraan' => 'nullable|string|max:50',
            'status_perkawinan' => 'nullable|string|max:50',
            'maksud_surat' => 'nullable|array|max:5',
            'maksud_surat.*' => 'nullable|string|max:255',
        ];

        // Validasi wajib untuk opsi "Lain-lain"
        if ($isLainLain) {
            $rules['tujuan_surat'] = 'required|string|max:255';
            $rules['keterangan_detail'] = 'required|string';
        }

        $validated = $request->validate($rules, [
            'kategori_layanan.required' => 'Kategori layanan wajib dipilih.',
            'nomor_rumah.required' => 'Nomor rumah / blok wajib diisi.',
            'nama_pemohon.required' => 'Nama pemohon wajib diisi.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'deskripsi.required' => 'Deskripsi laporan / keperluan wajib diisi.',
            'tujuan_surat.required' => 'Tujuan surat wajib diisi untuk kategori Lain-lain.',
            'keterangan_detail.required' => 'Keterangan detail wajib diisi untuk kategori Lain-lain.',
            'foto_lampiran.image' => 'File lampiran harus berupa gambar.',
            'foto_lampiran.mimes' => 'Format file foto lampiran harus berupa jpg, jpeg, atau png.',
            'foto_lampiran.max' => 'Ukuran file foto lampiran maksimal 2MB (2048 KB).',
            'no_kk.max' => 'Nomor KK maksimal 20 karakter.',
            'nik.max' => 'Nomor KTP (NIK) maksimal 16 karakter.',
        ]);

        // 2. Tentukan data profil pemohon berdasarkan status Login (Auth / Guest)
        $warga = null;
        if ($user) {
            $warga = $user->warga ?: Warga::where('user_id', $user->id)
                ->orWhere('no_hp', $user->no_hp)
                ->orWhere('nama_lengkap', $user->name)
                ->first();

            $nama = $warga?->nama_lengkap ?: $user->name;
            $nomorRumah = $warga?->nomor_rumah ?: ($user->kartuKeluarga?->nomor_rumah ?: ($request->nomor_rumah ?: '-'));
            $nomorWa = $user->no_hp ?: ($warga?->no_hp ?: ($request->nomor_whatsapp ?: ''));
            $wargaId = $warga?->id;
            $userId = $user->id;
        } else {
            // Jika Guest, cari apakah nomor WhatsApp atau nama cocok dengan data warga terdaftar
            $warga = Warga::where('no_hp', $request->nomor_whatsapp)
                ->orWhere('nama_lengkap', $request->nama_pemohon)
                ->first();

            $nama = !empty(trim($request->nama_pemohon ?? '')) ? trim($request->nama_pemohon) : 'Warga (Anonim)';
            $nomorRumah = $request->nomor_rumah;
            $nomorWa = $request->nomor_whatsapp ?: ($warga?->no_hp ?: '');
            $wargaId = $warga?->id;
            $userId = $warga?->user_id;
        }

        // 3. Tangani opsi "Lain-lain" & daftar maksud surat (1-5)
        $maksudInput = collect($request->input('maksud_surat', []))
            ->map(fn ($v) => trim((string) $v))
            ->filter()
            ->values()
            ->take(5)
            ->all();

        if ($isLainLain) {
            $tujuanSurat = $validated['tujuan_surat'];
            $keteranganDetail = $validated['keterangan_detail'];
            $deskripsi = !empty(trim($request->deskripsi ?? '')) ? trim($request->deskripsi) : ($tujuanSurat . ' - ' . $keteranganDetail);
        } else {
            $tujuanSurat = null;
            $keteranganDetail = null;
            $rawDeskripsi = trim((string) ($request->deskripsi ?? ''));
            if ($rawDeskripsi !== '') {
                $deskripsi = $rawDeskripsi;
            } elseif (!empty($maksudInput)) {
                $deskripsi = implode('; ', $maksudInput);
            } else {
                $deskripsi = $kategoriLayanan;
            }
        }

        if ($isSurat && empty($maksudInput)) {
            $maksudInput = [$isLainLain ? ($tujuanSurat . ' - ' . $keteranganDetail) : ($kategoriLayanan . ($deskripsi && $deskripsi !== $kategoriLayanan ? ' (' . $deskripsi . ')' : ''))];
        }

        // Pastikan kolom biodata surat pengantar tersedia di DB sebelum menyimpan
        if ($isSurat) {
            Administrasi::ensureSuratColumnsExist();
        }

        // Lengkapi biodata surat dari request atau fallback profil warga
        $defaultTtl = '';
        if ($warga) {
            $tglStr = $warga->tanggal_lahir ? $warga->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '';
            $defaultTtl = trim(($warga->tempat_lahir ?? '') . ($warga->tempat_lahir && $tglStr ? ', ' : '') . $tglStr);
        }
        $ttl = trim((string) ($request->input('tempat_tanggal_lahir') ?: $defaultTtl));
        $agama = $request->input('agama') ?: $warga?->agama;
        $pekerjaan = $request->input('pekerjaan') ?: $warga?->pekerjaan;
        $jenisKelamin = $request->input('jenis_kelamin') ?: $warga?->jenis_kelamin;
        $noKk = $request->input('no_kk') ?: ($warga?->no_kk ?: ($user?->no_kk ?: $warga?->berkasKk?->nomor_kk));
        $nik = $request->input('nik') ?: $warga?->nik;
        $kewarganegaraan = $request->input('kewarganegaraan') ?: ($warga?->kewarganegaraan ?: 'Indonesia');
        $statusPerkawinan = $request->input('status_perkawinan') ?: $warga?->status_perkawinan;

        // Sinkronkan biodata tambahan ke profil warga jika masih kosong saat warga login mengajukan surat
        if ($user && $warga && $isSurat) {
            $wargaCols = array_flip(Schema::getColumnListing('wargas'));
            $updates = [];
            if (empty($warga->agama) && !empty($agama)) $updates['agama'] = $agama;
            if (empty($warga->pekerjaan) && !empty($pekerjaan)) $updates['pekerjaan'] = $pekerjaan;
            if (empty($warga->jenis_kelamin) && !empty($jenisKelamin)) $updates['jenis_kelamin'] = $jenisKelamin;
            if (empty($warga->kewarganegaraan) && !empty($kewarganegaraan)) $updates['kewarganegaraan'] = $kewarganegaraan;
            if (empty($warga->status_perkawinan) && !empty($statusPerkawinan)) $updates['status_perkawinan'] = $statusPerkawinan;
            if (empty($warga->no_kk) && !empty($noKk) && mb_strlen($noKk) <= 20) $updates['no_kk'] = $noKk;
            if (empty($warga->nik) && !empty($nik) && mb_strlen($nik) <= 16 && !Warga::where('nik', $nik)->where('id', '!=', $warga->id)->exists()) {
                $updates['nik'] = $nik;
            }
            $updates = array_intersect_key($updates, $wargaCols);
            if (!empty($updates)) {
                $warga->update($updates);
            }
        }

        // Unggah foto lampiran jika disertakan warga (opsional)
        $fotoPath = null;
        if ($request->hasFile('foto_lampiran')) {
            $fotoPath = $request->file('foto_lampiran')->store('pengaduan', 'public');
        }

        // 4. Jika permohonan surat, simpan ke tabel Administrasi terlebih dahulu
        $administrasi = null;
        if ($isSurat) {
            $count = Administrasi::count() + 1;
            $romawi = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
            $bulanRomawi = $romawi[(int) date('n')] ?? 'I';
            $noSurat = sprintf("%03d/RT.009/03/%s/%s", $count, $bulanRomawi, date('Y'));

            $adminCols = array_flip(Schema::getColumnListing('administrasis'));
            $adminData = array_intersect_key([
                'user_id' => $userId,
                'warga_id' => $wargaId,
                'nomor_surat' => $noSurat,
                'nomor_rumah' => $nomorRumah,
                'nama_pengaju' => $nama,
                'tempat_tanggal_lahir' => $ttl ?: null,
                'agama' => $agama ?: null,
                'pekerjaan' => $pekerjaan ?: null,
                'jenis_kelamin' => $jenisKelamin ?: null,
                'no_kk' => $noKk ?: null,
                'nik' => $nik ?: null,
                'kewarganegaraan' => $kewarganegaraan ?: null,
                'status_perkawinan' => $statusPerkawinan ?: null,
                'nomor_whatsapp' => $nomorWa,
                'jenis_surat' => $kategoriLayanan,
                'keperluan' => $deskripsi,
                'maksud_surat' => $maksudInput,
                'tujuan_surat' => $tujuanSurat,
                'keterangan_detail' => $keteranganDetail,
                'status' => 'menunggu',
            ], $adminCols);

            $administrasi = Administrasi::create($adminData);
        }

        // 5. Simpan ke tabel Pengaduan agar terhubung ke Portal Warga & Admin
        $pengaduanCols = array_flip(Schema::getColumnListing('pengaduans'));
        $pengaduanData = array_intersect_key([
            'user_id' => $userId,
            'warga_id' => $wargaId,
            'administrasi_id' => $administrasi?->id,
            'nomor_rumah' => $nomorRumah,
            'nama_pelapor' => $nama,
            'tempat_tanggal_lahir' => $ttl ?: null,
            'agama' => $agama ?: null,
            'pekerjaan' => $pekerjaan ?: null,
            'jenis_kelamin' => $jenisKelamin ?: null,
            'no_kk' => $noKk ?: null,
            'nik' => $nik ?: null,
            'kewarganegaraan' => $kewarganegaraan ?: null,
            'status_perkawinan' => $statusPerkawinan ?: null,
            'nomor_whatsapp' => $nomorWa,
            'kategori' => $isSurat ? 'Administrasi Surat' : 'Pengaduan Lingkungan',
            'judul_laporan' => $kategoriLayanan,
            'isi_laporan' => $deskripsi,
            'foto' => $fotoPath,
            'foto_lampiran' => $fotoPath,
            'tujuan_surat' => $tujuanSurat,
            'keterangan_detail' => $keteranganDetail,
            'maksud_surat' => $isSurat ? $maksudInput : null,
            'status' => 'diterima',
        ], $pengaduanCols);

        Pengaduan::create($pengaduanData);

        $previousUrl = strtok(url()->previous(), '#');
        $successMsg = $isSurat
            ? "Permohonan {$kategoriLayanan} berhasil dikirim! Data telah masuk ke antrean verifikasi Surat Pengurus RT.009 RW.03."
            : "Laporan aduan lingkungan berhasil dikirim! Data telah masuk ke antrean Pengaduan Warga Pengurus RT.";

        return redirect()->to($previousUrl . '#layanan-warga')
            ->with('success', $successMsg);
    }
}