<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-black-800 leading-tight">
            {{ __('Detail Data Lembaga') }}
        </h2>
    </x-slot>

    <div class="py-2">
        <div class="max-w-full mx-auto px-1 sm:px-1 lg:px-1">
            
            {{-- HEADER NAVIGASI --}}
            <div class="flex justify-between items-center mb-2">
                <div>
                    <h1 class="text-2xl font-bold text-black-800 uppercase">DETAIL LEMBAGA: {{ $lembaga->nama_lembaga }}</h1>
                    <p class="text-sm text-black-500 mt-1">Mode Hanya Baca (Read Only)</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('lembaga.index') }}" class="inline-flex items-center px-4 py-1.5 bg-white border border-gray-400 rounded-md font-bold text-xs text-black-700 uppercase shadow-sm hover:bg-gray-100 transition">&larr; Kembali</a>
                    @if(Auth::user()->role != 'verifikator')
                        <a href="{{ route('lembaga.edit', $lembaga->id) }}" class="inline-flex items-center px-4 py-1.5 bg-yellow-500 border border-transparent rounded-md font-bold text-xs text-white uppercase shadow-sm hover:bg-yellow-600 transition">Edit Data</a>
                    @endif
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm border border-gray-400 rounded-lg p-3">
                
                {{-- SECTION A: IDENTITAS & LOKASI --}}
                <div class="mb-4">
                    <div class="flex items-center gap-2 mb-3 pb-1 border-b border-gray-600">
                        <span class="bg-gray-200 text-black-700 w-6 h-6 flex items-center justify-center rounded-full font-bold text-[10px]">A</span>
                        <h3 class="text-base font-bold text-black-800">Identitas & Lokasi</h3>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-y-3 gap-x-4 px-2">
                        <div class="md:col-span-2 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Nama Lembaga</span>
                            <span class="text-sm font-black text-black-800 uppercase">{{ $lembaga->nama_lembaga }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Jenis Lembaga</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->jenis_lembaga }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Ormas Afiliasi</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->ormas ?? '-' }}</span>
                        </div>

                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Kecamatan</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->kecamatan->nama_kecamatan ?? '-' }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Desa / Kelurahan</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->desa->nama_desa ?? '-' }}</span>
                        </div>
                        {{-- NSBQ dibuat 2 kolom agar seimbang --}}
                        <div class="md:col-span-2 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Nomor Statistik (NSBQ)</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->nsbq ?? '-' }}</span>
                        </div>

                        {{-- Alamat Lengkap (2 Kolom) --}}
                        <div class="md:col-span-2 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Alamat Lengkap</span>
                            <span class="text-sm font-bold text-black-800 uppercase">
                                {{ (!empty($lembaga->alamat) && $lembaga->alamat !== '-') ? $lembaga->alamat : (($lembaga->desa->nama_desa ?? '-') . ', KEC. ' . ($lembaga->kecamatan->nama_kecamatan ?? '-')) }}
                            </span>
                        </div>

                        {{-- [BARU] Titik Lokasi / Link Google Maps (2 Kolom) --}}
                        <div class="md:col-span-2 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Titik Lokasi (Google Maps)</span>
                            @if(!empty($lembaga->link_gmaps) && $lembaga->link_gmaps !== '-')
                                @php
                                    $urlMaps = str_starts_with($lembaga->link_gmaps, 'http') 
                                        ? $lembaga->link_gmaps 
                                        : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($lembaga->link_gmaps);
                                @endphp
                                <div class="flex items-center gap-2 mt-0.5">
                                    <a href="{{ $urlMaps }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-2 py-0.5 rounded border border-blue-200 hover:bg-blue-100 transition shadow-sm">
                                        📍 Buka di Google Maps
                                    </a>
                                    <span class="text-[10px] text-gray-500 font-medium truncate max-w-[200px]" title="{{ $lembaga->link_gmaps }}">({{ $lembaga->link_gmaps }})</span>
                                </div>
                            @else
                                <span class="text-xs font-bold text-gray-400 italic">Belum Diisi</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- SECTION B: STATISTIK & KONTAK --}}
                <div class="mb-4">
                    <div class="flex items-center gap-2 mb-3 pb-1 border-b border-gray-600">
                        <span class="bg-gray-200 text-black-700 w-6 h-6 flex items-center justify-center rounded-full font-bold text-[10px]">B</span>
                        <h3 class="text-base font-bold text-black-800">Statistik & Kontak</h3>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-y-3 gap-x-4 px-2">
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Jumlah Santri</span>
                            @php
                                $santriL = (int)($lembaga->jumlah_santri_l ?? 0);
                                $santriP = (int)($lembaga->jumlah_santri_p ?? 0);
                                $totalSantri = ($lembaga->jumlah_santri > 0) ? $lembaga->jumlah_santri : ($santriL + $santriP);

                                // Fallback otomatis 50:50 untuk data lama yang belum terisi L/P
                                if (($santriL + $santriP) === 0 && $totalSantri > 0) {
                                    $santriL = (int) ceil($totalSantri / 2);
                                    $santriP = (int) floor($totalSantri / 2);
                                }
                            @endphp
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-sm font-black text-blue-700">{{ $totalSantri }}</span>
                                <div class="flex gap-1 text-[10px] font-bold">
                                    <span class="text-blue-700 bg-blue-50 border border-blue-200 px-1 rounded">L: {{ $santriL }}</span>
                                    <span class="text-rose-700 bg-rose-50 border border-rose-200 px-1 rounded">P: {{ $santriP }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Total Guru</span>
                            <span class="text-sm font-black text-green-700">{{ $lembaga->jumlah_guru }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Guru Insentif</span>
                            <span class="text-sm font-bold text-black-800">{{ $lembaga->penerima_insentif }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Non-Insentif</span>
                            <span class="text-sm font-bold text-black-800">{{ $lembaga->belum_menerima_insentif }}</span>
                        </div>

                        <div class="md:col-span-2 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Kepala Lembaga</span>
                            <span class="text-sm font-bold text-black-800 uppercase">{{ $lembaga->kepala_lembaga }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">No. Telp / WA</span>
                            <span class="text-sm font-bold text-black-800">{{ $lembaga->no_telp }}</span>
                        </div>
                        <div class="md:col-span-1 border-b border-gray-200 pb-1">
                            <span class="block text-[10px] font-bold text-gray-500 uppercase">Status Operasional</span>
                            <span class="text-xs font-black {{ $lembaga->status == 'AKTIF' ? 'text-green-600' : 'text-red-600' }}">{{ $lembaga->status }}</span>
                        </div>
                    </div>
                </div>

                {{-- SECTION C: DOKUMEN & FOTO --}}
                <div class="mb-4">
                    <div class="flex items-center gap-2 mb-3 pb-1 border-b border-gray-600">
                        <span class="bg-gray-200 text-black-700 w-6 h-6 flex items-center justify-center rounded-full font-bold text-[10px]">C</span>
                        <h3 class="text-base font-bold text-black-800">Dokumen & Foto Lapangan</h3>
                    </div>

                    {{-- DOKUMEN LEGALITAS & DATA SANTRI (GRID 2x2) --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        
                        {{-- 1. IJOP ASLI (PDF) --}}
                        <div class="bg-gray-50 p-2 rounded-lg border border-gray-300 shadow-sm">
                            <div class="flex justify-between items-center mb-2 border-b border-gray-200 pb-1">
                                <label class="block text-xs font-bold text-black-800">1. IJOP ASLI (format pdf)</label>
                                @php $cIjop = ($lembaga->status_ijop == 'Disetujui') ? 'bg-green-100 text-green-700' : (($lembaga->status_ijop == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); @endphp
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $cIjop }}">Status: {{ $lembaga->status_ijop ?? 'Pending' }}</span>
                            </div>
                            @php
                                $isExpired = $lembaga->masa_berlaku_ijop && \Carbon\Carbon::parse($lembaga->masa_berlaku_ijop)->isPast();
                            @endphp
                            <div class="mb-2 text-[10px] font-bold text-black-600">
                                Fisik: <span class="text-black-800">{{ $lembaga->ijop }}</span> | 
                                Berlaku: 
                                @if($lembaga->masa_berlaku_ijop)
                                    @if($isExpired)
                                        <span class="text-red-600 font-extrabold bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                            {{ \Carbon\Carbon::parse($lembaga->masa_berlaku_ijop)->format('d/m/Y') }} (Expired)
                                        </span>
                                    @else
                                        <span class="text-black-800">
                                            {{ \Carbon\Carbon::parse($lembaga->masa_berlaku_ijop)->format('d/m/Y') }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-black-800">-</span>
                                @endif
                            </div>
                            @if($lembaga->file_ijop)
                                <iframe src="{{ asset('dokumen/' . $lembaga->file_ijop) }}#view=FitH" type="application/pdf" class="w-full h-[250px] border border-gray-400 rounded bg-white"></iframe>
                            @else
                                <div class="h-[250px] flex items-center justify-center bg-gray-100 border border-dashed border-gray-400 rounded text-black-400 text-xs italic">Belum diupload</div>
                            @endif
                        </div>

                        {{-- 2. SUKET DOMISILI (PDF) --}}
                        <div class="bg-gray-50 p-2 rounded-lg border border-gray-300 shadow-sm">
                            <div class="flex justify-between items-center mb-2 border-b border-gray-200 pb-1">
                                <label class="block text-xs font-bold text-black-800">2. Suket Domisili (Opsional)</label>
                                @php $cSkd = ($lembaga->status_skd == 'Disetujui') ? 'bg-green-100 text-green-700' : (($lembaga->status_skd == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); @endphp
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $cSkd }}">Status: {{ $lembaga->status_skd ?? 'Pending' }}</span>
                            </div>
                            <div class="mb-2 h-[15px]"></div>
                            @if($lembaga->file_skd)
                                <iframe src="{{ asset('dokumen/' . $lembaga->file_skd) }}#view=FitH" type="application/pdf" class="w-full h-[250px] border border-gray-400 rounded bg-white"></iframe>
                            @else
                                <div class="h-[250px] flex items-center justify-center bg-gray-100 border border-dashed border-gray-400 rounded text-black-400 text-xs italic">Belum diupload</div>
                            @endif
                        </div>

                        {{-- 3. SPTJM & SKAM (PDF) --}}
                        <div class="bg-gray-50 p-2 rounded-lg border border-gray-300 shadow-sm">
                            <div class="flex justify-between items-center mb-2 border-b border-gray-200 pb-1">
                                <label class="block text-xs font-bold text-black-800">3. SPTJM dan SK AKTIF MENGAJAR (format pdf)</label>
                                @php $cSuper = ($lembaga->status_super == 'Disetujui') ? 'bg-green-100 text-green-700' : (($lembaga->status_super == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); @endphp
                                <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $cSuper }}">Status: {{ $lembaga->status_super ?? 'Pending' }}</span>
                            </div>
                            <div class="mb-2 h-[15px]"></div>
                            @if($lembaga->file_super)
                                <iframe src="{{ asset('dokumen/' . $lembaga->file_super) }}#view=FitH" type="application/pdf" class="w-full h-[250px] border border-gray-400 rounded bg-white"></iframe>
                            @else
                                <div class="h-[250px] flex items-center justify-center bg-gray-100 border border-dashed border-gray-400 rounded text-black-400 text-xs italic">Belum diupload</div>
                            @endif
                        </div>

                        {{-- 4. DATA SANTRI / MURID (EXCEL) --}}
                        <div class="bg-green-50/40 p-2 rounded-lg border border-green-400 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-center mb-2 border-b border-green-200 pb-1">
                                    <label class="block text-xs font-bold text-black-800">4. Data Santri/Murid (format excel)</label>
                                    @php $cSkam = ($lembaga->status_skam == 'Disetujui') ? 'bg-green-100 text-green-700' : (($lembaga->status_skam == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700'); @endphp
                                    <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $cSkam }}">Status: {{ $lembaga->status_skam ?? 'Pending' }}</span>
                                </div>
                                <div class="mb-2 h-[15px]"></div>
                            </div>

                            @if($lembaga->file_skam)
                                <div class="h-[250px] flex flex-col items-center justify-center bg-white border border-green-300 rounded p-4 text-center shadow-inner">
                                    <div class="w-14 h-14 bg-green-100 text-green-700 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <span class="text-xs font-bold text-black-800 uppercase mb-1">File Excel Data Santri</span>
                                    <span class="text-[11px] font-mono text-gray-500 mb-4 truncate max-w-[240px]">{{ $lembaga->file_skam }}</span>
                                    @php
                                        $cleanNamaLembaga = preg_replace('/[^A-Za-z0-9\-\s_]/', '', strtoupper($lembaga->nama_lembaga ?? ''));
                                        $jenisLembagaUp = strtoupper($lembaga->jenis_lembaga ?? '');
                                        $namaTampilFile = str_starts_with($cleanNamaLembaga, $jenisLembagaUp) ? $cleanNamaLembaga : trim("{$jenisLembagaUp} {$cleanNamaLembaga}");
                                    @endphp
                                    <a href="{{ route('lembaga.download_santri', $lembaga->id) }}" data-filename="DATA SANTRI TERISI - {{ $namaTampilFile }}.xlsx" class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded text-xs font-bold shadow transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                        Unduh / Buka Excel
                                    </a>
                                </div>
                            @else
                                <div class="h-[250px] flex items-center justify-center bg-gray-100 border border-dashed border-gray-400 rounded text-black-400 text-xs italic">Belum diupload</div>
                            @endif
                        </div>

                    </div>

                    {{-- FOTO LAMA (2x2) --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="border border-gray-300 rounded-lg p-2 bg-gray-50 flex flex-col items-center">
                            <label class="text-[10px] font-bold text-black-700 uppercase mb-1">A. Profil Lembaga</label>
                            <div class="w-full h-32 bg-gray-200 border border-gray-400 rounded-md overflow-hidden flex justify-center items-center">
                                @if($lembaga->foto_lembaga)
                                    <img src="{{ asset('dokumen/' . $lembaga->foto_lembaga) }}" class="object-cover w-full h-full cursor-pointer hover:scale-105 transition" onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_lembaga) }}', 'A. Foto Profil Lembaga')">
                                @else
                                    <span class="text-black-400 text-[11px]">Belum Ada</span>
                                @endif
                            </div>
                        </div>
                        <div class="border border-gray-300 rounded-lg p-2 bg-gray-50 flex flex-col items-center">
                            <label class="text-[10px] font-bold text-black-700 uppercase mb-1">B. Papan Nama</label>
                            <div class="w-full h-32 bg-gray-200 border border-gray-400 rounded-md overflow-hidden flex justify-center items-center">
                                @if($lembaga->foto_nambor)
                                    <img src="{{ asset('dokumen/' . $lembaga->foto_nambor) }}" class="object-cover w-full h-full cursor-pointer hover:scale-105 transition" onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_nambor) }}', 'B. Papan Nama / Nambor')">
                                @else
                                    <span class="text-black-400 text-[11px]">Belum Ada</span>
                                @endif
                            </div>
                        </div>
                        <div class="border border-gray-300 rounded-lg p-2 bg-gray-50 flex flex-col items-center">
                            <label class="text-[10px] font-bold text-black-700 uppercase mb-1">C. Gedung</label>
                            <div class="w-full h-32 bg-gray-200 border border-gray-400 rounded-md overflow-hidden flex justify-center items-center">
                                @if($lembaga->foto_bangunan)
                                    <img src="{{ asset('dokumen/' . $lembaga->foto_bangunan) }}" class="object-cover w-full h-full cursor-pointer hover:scale-105 transition" onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_bangunan) }}', 'C. Gedung / Bangunan')">
                                @else
                                    <span class="text-black-400 text-[11px]">Belum Ada</span>
                                @endif
                            </div>
                        </div>
                        <div class="border border-gray-300 rounded-lg p-2 bg-gray-50 flex flex-col items-center">
                            <label class="text-[10px] font-bold text-black-700 uppercase mb-1">D. KBM</label>
                            <div class="w-full h-32 bg-gray-200 border border-gray-400 rounded-md overflow-hidden flex justify-center items-center">
                                @if($lembaga->foto_kbm)
                                    <img src="{{ asset('dokumen/' . $lembaga->foto_kbm) }}" class="object-cover w-full h-full cursor-pointer hover:scale-105 transition" onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_kbm) }}', 'D. Kegiatan Belajar')">
                                @else
                                    <span class="text-black-400 text-[11px]">Belum Ada</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CATATAN --}}
                @if($lembaga->keterangan)
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-2 rounded-r mt-2">
                    <h4 class="font-bold text-yellow-800 text-[10px] mb-0.5 uppercase">Catatan / Keterangan:</h4>
                    <p class="text-xs font-bold text-black-800 uppercase">{{ $lembaga->keterangan }}</p>
                </div>
                @endif

            </div>
        </div>
    </div>

    {{-- 🖼️ KOTAK POP-UP MODAL PREVIEW GAMBAR --}}
    <div id="modalGambar" class="fixed inset-0 z-[9999] bg-black bg-opacity-70 hidden flex justify-center items-center p-4 backdrop-blur-sm transition-opacity">
        <div class="relative bg-white rounded-xl shadow-2xl max-w-3xl w-full flex flex-col border border-gray-400 overflow-hidden">
            <div class="flex justify-between items-center p-3 bg-gray-100 border-b border-gray-400">
                <h3 id="judulModalGambar" class="text-sm font-bold text-black-800 tracking-wide uppercase">Preview Foto Lembaga</h3>
                <button type="button" onclick="tutupModalGambar()" class="text-black-500 hover:text-red-600 font-black text-xl leading-none px-2 transition cursor-pointer">&times;</button>
            </div>
            <div class="p-4 flex justify-center items-center bg-gray-200">
                <img id="sumberModalGambar" src="" alt="Preview" class="max-w-full max-h-[70vh] object-contain rounded shadow-sm border border-gray-400">
            </div>
        </div>
    </div>

    <script>
        function bukaModalGambar(urlGambar, judul) {
            document.getElementById('sumberModalGambar').src = urlGambar;
            document.getElementById('judulModalGambar').innerText = judul;
            document.getElementById('modalGambar').classList.remove('hidden');
        }
        function tutupModalGambar() {
            document.getElementById('modalGambar').classList.add('hidden');
            document.getElementById('sumberModalGambar').src = "";
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalGambar();
            }
        });
    </script>
</x-app-layout>