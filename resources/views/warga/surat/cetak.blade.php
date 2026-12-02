@php
    $namaLengkap = $pengaduan->nama_pelapor ?? ($surat->nama_pengaju ?? ($wargaProfile->nama_lengkap ?? '-'));
    $ttlDefault = '';
    if (isset($wargaProfile) && $wargaProfile) {
        $tglStr = $wargaProfile->tanggal_lahir ? $wargaProfile->tanggal_lahir->translatedFormat('d F Y') : '';
        $ttlDefault = trim(($wargaProfile->tempat_lahir ?? '') . ($wargaProfile->tempat_lahir && $tglStr ? ', ' : '') . $tglStr);
    }
    $ttl = ($pengaduan->tempat_tanggal_lahir ?? null) ?: ($surat->tempat_tanggal_lahir ?? null) ?: ($ttlDefault ?: '-');
    $agama = ($pengaduan->agama ?? null) ?: ($surat->agama ?? null) ?: ($wargaProfile->agama ?? '-');
    $pekerjaan = ($pengaduan->pekerjaan ?? null) ?: ($surat->pekerjaan ?? null) ?: ($wargaProfile->pekerjaan ?? '-');
    $jenisKelamin = ($pengaduan->jenis_kelamin ?? null) ?: ($surat->jenis_kelamin ?? null) ?: ($wargaProfile->jenis_kelamin ?? '-');
    $noKk = ($pengaduan->no_kk ?? null) ?: ($surat->no_kk ?? null) ?: ($wargaProfile->no_kk ?? ($wargaProfile?->berkasKk?->nomor_kk ?? '-'));
    $nik = ($pengaduan->nik ?? null) ?: ($surat->nik ?? null) ?: ($wargaProfile->nik ?? '-');
    $kewarganegaraan = ($pengaduan->kewarganegaraan ?? null) ?: ($surat->kewarganegaraan ?? null) ?: ($wargaProfile->kewarganegaraan ?? 'Indonesia');
    $statusPerkawinan = ($pengaduan->status_perkawinan ?? null) ?: ($surat->status_perkawinan ?? null) ?: ($wargaProfile->status_perkawinan ?? '-');
    $nomorRumah = $pengaduan->nomor_rumah ?? ($surat->nomor_rumah ?? ($wargaProfile->nomor_rumah ?? '....'));
    $alamatDisplay = str_contains(strtolower((string) $nomorRumah), 'utan jaya')
        ? $nomorRumah
        : "Utan Jaya No. {$nomorRumah} RT. 009/03 Kelurahan Pondok Jaya Kecamatan Cipayung – Depok. 16443";

    $maksudList = [];
    if (!empty($pengaduan->maksud_surat) && is_array($pengaduan->maksud_surat)) {
        $maksudList = array_values(array_filter($pengaduan->maksud_surat));
    } elseif (isset($surat) && !empty($surat->maksud_surat) && is_array($surat->maksud_surat)) {
        $maksudList = array_values(array_filter($surat->maksud_surat));
    }
    if (empty($maksudList)) {
        $judul = $pengaduan->judul_laporan ?? ($surat->jenis_surat ?? 'Surat Pengantar RT');
        $isi = $pengaduan->isi_laporan ?? ($surat->keperluan ?? '');
        $firstLine = trim($judul . (!empty($isi) && $isi !== $judul ? ' — ' . $isi : ''));
        if (!empty($pengaduan->tujuan_surat)) {
            $firstLine .= ' (Tujuan: ' . $pengaduan->tujuan_surat . ')';
        }
        $maksudList = [$firstLine];
    }

    $tanggalSurat = isset($pengaduan->selesai_at) && $pengaduan->selesai_at
        ? \Carbon\Carbon::parse($pengaduan->selesai_at)->locale('id')->translatedFormat('d F Y')
        : now()->locale('id')->translatedFormat('d F Y');
    $isApproved = in_array(strtolower($pengaduan->status ?? ($surat->status ?? 'selesai')), ['selesai', 'disetujui']);
    $backRoute = (auth()->check() && auth()->user()->isAdmin()) ? route('admin.surat.index') : route('warga.dashboard');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pengantar RT.009 RW.03 - {{ $namaLengkap }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Tinos:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Tinos', 'Times New Roman', serif;
            background-color: #f1f5f9;
        }
        .sans {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @media print {
            @page {
                size: A4 portrait;
                margin: 1.2cm 1.6cm;
            }
            body {
                background-color: #ffffff;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .print-container {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>
<body class="min-h-screen text-slate-900 antialiased p-4 sm:p-8 flex flex-col items-center">

    <!-- Top Action Toolbar (Hanya Tampil di Layar, Tidak Ikut Tercetak) -->
    <div class="no-print max-w-3xl w-full mb-6 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3 sans">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                📄
            </div>
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Surat Pengantar RT.009 RW.03 Siap Dicetak</h4>
                <p class="text-slate-500 text-xs">Pilih "Save as PDF" pada jendela printer untuk menyimpan sebagai file PDF.</p>
            </div>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ $backRoute }}" 
               class="flex-1 sm:flex-none text-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition border border-slate-200">
                Kembali
            </a>
            <button onclick="window.print()" 
                    class="flex-1 sm:flex-none px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-md shadow-blue-200 flex items-center justify-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak / Unduh PDF</span>
            </button>
        </div>
    </div>

    <!-- Halaman Dokumen Surat Resmi (Standar Kertas A4 Sesuai Template RT.009 RW.03) -->
    <div class="print-container max-w-3xl w-full bg-white p-8 sm:p-14 rounded-2xl border border-slate-200 shadow-md leading-relaxed text-[14px] text-slate-900">
        
        <!-- KOP SURAT RESMI RT.009 RW.03 -->
        <div class="flex items-center gap-4 pb-2.5">
            <div class="shrink-0">
                <x-logo-kota-depok class="w-20 h-24" />
            </div>
            <div class="flex-1 text-center space-y-0.5 pr-4">
                <h2 class="text-xl sm:text-[22px] font-bold tracking-wide uppercase leading-tight text-slate-950">
                    UTAN JAYA RT.009 RW.03
                </h2>
                <h3 class="text-base sm:text-lg font-bold tracking-wide uppercase leading-tight text-slate-950">
                    KELURAHAN PONDOK JAYA
                </h3>
                <h3 class="text-base sm:text-lg font-bold tracking-wide uppercase leading-tight text-slate-950">
                    KECAMATAN CIPAYUNG DEPOK
                </h3>
                <p class="text-[12px] text-slate-800 pt-0.5">
                    Sekretariat : Jln. Utan Jaya RT. 09/03 Pondok Jaya Cipayung Depok 16443
                </p>
            </div>
        </div>
        <!-- Garis Ganda Pembatas Kop Surat -->
        <div style="border-bottom: 3px solid #0f172a;"></div>
        <div style="border-bottom: 1px solid #0f172a; margin-top: 2px; margin-bottom: 20px;"></div>

        <!-- JUDUL & NOMOR SURAT -->
        <div class="text-center my-5 space-y-0.5">
            <h1 class="text-base sm:text-[17px] font-bold underline underline-offset-4 uppercase" style="letter-spacing: 0.18em;">
                SURAT PENGANTAR
            </h1>
            <p class="text-[14px] font-semibold tracking-wide">
                Nomor : {{ $nomorSurat }}
            </p>
        </div>

        <!-- KONTEN SURAT -->
        <div class="space-y-4 leading-relaxed mt-5">
            <p>
                Yang bertanda tangan di bawah ini KETUA RT.009 RW.03 Utan Jaya ini menerangkan bahwa :
            </p>

            <!-- Tabel Identitas Pemohon -->
            <table class="w-full text-[14px] border-collapse">
                <tbody>
                    <tr class="align-bottom">
                        <td class="w-48 py-1.5 font-normal">Nama</td>
                        <td class="w-5 py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700 font-bold uppercase text-slate-950">{{ $namaLengkap }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Tempat Tanggal Lahir</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $ttl }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Agama</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $agama }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Pekerjaan</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $pekerjaan }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Jenis Kelamin</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $jenisKelamin }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">No. KK</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700 font-mono text-[13px]">{{ $noKk }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">No. KTP</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700 font-mono text-[13px]">{{ $nik }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Kewarganegaraan</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $kewarganegaraan }}</td>
                    </tr>
                    <tr class="align-bottom">
                        <td class="py-1.5">Status Perkawinan</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 border-b border-dotted border-slate-700">{{ $statusPerkawinan }}</td>
                    </tr>
                    <tr class="align-top">
                        <td class="py-1.5">Alamat Tempat Tinggal</td>
                        <td class="py-1.5 text-center">:</td>
                        <td class="py-1.5 leading-snug">{{ $alamatDisplay }}</td>
                    </tr>
                </tbody>
            </table>

            <p class="pt-2">
                Nama tersebut di atas adalah salah seorang warga kami yang beralamat tersebut diatas dan bermaksud membuat :
            </p>

            <!-- Daftar 1 - 5 Keperluan / Maksud -->
            <div class="pl-4 sm:pl-6 space-y-2">
                @for ($i = 0; $i < 5; $i++)
                    <div class="flex items-end gap-2">
                        <span class="w-5 shrink-0">{{ $i + 1 }}.</span>
                        <div class="flex-1 border-b border-dotted border-slate-700 min-h-[20px] {{ !empty($maksudList[$i]) ? 'font-semibold text-slate-950' : '' }}">
                            {{ $maksudList[$i] ?? '' }}
                        </div>
                    </div>
                @endfor
            </div>

            <p class="pt-2 text-justify">
                Demikian surat pengantar ini kami buat dengan sebenarnya untuk dipergunakan sebagaimana mestinya atau seperlunya sesuai ketentuan dan Perundang-undangan yang berlaku.
            </p>
        </div>

        <!-- TANDA TANGAN & PENGESAHAN RW & RT -->
        <div class="mt-10 grid grid-cols-2 gap-6 text-[13px] sm:text-[14px]">
            <!-- Kolom Kiri: Mengetahui Ketua RW.03 -->
            <div class="space-y-1">
                <table class="text-[13px] mb-2">
                    <tr>
                        <td class="w-16">No</td>
                        <td class="w-3">:</td>
                        <td class="border-b border-dotted border-slate-700 w-32"></td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td class="border-b border-dotted border-slate-700 w-32"></td>
                    </tr>
                </table>
                <p>Mengetahui Ketua RW.03</p>
                <div class="h-20"></div>
                <p class="font-bold tracking-wide">( SYAMSURI HM. )</p>
            </div>

            <!-- Kolom Kanan: KETUA RT.009/03 -->
            <div class="text-center space-y-1 relative">
                <p>Pondok Jaya, {{ $tanggalSurat }}</p>
                <p class="font-bold uppercase">KETUA RT.009/03</p>

                <!-- Area Stempel & Tanda Tangan RT.009/03 -->
                <div class="h-20 relative flex items-center justify-center">
                    @if($isApproved)
                        <x-stempel-rt009 class="opacity-85" />
                    @endif
                </div>

                <p class="font-bold uppercase" style="letter-spacing: 0.2em;">( M A N S U R )</p>
            </div>
        </div>

        <!-- Catatan Kaki Sistem Digital -->
        <div class="no-print mt-10 pt-3 border-t border-slate-200 text-[10px] text-slate-400 flex items-center justify-between sans">
            <span>Template Resmi Surat Pengantar Utan Jaya RT.009 RW.03 • E-KAS RT</span>
            <span>ID Berkas: RT009-SRT-{{ sprintf('%05d', $pengaduan->id) }}</span>
        </div>

    </div>

</body>
</html>
