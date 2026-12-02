<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Warga RT
                    </span>
                    <h2 class="font-bold text-xl text-slate-800 leading-tight">
                        Portal Layanan Warga
                    </h2>
                </div>
                <p class="text-xs text-slate-500 mt-1">Halo, {{ Auth::user()->name }} ({{ '@' . Auth::user()->username }}). Selamat datang di portal warga RT/RW Digital.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('public.dashboard') }}" class="inline-flex items-center px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 transition shadow-2xs">
                    Ke Halaman Utama Publik
                </a>
            </div>
        </div>
    </x-slot>

    <div x-data="wargaDashboard()" class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Message Alerts -->
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-xs text-rose-800 font-semibold flex items-center justify-between shadow-2xs">
                    <span>{{ session('error') }}</span>
                    <button type="button" @click="$el.parentElement.remove()" class="text-rose-500 font-bold">&times;</button>
                </div>
            @endif

            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl text-xs text-emerald-800 font-semibold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <span>✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 font-bold">&times;</button>
                </div>
            @endif

            <!-- Banner Sambutan Warga -->
            <div class="bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="space-y-1.5 max-w-xl">
                    <span class="text-xs font-semibold text-blue-200 uppercase tracking-wider">Akses Terpadu Warga</span>
                    <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">Transparansi, Pelayanan & Evaluasi Lingkungan</h3>
                    <p class="text-xs sm:text-sm text-blue-100">
                        Pantau keuangan kas RT secara terbuka, laporkan kendala lingkungan, dan berikan penilaian kepuasan pelayanan pengurus RT.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('public.dashboard') }}#layanan-warga" class="px-4 py-2.5 bg-white text-blue-700 font-bold text-xs rounded-xl shadow hover:bg-blue-50 transition">
                        + Buat Pengajuan / Aduan
                    </a>
                    <a href="{{ route('warga.dokumen.index') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-xs rounded-xl border border-white/20 transition shadow-xs">
                        📁 Data Diri & KK
                    </a>
                    <a href="#section-surat" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl border border-white/20 transition shadow-xs">
                        📄 Surat Saya
                    </a>
                    <a href="#section-pengaduan" class="px-4 py-2.5 bg-blue-600/60 hover:bg-blue-600 text-white font-bold text-xs rounded-xl border border-white/20 transition">
                        ⭐ Evaluasi Pelayanan
                    </a>
                </div>
            </div>

            <!-- Card Saldo Transparansi Kas -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Saldo Kas RT Terkini</div>
                    <div class="text-2xl font-black text-blue-600 mt-2">Rp {{ number_format($saldoKas, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Transparan dan terverifikasi</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kas Masuk</div>
                    <div class="text-2xl font-black text-emerald-600 mt-2">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Akumulasi seluruh pemasukan</div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Kas Keluar</div>
                    <div class="text-2xl font-black text-rose-600 mt-2">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Kegiatan & perbaikan sarana</div>
                </div>
            </div>

            <!-- ========================================================================= -->
            <!-- SECTION KHUSUS: PENGADUAN SAYA & EVALUASI PELAYANAN (RATING & ULASAN)     -->
            <!-- ========================================================================= -->
            <div id="section-pengaduan" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-7 space-y-5">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                                Status Pengaduan & Evaluasi Pelayanan
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Berikan ulasan dan penilaian bintang (⭐ 1-5) setelah laporan pengaduan Anda diselesaikan oleh pengurus RT
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('public.dashboard') }}#layanan-warga" 
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition shadow-2xs shrink-0 self-start sm:self-auto">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Buat Aduan Baru</span>
                    </a>
                </div>

                <!-- Info Card Otomatisasi Rating 1x24 Jam -->
                <div class="p-4 bg-sky-50/70 border border-sky-200/80 rounded-2xl flex items-start gap-3 text-xs text-sky-900">
                    <span class="text-base mt-0.5">ℹ️</span>
                    <div class="leading-relaxed">
                        <strong class="font-bold">Ketentuan Penilaian Layanan (SOP 1x24 Jam):</strong>
                        <p class="text-slate-600 text-[11px] mt-0.5">
                            Jika aduan Anda telah diselesaikan oleh pengurus RT namun belum sempat Anda nilai dalam rentang waktu <strong>1x24 jam sejak selesai</strong>, sistem otomatis memberikan nilai <strong>⭐ 5 (Layanan tuntas)</strong>. Namun, Anda tetap dapat memperbarui rating dan ulasan kepuasan Anda melalui tombol <em>"Beri / Ubah Rating"</em> di bawah ini.
                        </p>
                    </div>
                </div>

                <!-- Tabel Riwayat Aduan Warga -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-2xs">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#1d4ed8] text-white select-none">
                            <tr>
                                <th class="px-4 py-3 font-bold">Tanggal</th>
                                <th class="px-4 py-3 font-bold">Kategori</th>
                                <th class="px-4 py-3 font-bold">Judul & Laporan</th>
                                <th class="px-4 py-3 font-bold text-center">Status</th>
                                <th class="px-4 py-3 font-bold text-center">Evaluasi / Rating Pelayanan</th>
                                <th class="px-4 py-3 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($pengaduanWarga as $item)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <!-- Tanggal -->
                                    <td class="px-4 py-3.5 text-slate-500 whitespace-nowrap font-medium">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <!-- Kategori -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $item->kategori ?: 'Layanan Umum' }}
                                        </span>
                                    </td>

                                    <!-- Judul & Isi -->
                                    <td class="px-4 py-3.5 max-w-xs">
                                        <div class="font-bold text-slate-800 line-clamp-1 flex items-center gap-1.5">
                                            <span>{{ $item->judul_laporan }}</span>
                                            @if($item->foto_lampiran || $item->foto)
                                                <a href="{{ asset('storage/' . ($item->foto_lampiran ?: $item->foto)) }}" target="_blank" class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold bg-sky-50 text-sky-700 border border-sky-200 shrink-0 hover:bg-sky-100 transition" title="Lihat Foto Bukti Aduan">
                                                    <span>📷</span>
                                                    <span>Foto</span>
                                                </a>
                                            @endif
                                            @if($item->foto_bukti_selesai)
                                                <a href="{{ asset('storage/' . $item->foto_bukti_selesai) }}" target="_blank" class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0 hover:bg-emerald-100 transition" title="Lihat Bukti Foto Selesai Dilaksanakan">
                                                    <span>✅</span>
                                                    <span>Bukti Selesai</span>
                                                </a>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $item->isi_laporan }}</div>
                                    </td>

                                    <!-- Status Badge -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if(in_array(strtolower($item->status), ['pending', 'diterima']))
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                Diterima
                                            </span>
                                        @elseif(strtolower($item->status) === 'diproses')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                Sedang Diproses
                                            </span>
                                        @elseif(strtolower($item->status) === 'selesai')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Rating Pelayanan -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if(strtolower($item->status) === 'selesai')
                                            @php
                                                $selesaiIso = $item->selesai_at ? $item->selesai_at->toIso8601String() : ($item->updated_at ? $item->updated_at->toIso8601String() : null);
                                                $hasDbRating = !empty($item->rating);
                                            @endphp

                                            @if($hasDbRating)
                                                <!-- Sudah memiliki rating tersimpan di database -->
                                                <div class="flex flex-col items-center">
                                                    <div class="flex items-center text-amber-400 text-xs">
                                                        @for($s = 1; $s <= 5; $s++)
                                                            <span>{{ $s <= $item->rating ? '★' : '☆' }}</span>
                                                        @endfor
                                                    </div>
                                                    <span class="text-[10px] text-slate-500 font-semibold mt-0.5">{{ $item->rating }} / 5</span>
                                                    @if(str_contains($item->ulasan_warga ?? '', 'Otomatis'))
                                                        <span class="text-[9px] text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 rounded-full px-2 py-0.5 mt-0.5">
                                                            ⭐ 5 Otomatis (1x24 Jam)
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <!-- Jika belum dinilai, evaluasi secara REALTIME -->
                                                <div class="flex flex-col items-center justify-center">
                                                    <!-- Kondisi Realtime: Belum 1x24 jam (Menunggu warga) -->
                                                    <div x-show="!isRatingExpired('{{ $selesaiIso }}')" class="flex flex-col items-center gap-1">
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse">
                                                            <span>⏱️</span>
                                                            <span>Menunggu Penilaian Anda</span>
                                                        </span>
                                                        <span class="text-[10px] text-slate-500 font-mono font-semibold" 
                                                              x-text="'Sisa: ' + (getRemainingTime('{{ $selesaiIso }}') || '0m 0d')"></span>
                                                    </div>

                                                    <!-- Kondisi Realtime: Setelah lewat 1x24 jam, LANGSUNG Bintang 5 ⭐⭐⭐⭐⭐ -->
                                                    <div x-show="isRatingExpired('{{ $selesaiIso }}')" x-cloak class="flex flex-col items-center">
                                                        <div class="flex items-center text-amber-400 text-sm">
                                                            <span>★★★★★</span>
                                                        </div>
                                                        <span class="text-[10px] text-slate-600 font-bold mt-0.5">5 / 5</span>
                                                        <span class="text-[9px] text-emerald-700 font-bold bg-emerald-50 border border-emerald-200 rounded-full px-2 py-0.5 mt-0.5">
                                                            ⭐ 5 Otomatis (Selesai >24 Jam)
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-slate-400 text-xs italic">-</span>
                                        @endif
                                    </td>

                                    <!-- Tombol Aksi Beri Rating -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if(strtolower($item->status) === 'selesai')
                                            @if($hasDbRating)
                                                <button type="button" 
                                                        @click="openRatingModal({{ json_encode([
                                                            'id' => $item->id,
                                                            'judul' => $item->judul_laporan,
                                                            'kategori' => $item->kategori ?: 'Layanan Umum',
                                                            'selesai_at' => $item->selesai_at ? $item->selesai_at->translatedFormat('d M Y, H:i') : 'Baru saja',
                                                            'current_rating' => $item->rating,
                                                            'current_ulasan' => $item->ulasan_warga ?: '',
                                                        ]) }})"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                    <span>Ubah Penilaian</span>
                                                </button>
                                            @else
                                                <button type="button" 
                                                        @click="openRatingModal({{ json_encode([
                                                            'id' => $item->id,
                                                            'judul' => $item->judul_laporan,
                                                            'kategori' => $item->kategori ?: 'Layanan Umum',
                                                            'selesai_at' => $item->selesai_at ? $item->selesai_at->translatedFormat('d M Y, H:i') : 'Baru saja',
                                                            'current_rating' => 5,
                                                            'current_ulasan' => '',
                                                        ]) }})"
                                                        :class="isRatingExpired('{{ $selesaiIso }}') ? 'bg-slate-100 hover:bg-slate-200 text-slate-700' : 'bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white shadow-2xs font-bold'"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                    <span x-text="isRatingExpired('{{ $selesaiIso }}') ? 'Ubah Penilaian' : 'Beri Penilaian'">Beri Penilaian</span>
                                                </button>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400 italic">Menunggu Tuntas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic">
                                        Belum ada riwayat pengaduan. Anda dapat mengajukan kendala lingkungan melalui tombol di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- ========================================================================= -->
            <!-- SECTION KHUSUS: STATUS PENGAJUAN SURAT ADMINISTRASI WARGA                 -->
            <!-- ========================================================================= -->
            <div id="section-surat" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-7 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                                Status Pengajuan Surat Warga
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pantau permohonan surat pengantar Anda dan unduh dokumen resmi saat status sudah selesai
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0 self-start sm:self-auto">
                        <button type="button"
                                @click="openTemplateSuratModal(null)"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition border border-slate-200 cursor-pointer">
                            <span>📄</span>
                            <span>Lihat Template Surat</span>
                        </button>
                        <a href="{{ route('public.dashboard') }}#layanan-warga" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-2xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Ajukan Surat Baru</span>
                        </a>
                    </div>
                </div>

                <!-- Tabel Riwayat Pengajuan Surat -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-2xs">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#1e293b] text-white select-none">
                            <tr>
                                <th class="px-5 py-3 font-bold">Tanggal</th>
                                <th class="px-5 py-3 font-bold">Jenis Surat</th>
                                <th class="px-5 py-3 font-bold">Keperluan / Keterangan</th>
                                <th class="px-5 py-3 font-bold text-center">Status</th>
                                <th class="px-5 py-3 font-bold text-center">Dokumen Surat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($suratWarga as $surat)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <!-- Tanggal Pengajuan -->
                                    <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap font-medium">
                                        {{ $surat->created_at ? $surat->created_at->translatedFormat('d M Y') : '-' }}
                                    </td>

                                    <!-- Jenis Surat -->
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="font-bold text-slate-800">{{ $surat->judul_laporan }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">Rumah: {{ $surat->nomor_rumah ?: '-' }}</div>
                                    </td>

                                    <!-- Keperluan / Detail -->
                                    <td class="px-5 py-3.5 max-w-xs">
                                        <div class="text-slate-600 line-clamp-2 leading-relaxed">
                                            {{ $surat->isi_laporan ?: 'Tidak ada rincian tambahan' }}
                                        </div>
                                    </td>

                                    <!-- Status Pengurusan -->
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        @if(in_array(strtolower($surat->status), ['pending', 'diterima']))
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                Diterima
                                            </span>
                                        @elseif(strtolower($surat->status) === 'diproses')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                Sedang Diproses
                                            </span>
                                        @elseif(strtolower($surat->status) === 'selesai')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Selesai Disetujui
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tombol Download / Cetak Surat -->
                                    <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                        @php
                                            $suratPreviewPayload = [
                                                'nomor_surat' => ($surat->getAttribute('administrasi_id') ? $surat->administrasi?->nomor_surat : null) ?: sprintf('%03d/RT.009/03/%s/%s', $surat->id, [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'][(int)($surat->created_at?->format('n') ?? date('n'))], $surat->created_at?->format('Y') ?? date('Y')),
                                                'nama_pelapor' => $surat->nama_pelapor ?: ($wargaProfile?->nama_lengkap ?? Auth::user()->name),
                                                'tempat_tanggal_lahir' => $surat->tempat_tanggal_lahir ?: ($wargaProfile ? trim(($wargaProfile->tempat_lahir ?? '') . ($wargaProfile->tempat_lahir && $wargaProfile->tanggal_lahir ? ', ' : '') . ($wargaProfile->tanggal_lahir ? $wargaProfile->tanggal_lahir->translatedFormat('d F Y') : '')) : '-'),
                                                'agama' => $surat->agama ?: ($wargaProfile?->agama ?? '-'),
                                                'pekerjaan' => $surat->pekerjaan ?: ($wargaProfile?->pekerjaan ?? '-'),
                                                'jenis_kelamin' => $surat->jenis_kelamin ?: ($wargaProfile?->jenis_kelamin ?? '-'),
                                                'no_kk' => $surat->no_kk ?: ($wargaProfile?->no_kk ?? '-'),
                                                'nik' => $surat->nik ?: ($wargaProfile?->nik ?? '-'),
                                                'kewarganegaraan' => $surat->kewarganegaraan ?: ($wargaProfile?->kewarganegaraan ?? 'Indonesia'),
                                                'status_perkawinan' => $surat->status_perkawinan ?: ($wargaProfile?->status_perkawinan ?? '-'),
                                                'nomor_rumah' => $surat->nomor_rumah ?: ($wargaProfile?->nomor_rumah ?? '-'),
                                                'maksud_surat' => is_array($surat->maksud_surat) && count($surat->maksud_surat) ? $surat->maksud_surat : [trim($surat->judul_laporan . ($surat->isi_laporan && $surat->isi_laporan !== $surat->judul_laporan ? ' — ' . $surat->isi_laporan : ''))],
                                                'tanggal' => $surat->created_at ? $surat->created_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y'),
                                                'status' => strtolower($surat->status),
                                            ];
                                        @endphp
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button"
                                                    @click="openTemplateSuratModal(@js($suratPreviewPayload))"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition border border-slate-200 cursor-pointer"
                                                    title="Pratinjau Dokumen Surat">
                                                <span>👁️</span>
                                                <span>Pratinjau</span>
                                            </button>
                                            @if(strtolower($surat->status) === 'selesai')
                                                <a href="{{ route('warga.surat.download', $surat->id) }}" 
                                                   target="_blank"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                    </svg>
                                                    <span>Unduh / Cetak Surat</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-slate-400 italic">
                                        Belum ada riwayat pengajuan surat. Anda dapat mengajukan permohonan surat pengantar melalui tombol di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- MODAL INTERAKTIF: BERI RATING & ULASAN PELAYANAN OLEH WARGA               -->
        <!-- ========================================================================= -->
        <div x-show="isRatingModalOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             style="display: none;">
            
            <div @click.away="isRatingModalOpen = false" 
                 class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-5 my-8 transform transition-all text-slate-800">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800 tracking-tight">Evaluasi Pelayanan Warga</h3>
                            <p class="text-xs text-slate-500">Berikan penilaian kepuasan Anda</p>
                        </div>
                    </div>
                    <button type="button" @click="isRatingModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">&times;</button>
                </div>

                <!-- Informasi Laporan yang Dinilai -->
                <div class="bg-slate-50 rounded-2xl p-3.5 border border-slate-200/80 text-xs space-y-1">
                    <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Aduan Diselesaikan:</span>
                    <div class="font-bold text-slate-800 text-sm line-clamp-1" x-text="targetItem?.judul"></div>
                    <div class="text-slate-500 flex items-center justify-between text-[11px] pt-1">
                        <span x-text="'Kategori: ' + targetItem?.kategori"></span>
                        <span class="text-emerald-700 font-semibold" x-text="'Selesai: ' + targetItem?.selesai_at"></span>
                    </div>
                </div>

                <!-- Form Penilaian Rating -->
                <form :action="`/warga/pengaduan/${targetItem?.id}/rating`" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <!-- Hidden Input Rating -->
                    <input type="hidden" name="rating" :value="selectedRating">

                    <!-- Bintang Interaktif -->
                    <div class="text-center space-y-2 py-1">
                        <label class="text-xs font-bold text-slate-700 block">Tingkat Kepuasan Pelayanan:</label>
                        
                        <div class="flex items-center justify-center gap-2">
                            <template x-for="star in 5" :key="star">
                                <button type="button" 
                                        @click="selectedRating = star"
                                        @mouseenter="hoverRating = star"
                                        @mouseleave="hoverRating = 0"
                                        class="text-3xl transition-transform hover:scale-125 focus:outline-none cursor-pointer">
                                    <span :class="(hoverRating || selectedRating) >= star ? 'text-amber-400 drop-shadow-xs' : 'text-slate-300'">★</span>
                                </button>
                            </template>
                        </div>

                        <!-- Deskripsi Rating Dinamis -->
                        <div class="text-xs font-bold transition-all"
                             :class="{
                                 'text-rose-600': (hoverRating || selectedRating) === 1,
                                 'text-orange-500': (hoverRating || selectedRating) === 2,
                                 'text-amber-600': (hoverRating || selectedRating) === 3,
                                 'text-blue-600': (hoverRating || selectedRating) === 4,
                                 'text-emerald-600': (hoverRating || selectedRating) === 5
                             }"
                             x-text="getRatingLabel(hoverRating || selectedRating)">
                        </div>
                    </div>

                    <!-- Input Ulasan Komentar Warga -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-700 block">
                            Ulasan & Komentar Warga (Opsional):
                        </label>
                        <textarea name="ulasan_warga" 
                                  rows="3" 
                                  x-model="ulasanText"
                                  placeholder="Contoh: Terima kasih banyak pengurus RT, lampu jalan sudah menyala terang dan penanganannya cepat sekali!"
                                  class="w-full text-xs rounded-2xl border-slate-200 p-3.5 focus:border-blue-600 focus:ring-blue-600 bg-slate-50 text-slate-800 placeholder:text-slate-400"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" 
                                @click="isRatingModalOpen = false" 
                                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                            Batal
                        </button>
                        <button type="submit" 
                                class="px-5 py-2 rounded-xl bg-[#1d4ed8] hover:bg-blue-700 text-white font-bold text-xs transition shadow-2xs">
                            Kirim Penilaian
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- MODAL PRATINJAU TEMPLATE SURAT PENGANTAR UTAN JAYA RT.009 RW.03           -->
        <!-- ========================================================================= -->
        <div x-show="isTemplateSuratModalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
             style="display: none;">
            <div @click.away="isTemplateSuratModalOpen = false"
                 class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl border border-slate-100 overflow-hidden flex flex-col max-h-[90vh] my-4">
                
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/70 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                            📄
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-800">Template Surat Pengantar RT.009 RW.03</h3>
                            <p class="text-xs text-slate-500">Utan Jaya RT.009 RW.03 Kelurahan Pondok Jaya Kecamatan Cipayung Depok</p>
                        </div>
                    </div>
                    <button type="button" @click="isTemplateSuratModalOpen = false" class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1 cursor-pointer">&times;</button>
                </div>

                <!-- Modal Body: Lembar Surat -->
                <div class="p-4 sm:p-6 overflow-y-auto bg-slate-100 flex-1">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-10 text-slate-900 leading-relaxed text-xs sm:text-[13px] font-serif">
                        <!-- Kop Surat -->
                        <div class="flex items-center gap-4 pb-2.5">
                            <x-logo-kota-depok class="w-16 h-20 shrink-0" />
                            <div class="flex-1 text-center space-y-0.5 pr-4">
                                <h3 class="text-base sm:text-lg font-bold tracking-wide uppercase leading-tight text-slate-950">UTAN JAYA RT.009 RW.03</h3>
                                <h2 class="text-sm sm:text-base font-bold tracking-wide uppercase leading-tight text-slate-950">KELURAHAN PONDOK JAYA</h2>
                                <h2 class="text-sm sm:text-base font-bold tracking-wide uppercase leading-tight text-slate-950">KECAMATAN CIPAYUNG DEPOK</h2>
                                <p class="text-[11px] text-slate-700 leading-tight pt-0.5">Sekretariat : Jln. Utan Jaya RT. 09/03 Pondok Jaya Cipayung Depok 16443</p>
                            </div>
                        </div>
                        <div style="border-bottom: 3px solid #0f172a;"></div>
                        <div style="border-bottom: 1px solid #0f172a; margin-top: 2px; margin-bottom: 16px;"></div>

                        <!-- Judul & Nomor -->
                        <div class="text-center my-4 space-y-0.5">
                            <h1 class="text-sm sm:text-base font-bold underline underline-offset-4 uppercase text-slate-950" style="letter-spacing: 0.16em;">SURAT PENGANTAR</h1>
                            <p class="text-xs sm:text-[13px] text-slate-800 font-semibold">
                                Nomor : <span class="font-mono" x-text="templateSuratItem?.nomor_surat || '....../RT.009/03/{{ ['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')] }}/{{ date('Y') }}'"></span>
                            </p>
                        </div>

                        <p class="mb-3">Yang bertanda tangan di bawah ini KETUA RT.009 RW.03 Utan Jaya ini menerangkan bahwa :</p>

                        <table class="w-full my-2 text-xs sm:text-[13px] border-collapse">
                            <tbody>
                                <tr><td class="w-44 py-1">Nama</td><td class="w-4 text-center">:</td><td class="py-1 border-b border-dotted border-slate-600 font-bold uppercase" x-text="templateSuratItem?.nama_pelapor || '-'"></td></tr>
                                <tr><td class="py-1">Tempat Tanggal Lahir</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.tempat_tanggal_lahir || '-'"></td></tr>
                                <tr><td class="py-1">Agama</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.agama || '-'"></td></tr>
                                <tr><td class="py-1">Pekerjaan</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.pekerjaan || '-'"></td></tr>
                                <tr><td class="py-1">Jenis Kelamin</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.jenis_kelamin || '-'"></td></tr>
                                <tr><td class="py-1">No. KK</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600 font-mono" x-text="templateSuratItem?.no_kk || '-'"></td></tr>
                                <tr><td class="py-1">No. KTP</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600 font-mono" x-text="templateSuratItem?.nik || '-'"></td></tr>
                                <tr><td class="py-1">Kewarganegaraan</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.kewarganegaraan || 'Indonesia'"></td></tr>
                                <tr><td class="py-1">Status Perkawinan</td><td class="text-center">:</td><td class="py-1 border-b border-dotted border-slate-600" x-text="templateSuratItem?.status_perkawinan || '-'"></td></tr>
                                <tr class="align-top"><td class="py-1">Alamat Tempat Tinggal</td><td class="text-center">:</td><td class="py-1" x-text="templateSuratItem ? ((templateSuratItem.nomor_rumah || '').toLowerCase().includes('utan jaya') ? templateSuratItem.nomor_rumah : `Utan Jaya No. ${templateSuratItem.nomor_rumah || '....'} RT. 009/03 Kelurahan Pondok Jaya Kecamatan Cipayung – Depok. 16443`) : '-'"></td></tr>
                            </tbody>
                        </table>

                        <p class="mt-3 mb-2">Nama tersebut di atas adalah salah seorang warga kami yang beralamat tersebut diatas dan bermaksud membuat :</p>
                        <div class="pl-4 space-y-1.5 mb-3">
                            <template x-for="idx in [0, 1, 2, 3, 4]" :key="idx">
                                <div class="flex items-end gap-2">
                                    <span class="w-4 shrink-0" x-text="(idx + 1) + '.'"></span>
                                    <div class="flex-1 border-b border-dotted border-slate-600 min-h-[18px]"
                                         :class="(templateSuratItem?.maksud_surat && templateSuratItem.maksud_surat[idx]) ? 'font-semibold text-slate-950' : ''"
                                         x-text="(templateSuratItem?.maksud_surat && templateSuratItem.maksud_surat[idx]) ? templateSuratItem.maksud_surat[idx] : ''"></div>
                                </div>
                            </template>
                        </div>

                        <p class="text-justify mb-6">
                            Demikian surat pengantar ini kami buat dengan sebenarnya untuk dipergunakan sebagaimana mestinya atau seperlunya sesuai ketentuan dan Perundang-undangan yang berlaku.
                        </p>

                        <div class="grid grid-cols-2 gap-6 text-xs sm:text-[13px]">
                            <div>
                                <div class="mb-2 text-[11px]">
                                    <div>No &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: ..................</div>
                                    <div>Tanggal : ..................</div>
                                </div>
                                <p>Mengetahui Ketua RW.03</p>
                                <div class="h-16"></div>
                                <p class="font-bold">( SYAMSURI HM. )</p>
                            </div>
                            <div class="text-center">
                                <p>Pondok Jaya, <span x-text="templateSuratItem?.tanggal || '{{ now()->locale('id')->translatedFormat('d F Y') }}'"></span></p>
                                <p class="font-bold uppercase">KETUA RT.009/03</p>
                                <div class="h-16 flex items-center justify-center">
                                    <template x-if="templateSuratItem?.status === 'selesai'">
                                        <x-stempel-rt009 class="opacity-85 scale-90" />
                                    </template>
                                </div>
                                <p class="font-bold uppercase" style="letter-spacing: 0.18em;">( M A N S U R )</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-between px-6 py-4 border-t border-slate-100 bg-white shrink-0">
                    <button type="button" @click="isTemplateSuratModalOpen = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition cursor-pointer">
                        Tutup
                    </button>
                    <a href="{{ route('public.dashboard') }}#layanan-warga" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-2xs">
                        Ajukan Surat Ini →
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Alpine.js Component Script untuk Rating Modal & Evaluasi Realtime 1x24 Jam -->
    <script>
        function wargaDashboard() {
            return {
                nowTime: Date.now(),
                isRatingModalOpen: false,
                isTemplateSuratModalOpen: false,
                templateSuratItem: null,
                targetItem: null,
                selectedRating: 5,
                hoverRating: 0,
                ulasanText: '',

                openTemplateSuratModal(item) {
                    if (item) {
                        this.templateSuratItem = item;
                    } else {
                        this.templateSuratItem = {
                            nomor_surat: '....../RT.009/03/{{ ['','I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'][(int)date('n')] }}/{{ date('Y') }}',
                            nama_pelapor: @js($wargaProfile?->nama_lengkap ?? Auth::user()->name),
                            tempat_tanggal_lahir: @js($wargaProfile ? trim(($wargaProfile->tempat_lahir ?? '') . ($wargaProfile->tempat_lahir && $wargaProfile->tanggal_lahir ? ', ' : '') . ($wargaProfile->tanggal_lahir ? $wargaProfile->tanggal_lahir->translatedFormat('d F Y') : '')) : '-'),
                            agama: @js($wargaProfile?->agama ?? '-'),
                            pekerjaan: @js($wargaProfile?->pekerjaan ?? '-'),
                            jenis_kelamin: @js($wargaProfile?->jenis_kelamin ?? '-'),
                            no_kk: @js($wargaProfile?->no_kk ?? '-'),
                            nik: @js($wargaProfile?->nik ?? '-'),
                            kewarganegaraan: @js($wargaProfile?->kewarganegaraan ?? 'Indonesia'),
                            status_perkawinan: @js($wargaProfile?->status_perkawinan ?? '-'),
                            nomor_rumah: @js($wargaProfile?->nomor_rumah ?? '-'),
                            maksud_surat: ['(Sesuai pilihan saat mengajukan surat)'],
                            tanggal: @js(now()->translatedFormat('d F Y')),
                            status: 'draft'
                        };
                    }
                    this.isTemplateSuratModalOpen = true;
                },

                init() {
                    // Update timer realtime setiap detik agar countdown presisi dan auto-switch bintang 5
                    setInterval(() => {
                        this.nowTime = Date.now();
                    }, 1000);
                },

                isRatingExpired(selesaiAt) {
                    if (!selesaiAt) return false;
                    const selesaiTime = new Date(selesaiAt).getTime();
                    return (this.nowTime - selesaiTime) >= 24 * 60 * 60 * 1000;
                },

                getRemainingTime(selesaiAt) {
                    if (!selesaiAt) return null;
                    const selesaiTime = new Date(selesaiAt).getTime();
                    const expiry = selesaiTime + (24 * 60 * 60 * 1000);
                    const diff = expiry - this.nowTime;

                    if (diff <= 0) return null;

                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    if (hours > 0) {
                        return `${hours}j ${minutes}m ${seconds}d`;
                    }
                    return `${minutes}m ${seconds}d`;
                },

                openRatingModal(item) {
                    this.targetItem = item;
                    this.selectedRating = item.current_rating || 5;
                    this.hoverRating = 0;
                    this.ulasanText = item.current_ulasan || '';
                    this.isRatingModalOpen = true;
                },

                getRatingLabel(val) {
                    switch(val) {
                        case 1: return '⭐ 1 - Sangat Kecewa / Penanganan Lambat';
                        case 2: return '⭐ 2 - Kurang Puas';
                        case 3: return '⭐ 3 - Cukup / Standar';
                        case 4: return '⭐ 4 - Puas / Respon Baik';
                        case 5: return '⭐ 5 - Sangat Puas / Pelayanan Cepat & Tuntas!';
                        default: return 'Pilih Bintang Penilaian';
                    }
                }
            };
        }
    </script>
</x-app-layout>
