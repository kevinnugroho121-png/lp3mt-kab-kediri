<x-app-layout>
    {{-- CONTAINER UTAMA --}}
    {{-- CONTAINER UTAMA --}}
    <div class="pb-1 pt-1 px-1 sm:px-1 w-full">
        
        {{-- ============================================== --}}
        {{-- 1. HEADER & CONTROL BAR (SATU KOTAK KOMPAK)    --}}
        {{-- ============================================== --}}
        <div class="mb-1 bg-white p-1 rounded-lg border border-gray-400 shadow-sm">
            <form id="lembaga-filter-form" action="{{ url()->current() }}" method="GET"> 
                
                {{-- BARIS 1: Judul Sejajar & Tombol Aksi --}}
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end mb-0 pb-0 border-b border-gray-200">
                    
                    {{-- Judul & Total (Diubah jadi sejajar pakai Flexbox) --}}
                    <div class="flex flex-wrap items-end gap-1 mb-0 lg:mb-0">
                        <h2 class="text-xl font-bold text-black-800 uppercase tracking-tight leading-none">
                            Data Lembaga - Jumlah
                        </h2>
                        <p class="text-xl font-bold text-black-800 uppercase tracking-tight leading-none">
                        : <span id="lembaga-total-count" class="font-bold text-black-700">{{ $lembagas->total() }}</span> Lembaga
                        </p>
                        @if(Auth::user()->role == 'korcam')
                            <p class="text-xl text-green-600 font-bold leading-none mb-0 border-l-2 border-gray-300 pl-1">
                                WILAYAH KECAMATAN {{ Auth::user()->kecamatan->nama_kecamatan ?? '-' }}
                            </p>
                        @endif
                    </div>
                    
                    {{-- Tombol Export & Tambah (Diperkecil sedikit) --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <a id="lembaga-export-link" href="{{ route('lembaga.export', request()->all()) }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-1 py-1 rounded-md text-sm font-bold shadow-sm gap-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Download Excel
                        </a>
                        <a href="{{ route('lembaga.create') }}" class="inline-flex items-center justify-center bg-green-600 hover:bg-green-700 text-white px-1 py-1 rounded-md text-sm font-bold shadow-sm gap-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Tambah Lembaga
                        </a>
                    </div>
                </div>

                {{-- BARIS 2: Jajaran Filter (Grid 7 Kolom Lurus 1 Baris) --}}
                <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-7 gap-1 items-end">
                    
                    {{-- 1. Search --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Cari Lembaga</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama..." 
                               class="w-full border border-gray-400 rounded-md px-2 py-1 text-sm focus:outline-none focus:border-blue-500 h-8">
                    </div>

                    {{-- 2. Filter Kecamatan --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Kecamatan</label>
                        <select name="filter_kecamatan" id="filter_kecamatan" class="select2-filter w-full border border-gray-400 rounded-md px-1 py-1 text-sm focus:outline-none focus:border-blue-500 h-8">
                            <option value="">- Semua Kec -</option>
                            @if(isset($data_kecamatan))
                                @foreach($data_kecamatan as $kec)
                                    <option value="{{ $kec->id }}" {{ request('filter_kecamatan') == $kec->id ? 'selected' : '' }}>
                                        {{ $kec->nama_kecamatan }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- 3. Filter Desa --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Desa</label>
                        <select name="filter_desa" id="filter_desa" class="select2-filter w-full border border-gray-400 rounded-md px-1 py-1 text-sm focus:outline-none focus:border-blue-500 h-8">
                            <option value="">- Semua Desa -</option>
                        </select>
                        <div id="allDesasDataFilter" class="hidden">
                            @if(isset($data_desa))
                                @foreach($data_desa as $d)
                                    <div data-kecamatan-id="{{ $d->kecamatan_id }}" data-id="{{ $d->id }}" data-nama="{{ $d->nama_desa }}"></div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    {{-- 4. Filter Jenis --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Jenis Lembaga</label>
                        <select name="filter_jenis" class="bg-gray-50 border border-gray-400 text-black-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full h-8 px-1 py-1">
                            <option value="">- Semua -</option>
                            <option value="TPQ" {{ request('filter_jenis') == 'TPQ' ? 'selected' : '' }}>TPQ</option>
                            <option value="MADIN" {{ request('filter_jenis') == 'MADIN' ? 'selected' : '' }}>MADIN</option>
                            <option value="PONPES" {{ request('filter_jenis') == 'PONPES' ? 'selected' : '' }}>PONPES</option>
                        </select>
                    </div>

                    {{-- 5. Filter Ormas --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Ormas</label>
                        <select name="filter_ormas" class="bg-gray-50 border border-gray-400 text-black-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full h-8 px-1 py-1">
                            <option value="">- Semua Ormas -</option>
                            <option value="NU" {{ request('filter_ormas') == 'NU' ? 'selected' : '' }}>NU</option>
                            <option value="MUHAMMADIYAH" {{ in_array(request('filter_ormas'), ['MUHAMMADIYAH', 'Muhammadiyah']) ? 'selected' : '' }}>Muhammadiyah</option>
                            <option value="LDII" {{ request('filter_ormas') == 'LDII' ? 'selected' : '' }}>LDII</option>
                            <option value="LAINNYA" {{ in_array(request('filter_ormas'), ['LAINNYA', 'Lainnya']) ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>

                    {{-- 6. Filter Berkas --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-black-500 uppercase tracking-wider ml-1">Status Berkas</label>
                        <select name="filter_berkas" class="bg-gray-50 border border-gray-400 text-black-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full h-8 px-1 py-1">
                            <option value="">- Semua Status -</option>
                            <option value="kosong" {{ request('filter_berkas') == 'kosong' ? 'selected' : '' }}>📄 Kosong</option>
                            <option value="pending" {{ request('filter_berkas') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="ditolak" {{ request('filter_berkas') == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                            <option value="disetujui" {{ request('filter_berkas') == 'disetujui' ? 'selected' : '' }}>✅ Disetujui</option>
                        </select>
                    </div>

                    {{-- 7. Tombol Cari & Reset --}}
                    <div class="w-full flex gap-1 h-8">
                        <button type="submit" class="flex-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700 flex items-center justify-center gap-1 shadow-sm transition">Cari</button>
                        <a href="{{ url()->current() }}" class="flex-1 bg-red-50 text-red-600 border border-red-200 rounded text-xs font-bold hover:bg-red-100 flex items-center justify-center shadow-sm transition">Reset</a>
                    </div>

                </div>
            </form>
        </div>

        {{-- =========================== --}}
        {{-- FORM IMPORT EXCEL LEMBAGA   --}}
        {{-- =========================== --}}
        
        {{-- ============================================== --}}
        {{-- NOTIFIKASI ERROR VALIDASI BARIS EXCEL          --}}
        {{-- ============================================== --}}


        {{-- BLOK NOTIFIKASI ERROR EXCEL CUSTOM (REJECT-ALL) --}}
        @if (session('custom_excel_errors'))
            @php
                // Menghitung jumlah unik nomor baris Excel yang bermasalah
                $barisBermasalah = collect(session('custom_excel_errors'))->map(function($pesan) {
                    preg_match('/Baris Ke-(\d+)/', $pesan, $matches);
                    return $matches[1] ?? null;
                })->filter()->unique()->count();
                $totalBarisError = $barisBermasalah > 0 ? $barisBermasalah : count(session('custom_excel_errors'));
            @endphp
            <div class="mb-3 bg-red-50 border-2 border-red-200 rounded-lg p-4 shadow-sm">
                <div class="flex items-center mb-2 text-red-800">
                    <span class="text-lg mr-2">⚠️</span>
                    <strong class="font-bold text-xs tracking-tight">Sistem Menolak File! Terdeteksi ada {{ $totalBarisError }} baris yang bermasalah / Duplikat. Seluruh baris BATAL disimpan demi keamanan data.</strong>
                </div>
                
                <div class="border-l-4 border-red-600 bg-white p-3 rounded shadow-inner">
                    <p class="font-bold text-red-900 text-[10px] mb-1 uppercase tracking-wide">Daftar Baris yang Bermasalah (Wajib Diperbaiki di Excel):</p>
                    <div class="max-h-48 overflow-y-auto text-[11px] text-red-700 font-medium">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach (session('custom_excel_errors') as $errorPesan)
                                <li>{!! $errorPesan !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif



        {{-- Notifikasi Error Sistem Biasa --}}
        @if (session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative text-sm" role="alert">
                <strong class="font-bold">Gagal Import!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative text-sm" role="alert">
                <strong class="font-bold">Berhasil!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Kotak Form Hijau (Diperkecil & Dirapatkan) --}}
        <div class="mb-1 bg-emerald-50 border border-emerald-300 rounded-lg py-1 px-1">
            <form action="{{ route('lembaga.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-center justify-between gap-2">
                @csrf
                <div class="w-full sm:w-auto">
                    <h4 class="font-bold italic text-emerald-600 text-sm">* Import Data Lembaga via Excel. Pastikan format sesuai template.</h4>

                </div>
                <div class="flex items-center space-x-2 w-full sm:w-auto justify-end">

                    <input type="file" name="file" accept=".xlsx, .xls" required class="block w-full text-xs text-black-500 file:mr-2 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-bold file:bg-white file:text-emerald-700 file:border file:border-emerald-300 hover:file:bg-emerald-100 cursor-pointer transition">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-4 rounded text-xs transition shadow-sm whitespace-nowrap">
                        Impor
                    </button>
                </div>
            </form>
        </div>



        {{-- =========================== --}}
        {{-- 3. TABEL DATA (FULL COLUMN) --}}
        {{-- =========================== --}}
        <div id="lembaga-results-wrapper" class="transition-opacity duration-150">
        <div class="border border-gray-400 bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-xs border-collapse min-w-[1200px]"> {{-- Min width agar bisa scroll horizontal --}}
                    <thead>
                        <tr class="bg-gray-100 text-black-800 uppercase text-[10px] tracking-wider font-bold h-10 border-b border-gray-400">
                            <th class="border-r border-gray-400 w-10 text-center sticky left-0 bg-gray-100 z-10">No</th>

                            <th class="border-r border-gray-400 px-3 text-center w-48 sticky left-10 bg-gray-100 z-10">Identitas Lembaga</th>
                            
                            <th class="border-r border-gray-400 px-2 text-center w-24">Jenis lembaga</th>
                            
                            <th class="border-r border-gray-400 px-3 text-center w-32">Alamat lembaga</th>
                            <th class="border border-gray-400 px-1 py-2 text-center w-24">Dokumentasi lembaga</th>
                            <th class="border-r border-gray-400 px-2 text-center w-16">Jumlah Santri</th>
                            <th class="border-r border-gray-400 px-3 text-center w-32">Jumlah Guru</th>
                            <th class="border-r border-gray-400 px-3 text-center w-32">Status Insentif</th>
                            
                            {{-- KOLOM LEGALITAS --}}
                            <th class="border-r border-gray-400 px-3 text-center w-32 bg-teal-50">IJOP ASLI (format pdf)</th>
                            <th class="border-r border-gray-400 px-3 text-center w-32 bg-teal-50">Suket Domisili (Opsional)</th>
                            <th class="border-r border-gray-400 px-3 text-center w-36 bg-purple-50">SPTJM dan SK AKTIF MENGAJAR</th>
                            <th class="border-r border-gray-400 px-3 text-center w-32 bg-emerald-50">Data Santri/Murid (format excel)</th>
                            
                            <th class="border-l border-gray-400 px-1.5 text-center w-24 sticky right-0 bg-gray-100 z-10">
                                @if(Auth::user()->role == 'admin')
                                    {{-- Mode Normal Header --}}
                                    <div id="lembaga-aksi-normal" class="flex flex-col items-center justify-center gap-1 py-1">
                                        <span>Aksi</span>
                                        <button type="button" onclick="enterLembagaBulkMode()" title="Mode Hapus Banyak"
                                            class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded border border-red-300 bg-red-50 text-red-600 hover:bg-red-100 transition text-[10px] font-bold normal-case">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                            <span>PILIH</span>
                                        </button>
                                    </div>
                                    {{-- Mode Bulk Header (selalu 2 kontrol: Semua + Batal saat 0, atau Semua + Hapus saat >= 1) --}}
                                    <div id="lembaga-aksi-bulk" class="hidden flex flex-col items-center justify-center gap-1 py-1">
                                        <label class="inline-flex items-center gap-1 cursor-pointer text-[10px] font-bold text-gray-700 normal-case" title="Pilih semua di halaman ini">
                                            <input type="checkbox" id="select-all-lembaga" class="w-3.5 h-3.5 rounded border-gray-400 text-red-600 focus:ring-red-500 cursor-pointer">
                                            <span>SEMUA</span>
                                        </label>
                                        <button type="button" id="btn-lembaga-bulk-delete" onclick="submitLembagaBulkDelete()"
                                            class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded border border-red-600 bg-red-600 text-white hover:bg-red-700 cursor-pointer transition text-[10px] font-bold normal-case shadow-xs">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            <span id="lembaga-bulk-count">0</span>
                                        </button>
                                        <button type="button" id="btn-lembaga-bulk-cancel" onclick="exitLembagaBulkMode()" title="Batal pilih banyak"
                                            class="px-2 py-0.5 rounded border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 transition text-[10px] font-bold normal-case">
                                            BATAL
                                        </button>
                                    </div>
                                @else
                                    Aksi
                                @endif
                            </th>
                        </tr>
                    </thead>
                    
                    {{-- Ubah warna horizontal line (divide) agar setara dengan vertical line (gray-400) --}}
                    <tbody class="text-black-900 text-[11px] divide-y divide-gray-600">
                        @forelse($lembagas as $index => $lembaga)
                            <tr class="hover:bg-yellow-50 transition duration-75 h-16 align-top">
                                
                                {{-- 1. NO --}}
                                <td class="border-r border-gray-400 text-center font-medium bg-gray-50 py-1 sticky left-0 z-10">{{ $lembagas->firstItem() + $index }}</td>
                                


                                {{-- 2. IDENTITAS --}}
                                <td class="border-r border-gray-400 px-0.5 py-0.5 sticky left-10 bg-white z-10 hover:bg-yellow-50">
                                    <div class="font-bold text-sm text-black-800 uppercase mb-0.5 leading-tight flex items-center gap-2">
                                        {{ $lembaga->nama_lembaga }}                                       
                                    </div>
                                    <div class="text-[10px] text-black-500 leading-tight">
                                        <div class="mb-0.5 text-[11px] font-semibold"><span class="font-semibold text-[11px]">Kepala :</span> {{ $lembaga->kepala_lembaga ?? '-' }}</div>
                                        <div class="mb-0.5 text-[11px] font-semibold">No.Hp : {{ $lembaga->no_telp ?? '-' }}</div>
                                    </div>

                                    {{-- [BARU] BADGE INDIKATOR STATUS BERKAS LEMBAGA --}}
                                    <div class="mt-1.5 flex flex-wrap gap-1">
                                        @if($lembaga->status_berkas == 'bermasalah')
                                            <span class="inline-flex items-center bg-orange-50 text-orange-700 text-[10px] font-bold px-1 py-0.5 rounded border border-orange-200 tracking-wide">
                                                File Belum Lengkap
                                            </span>
                                        @elseif($lembaga->status_berkas == 'pending')
                                            <span class="inline-flex items-center bg-blue-50 text-blue-700 text-[10px] font-bold px-1 py-0.5 rounded border border-blue-200 tracking-wide">
                                                Sedang Diverifikasi
                                            </span>
                                        @endif
                                    </div>




                                   
                                </td>




                                {{-- 3. JENIS --}}
                                <td class="border-r border-gray-400 text-center px-1 py-1">
                                    @php
                                        $j = $lembaga->jenis_lembaga;
                                        $color = match($j) {
                                            'TPQ' => 'bg-green-100 text-green-800 border-green-200',
                                            'MADIN' => 'bg-blue-100 text-blue-800 border-blue-200',
                                            'PONPES' => 'bg-purple-100 text-purple-800 border-purple-200',
                                            default => 'bg-gray-100 text-black-800'
                                        };
                                    @endphp
                                    <div class="px-2 py-1 rounded text-[10px] font-bold mb-1 border {{ $color }}">{{ $j }}</div>
                                    <div class="text-[9px] border border-gray-400 rounded px-1">{{ $lembaga->ormas ?? '-' }}</div>
                                    
                                </td>

                                {{-- 4. LOKASI --}}
                                <td class="border-r border-gray-400 px-1 py-1">
                                    <div class="font-semibold text-[12px] mb-0.5">{{ $lembaga->desa->nama_desa ?? '-' }}</div>
                                    <div class="text-black-500 text-[12px] mb-1 border-b border-gray-400 pb-0 font-semibold">KEC. {{ $lembaga->kecamatan->nama_kecamatan ?? '-' }}</div>
                                    
                                    {{-- Badge Status & Indikator Google Maps (Posisi Atas-Bawah) --}}
                                    <div class="flex flex-col gap-1 w-full mt-1">
                                        
                                        {{-- 2. Tombol Google Maps (Bawah) --}}
                                        @if(!empty($lembaga->link_gmaps) && $lembaga->link_gmaps !== '-')
                                            @php
                                                $urlMaps = str_starts_with($lembaga->link_gmaps, 'http') 
                                                    ? $lembaga->link_gmaps 
                                                    : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($lembaga->link_gmaps);
                                            @endphp
                                            {{-- Status: MENYALA TERANG (Bisa diklik) --}}
                                            <a href="{{ $urlMaps }}" target="_blank" title="Buka Titik Lokasi Google Maps" class="flex items-center justify-center gap-1 w-full py-0.5 rounded text-[9px] font-bold bg-blue-600 text-white border border-blue-700 hover:bg-blue-700 transition shadow-sm">
                                                📍 Lokasi Maps
                                            </a>
                                        @else
                                            {{-- Status: MEMUDAR / MATI (Belum diisi) --}}
                                            <span title="Titik koordinat / link Google Maps belum diisi" class="flex items-center justify-center gap-1 w-full py-0.5 rounded text-[9px] font-bold bg-gray-100 text-gray-400 border border-gray-300 opacity-60 cursor-not-allowed">
                                                📍 Belum Ada Maps
                                            </span>
                                        @endif


                                        {{-- Badge Status Operasional (Atas) --}}
                                        <span class="text-[9px] px-1 py-0.5 rounded font-bold tracking-wider w-full text-center border {{ strtoupper($lembaga->status) == 'AKTIF' ? 'bg-green-50 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                            {{ $lembaga->status ?? 'AKTIF' }}
                                        </span>
                                    </div>
                                </td>


                                {{-- 📸 [BARU] ICON GRID MINI INTERAKTIF DENGAN POP-UP MODAL --}}
                                <td class="border border-gray-400 px-1 py-1 text-center align-top bg-gray-50">
                                    <div class="grid grid-cols-2 gap-1 w-12 mx-auto">
                                        {{-- 1. Profil Lembaga --}}
                                        @if($lembaga->foto_lembaga)
                                            <button onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_lembaga) }}', 'A. Foto Profil Lembaga')" title="Lihat Profil Lembaga" class="bg-blue-100 text-blue-700 border border-blue-300 p-0.5 rounded hover:bg-blue-600 hover:text-white transition text-[10px]">📸</button>
                                        @else
                                            <span title="Kosong" class="bg-gray-100 text-black-300 border border-gray-400 p-0.5 rounded text-[10px] cursor-not-allowed">📸</span>
                                        @endif

                                        {{-- 2. Nambor --}}
                                        @if($lembaga->foto_nambor)
                                            <button onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_nambor) }}', 'B. Papan Nama / Nambor')" title="Lihat Papan Nama" class="bg-indigo-100 text-indigo-700 border border-indigo-300 p-0.5 rounded hover:bg-indigo-600 hover:text-white transition text-[10px]">🏷️</button>
                                        @else
                                            <span title="Kosong" class="bg-gray-100 text-black-300 border border-gray-400 p-0.5 rounded text-[10px] cursor-not-allowed">🏷️</span>
                                        @endif

                                        {{-- 3. Gedung Bangunan --}}
                                        @if($lembaga->foto_bangunan)
                                            <button onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_bangunan) }}', 'C. Gedung Bangunan')" title="Lihat Bangunan" class="bg-amber-100 text-amber-700 border border-amber-300 p-0.5 rounded hover:bg-amber-600 hover:text-white transition text-[10px]">🏢</button>
                                        @else
                                            <span title="Kosong" class="bg-gray-100 text-black-300 border border-gray-400 p-0.5 rounded text-[10px] cursor-not-allowed">🏢</span>
                                        @endif

                                        {{-- 4. KBM --}}
                                        @if($lembaga->foto_kbm)
                                            <button onclick="bukaModalGambar('{{ asset('dokumen/' . $lembaga->foto_kbm) }}', 'D. Kegiatan Belajar (KBM)')" title="Lihat KBM" class="bg-green-100 text-green-700 border border-green-300 p-0.5 rounded hover:bg-green-600 hover:text-white transition text-[10px]">👥</button>
                                        @else
                                            <span title="Kosong" class="bg-gray-100 text-black-300 border border-gray-400 p-0.5 rounded text-[10px] cursor-not-allowed">👥</span>
                                        @endif
                                    </div>
                                </td>




                                {{-- 5. SANTRI (TOTAL + RINCIAN L/P) --}}
                                <td class="border-r border-gray-400 px-1 py-1 text-center align-top">
                                    @php
                                        // Ambil data aktual riil dari database (baik input manual maupun dari Excel)
                                        $santriL = (int)($lembaga->jumlah_santri_l ?? 0);
                                        $santriP = (int)($lembaga->jumlah_santri_p ?? 0);
                                        $totalSantri = ($santriL + $santriP > 0) ? ($santriL + $santriP) : (int)($lembaga->jumlah_santri ?? 0);
                                    @endphp

                                    {{-- Angka Total Santri --}}
                                    <div class="font-black text-blue-600 text-base leading-none mb-1">
                                        {{ $totalSantri }}
                                    </div>

                                    {{-- Keterangan Gender L & P di bawahnya --}}
                                    <div class="flex flex-col gap-0.5 text-[9px] font-bold border-t border-gray-300 pt-1 leading-tight">
                                        <span class="text-blue-700 bg-blue-50 border border-blue-200 rounded px-1">L : {{ $santriL }}</span>
                                        <span class="text-rose-700 bg-rose-50 border border-rose-200 rounded px-1">P : {{ $santriP }}</span>
                                    </div>
                                </td>

                                {{-- LOGIKA PENGHITUNGAN REAL-TIME DARI RELASI (SINKRONISASI ABSOLUT) --}}
                                @php
                                    $gurus = $lembaga->gurus ?? collect(); 

                                    $total_guru = $gurus->count();
                                    
                                    // 1. Hitung PNS murni
                                    $pns = $gurus->where('status_kepegawaian', 'PNS')->count();
                                    
                                    // 2. Hitung PPPK (Gabungkan PPPK biasa dan PPPK Paruh Waktu)
                                    $pppk = $gurus->filter(function($g) {
                                        $status = strtoupper($g->status_kepegawaian);
                                        return $status === 'PPPK' || $status === 'PPPK PARUH WAKTU';
                                    })->count();
                                    
                                    // 3. Logika Sesuai Kriteria (Guru Berhak)
                                    // Syarat: BUKAN PNS, BUKAN PPPK/PPPK Paruh Waktu, dan BUKAN Inpassing
                                    $kumpulan_sesuai_kriteria = $gurus->filter(function($g) {
                                        $statusPegawai = strtoupper($g->status_kepegawaian);
                                        $statusSertifikasi = strtoupper($g->status_sertifikasi);
                                        
                                        $isTidakBerhak = in_array($statusPegawai, ['PNS', 'PPPK', 'PPPK PARUH WAKTU']) || $statusSertifikasi === 'INPASSING';
                                        return !$isTidakBerhak;
                                    });
                                    
                                    $sesuai_kriteria = $kumpulan_sesuai_kriteria->count();
                                    
                                    // 4. Sinkronisasi Kuota Mutlak (Seperti permintaan Notepad)
                                    $diajukan = $kumpulan_sesuai_kriteria->where('penerima_insentif', 1)->count();
                                    $tidak_diajukan = $sesuai_kriteria - $diajukan; // RUMUS ABSOLUT: Sisa dari Sesuai Kriteria
                                @endphp

                                {{-- 6. GURU --}}
                                <td class="border-r border-gray-400 px-1 py-0">
                                    <div class="flex justify-between font-bold text-blue-700 border-b border-gray-400 mb-1">
                                        <span>TOTAL :</span> <span>{{ $total_guru }}</span>
                                    </div>
                                    <div class="flex justify-between text-black-500 font-semibold text-[10px]">
                                        <span>PNS :</span> <span class="font-bold">{{ $pns }}</span>
                                    </div>
                                    <div class="flex justify-between text-black-500 font-semibold text-[10px]">
                                        <span>PPPK :</span> <span class="font-bold">{{ $pppk }}</span>
                                    </div>
                                    <div class="flex justify-between text-black-500 font-semibold text-[10px]">
                                        <span>Sesuai Kriteria :</span> <span class="font-bold">{{ $sesuai_kriteria }}</span>
                                    </div>
                                </td>

                                {{-- 7. INSENTIF --}}
                                <td class="border-r border-gray-400 px-1 text-[10px]">
                                    <div class="flex flex-col gap-1">
                                        <div class="text-green-600 font-semibold text-[10px]">Diajukan : <b>{{ $diajukan }}</b></div>
                                        <div class="text-red-500 font-semibold text-[10px]">Tidak Diajukan : <b>{{ $tidak_diajukan }}</b></div>
                                    </div>

                                    {{-- Keterangan --}}
                                    @if($lembaga->keterangan)
                                        <div class="text-[10px] text-black-400 mt-1 italic leading-tight border-t border-gray-400 pt-1 font-semibold">Ket : {{ \Illuminate\Support\Str::limit($lembaga->keterangan, 40) }}</div>
                                    @endif
                                </td>



                                {{-- 8. LEGALITAS IJOP (MURNI + DETEKSI EXPIRED OTOMATIS) --}}
                                <td class="border-r border-gray-400 py-1 text-center align-top bg-blue-50/30">
                                    <div class="flex flex-col items-center gap-1">
                                        @if($lembaga->file_ijop)
                                            <button onclick="bukaModalPdf('{{ asset('dokumen/' . $lembaga->file_ijop) }}', 'IJOP - {{ addslashes($lembaga->nama_lembaga) }}')" class="flex items-center gap-1 text-green-600 text-[10px] font-bold bg-green-50 px-2 py-1 rounded border border-green-300 hover:bg-green-600 hover:text-white transition shadow-sm" title="Lihat IJOP">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg> Cek File
                                            </button>
                                        @else
                                            <div class="flex items-center gap-1 text-red-500 text-[10px] font-bold bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg> Kosong
                                            </div>
                                        @endif
                                        @php
                                            $badgeIjop = match($lembaga->status_ijop) {
                                                'Disetujui' => 'text-green-700 bg-green-100', 'Ditolak' => 'text-red-700 bg-red-100', default => 'text-yellow-700 bg-yellow-100'
                                            };
                                            
                                            // 1. Ambil Tanggal Terbit
                                            $tglTerbit = $lembaga->masa_berlaku_ijop ? \Carbon\Carbon::parse($lembaga->masa_berlaku_ijop) : null;
                                            
                                            // 2. Hitung Tanggal Expired (Tanggal Terbit + 5 Tahun)
                                            $tglExpired = $tglTerbit ? (clone $tglTerbit)->addYears(5) : null;
                                            
                                            // 3. Cek apakah tanggal expired (+5 tahun) sudah lewat dari hari ini
                                            $isExpired = $tglExpired ? $tglExpired->isPast() : false;
                                        @endphp
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $badgeIjop }}">{{ $lembaga->status_ijop ?? 'Pending' }}</span>
                                        <div class="mt-1 pt-1 border-t border-blue-100 text-[8px] text-black-500 leading-tight w-full">
                                            <div class="text-[10px] font-semibold">
                                                Berlaku sampai: 
                                                @if($tglExpired)
                                                    @if($isExpired)
                                                        <span class="font-bold text-red-600 bg-red-50 px-1 rounded border border-red-200 block mt-0.5">
                                                            {{ $tglExpired->format('d/m/Y') }} (Expired)
                                                        </span>
                                                    @else
                                                        <span class="font-bold text-black-600">
                                                            {{ $tglExpired->format('d/m/Y') }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="font-bold text-black-600">-</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                {{-- 8B. LEGALITAS SKD SEMENTARA [BARU] --}}
                                <td class="border-r border-gray-400 py-1 text-center align-top bg-teal-50/30">
                                    <div class="flex flex-col items-center gap-1">
                                        @if($lembaga->file_skd)
                                            <button onclick="bukaModalPdf('{{ asset('dokumen/' . $lembaga->file_skd) }}', 'SKD - {{ addslashes($lembaga->nama_lembaga) }}')" class="flex items-center gap-1 text-green-600 text-[10px] font-bold bg-green-50 px-2 py-1 rounded border border-green-300 hover:bg-green-600 hover:text-white transition shadow-sm" title="Lihat SKD">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg> Cek File
                                            </button>
                                        @else
                                            <div class="flex items-center gap-1 text-red-500 text-[10px] font-bold bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg> Kosong
                                            </div>
                                        @endif
                                        @php
                                            $badgeSkd = match($lembaga->status_skd) {
                                                'Disetujui' => 'text-green-700 bg-green-100', 'Ditolak' => 'text-red-700 bg-red-100', default => 'text-yellow-700 bg-yellow-100'
                                            };
                                        @endphp
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $badgeSkd }}">{{ $lembaga->status_skd ?? 'Pending' }}</span>
                                    </div>
                                </td>

                                {{-- 9. LEGALITAS GABUNGAN: SPTJM & SK AKTIF MENGAJAR (PDF) --}}
                                <td class="border-r border-gray-400 py-1 text-center align-top bg-purple-50/30">
                                    <div class="flex flex-col items-center gap-1">
                                        @if($lembaga->file_super)
                                            <button onclick="bukaModalPdf('{{ asset('dokumen/' . $lembaga->file_super) }}', 'SPTJM & SKAM - {{ addslashes($lembaga->nama_lembaga) }}')" class="flex items-center gap-1 text-purple-700 text-[10px] font-bold bg-purple-50 px-2 py-1 rounded border border-purple-300 hover:bg-purple-600 hover:text-white transition shadow-sm" title="Lihat SPTJM & SKAM">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg> Cek File
                                            </button>
                                        @else
                                            <div class="flex items-center gap-1 text-red-500 text-[10px] font-bold bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg> Kosong
                                            </div>
                                        @endif
                                        @php
                                            $badgeSuper = match($lembaga->status_super) {
                                                'Disetujui' => 'text-green-700 bg-green-100', 'Ditolak' => 'text-red-700 bg-red-100', default => 'text-yellow-700 bg-yellow-100'
                                            };
                                        @endphp
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $badgeSuper }}">{{ $lembaga->status_super ?? 'Pending' }}</span>
                                    </div>
                                </td>

                                {{-- 10. BERKAS BARU: DATA SANTRI / MURID (EXCEL) --}}
                                <td class="border-r border-gray-400 py-1 text-center align-top bg-emerald-50/30">
                                    @php
                                        $cleanNamaLembaga = preg_replace('/[^A-Za-z0-9\-\s_]/', '', strtoupper($lembaga->nama_lembaga ?? ''));
                                        $jenisLembagaUp = strtoupper($lembaga->jenis_lembaga ?? '');
                                        $namaTampilFile = str_starts_with($cleanNamaLembaga, $jenisLembagaUp) ? $cleanNamaLembaga : trim("{$jenisLembagaUp} {$cleanNamaLembaga}");
                                    @endphp
                                    <div class="flex flex-col items-center gap-1">
                                        @if($lembaga->file_skam)
                                            <a href="{{ route('lembaga.download_santri', $lembaga->id) }}" data-filename="DATA SANTRI TERISI - {{ $namaTampilFile }}.xlsx" class="flex items-center gap-1 text-emerald-700 text-[10px] font-bold bg-emerald-50 px-2 py-1 rounded border border-emerald-300 hover:bg-emerald-600 hover:text-white transition shadow-sm" title="Unduh File Excel Santri Milik Lembaga Ini">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg> Unduh Excel
                                            </a>
                                        @else
                                            <div class="flex items-center gap-1 text-red-500 text-[10px] font-bold bg-red-50 px-1.5 py-0.5 rounded border border-red-200">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg> Kosong
                                            </div>
                                        @endif
                                        @php
                                            $badgeSkam = match($lembaga->status_skam) {
                                                'Disetujui' => 'text-green-700 bg-green-100', 'Ditolak' => 'text-red-700 bg-red-100', default => 'text-yellow-700 bg-yellow-100'
                                            };
                                        @endphp
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $badgeSkam }}">{{ $lembaga->status_skam ?? 'Pending' }}</span>

                                        {{-- Link Unduh Format Blangko Kosong --}}
                                        <a href="{{ route('lembaga.template_santri', ['lembaga_id' => $lembaga->id]) }}" data-filename="BLANGKO KOSONG SANTRI - {{ $namaTampilFile }}.xlsx" class="mt-0.5 inline-flex items-center gap-0.5 text-[8px] font-bold text-emerald-700 hover:text-emerald-900 underline hover:no-underline tracking-tighter" title="Unduh format master santri untuk {{ $lembaga->nama_lembaga }}">
                                            📥 Template Kosong
                                        </a>
                                    </div>
                                </td>



                                {{-- 10. AKSI (GRID 2x2) --}}
                                <td class="border-l border-gray-400 text-center p-1 align-top w-24 sticky right-0 bg-white z-10">
                                    <div class="grid grid-cols-2 gap-1 w-full max-w-[80px] mx-auto">
                                        
                                        {{-- 1. Tombol DETAIL (Mata) --}}
                                        <a href="{{ route('lembaga.show', $lembaga->id) }}" class="flex items-center justify-center p-1.5 bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition border border-blue-200" title="Lihat Detail">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>

                                        {{-- 2. Tombol VERIFIKASI (Dokumen/Centang) - HANYA ADMIN & VERIFIKATOR --}}
                                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'verifikator')
                                            <a href="{{ route('lembaga.verifikasi', $lembaga->id) }}" class="flex items-center justify-center p-1.5 bg-purple-100 text-purple-600 rounded hover:bg-purple-200 transition border border-purple-200" title="Verifikasi Dokumen">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </a>
                                        @endif

                                        {{-- 3. Tombol EDIT (Pensil) --}}
                                        <a href="{{ route('lembaga.edit', $lembaga->id) }}" class="flex items-center justify-center p-1.5 bg-yellow-100 text-yellow-600 rounded hover:bg-yellow-200 transition border border-yellow-200" title="Edit">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>

                                        {{-- 4. Tombol HAPUS (Sampah) / Checkbox Mode Pilih - HANYA ADMIN --}}
                                        @if(Auth::user()->role == 'admin')
                                            <form id="form-delete-lembaga-{{ $lembaga->id }}" action="{{ route('lembaga.destroy', $lembaga->id) }}" method="POST" class="w-full lembaga-single-delete">
                                                @csrf @method('DELETE')
                                                <button type="button" onclick="triggerStatusUpdate('Yakin hapus lembaga ini beserta dokumennya?', 'form-delete-lembaga-{{ $lembaga->id }}')" class="flex items-center justify-center w-full p-1.5 bg-red-100 text-red-600 rounded hover:bg-red-200 transition border border-red-200" title="Hapus">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                            <label class="lembaga-bulk-wrap hidden flex items-center justify-center w-full p-1 bg-red-50 border border-red-300 rounded cursor-pointer hover:bg-red-100 transition" title="Pilih untuk dihapus">
                                                <input type="checkbox" value="{{ $lembaga->id }}" class="lembaga-checkbox w-3.5 h-3.5 rounded border-red-400 text-red-600 focus:ring-red-500 cursor-pointer">
                                            </label>
                                        @endif
                                        
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="13" class="border border-gray-400 py-8 text-center text-black-400 bg-gray-50 font-bold">Data lembaga tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-4">{{ $lembagas->withQueryString()->links() }}</div>
        </div>
    </div>

    {{-- ========================================== --}}
    {{-- LIBRARY & SCRIPT UNTUK FILTER PINTAR       --}}
    {{-- ========================================== --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <style>
        /* CSS Tambahan Biar Select2 Cocok Sama Tailwind */
        .select2-container .select2-selection--single { height: 32px; border-color: #9ca3af; border-radius: 0.5rem; font-size: 0.875rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 34px; color: #374151; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 34px; }
    </style>

    <script>
        $(document).ready(function() {
            // 1. Aktifkan Fitur Ketik/Search di Dropdown
            $('.select2-filter').select2({
                width: '100%',
                placeholder: "- Pilih/Ketik -"
            });

            // 2. Logika Kunci Desa (Tampil sesuai Kecamatan)
            const allDesas = Array.from(document.querySelectorAll('#allDesasDataFilter div')).map(div => ({
                kecamatan_id: div.getAttribute('data-kecamatan-id'),
                id: div.getAttribute('data-id'),
                nama: div.getAttribute('data-nama')
            }));

            const oldDesa = "{{ request('filter_desa') }}";

            function updateDesaFilter() {
                const kecId = $('#filter_kecamatan').val();
                const desaSelect = $('#filter_desa');
                
                desaSelect.empty(); // Kosongkan desa

                if (kecId) {
                    desaSelect.append('<option value="">- Semua Desa -</option>');
                    const filteredDesas = allDesas.filter(d => d.kecamatan_id == kecId);
                    filteredDesas.forEach(d => {
                        const isSelected = (d.id == oldDesa) ? 'selected' : '';
                        desaSelect.append(`<option value="${d.id}" ${isSelected}>${d.nama}</option>`);
                    });
                } else {
                    // Jika belum pilih kecamatan, tampilkan semua desa
                    desaSelect.append('<option value="">- Semua Desa -</option>');
                    allDesas.forEach(d => {
                        const isSelected = (d.id == oldDesa) ? 'selected' : '';
                        desaSelect.append(`<option value="${d.id}" ${isSelected}>${d.nama}</option>`);
                    });
                }

                // Refresh tampilan Select2
                desaSelect.trigger('change.select2');
            }

            // Jalankan saat kecamatan diubah
            $('#filter_kecamatan').on('change', updateDesaFilter);
            
            // Jalankan saat pertama kali halaman dimuat
            updateDesaFilter();

            // 3. Live Search & Auto-Filter (tanpa perlu klik Cari)
            const filterForm = document.getElementById('lembaga-filter-form');
            const searchInput = filterForm ? filterForm.querySelector('input[name="search"]') : null;
            const resultsWrapper = document.getElementById('lembaga-results-wrapper');
            let lembagaDebounceTimer = null;
            let lembagaAbortController = null;

            async function runLembagaLiveFilter() {
                if (!filterForm || !resultsWrapper) return;

                if (lembagaAbortController) {
                    lembagaAbortController.abort();
                }
                lembagaAbortController = new AbortController();

                const params = new URLSearchParams(new FormData(filterForm));
                for (const [key, value] of Array.from(params.entries())) {
                    if (!value) params.delete(key);
                }

                const queryStr = params.toString();
                const targetUrl = filterForm.action + (queryStr ? '?' + queryStr : '');

                resultsWrapper.classList.add('opacity-60');

                try {
                    const response = await fetch(targetUrl, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        signal: lembagaAbortController.signal
                    });
                    if (!response.ok) return;

                    const html = await response.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    const newWrapper = doc.getElementById('lembaga-results-wrapper');
                    const newTotal = doc.getElementById('lembaga-total-count');
                    const currentTotal = document.getElementById('lembaga-total-count');
                    const exportLink = document.getElementById('lembaga-export-link');

                    if (newWrapper) {
                        resultsWrapper.innerHTML = newWrapper.innerHTML;
                    }
                    if (newTotal && currentTotal) {
                        currentTotal.textContent = newTotal.textContent;
                    }
                    if (exportLink) {
                        const baseExport = "{{ route('lembaga.export') }}";
                        exportLink.href = baseExport + (queryStr ? '?' + queryStr : '');
                    }

                    window.history.replaceState({}, '', targetUrl);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error('Live filter error:', err);
                    }
                } finally {
                    resultsWrapper.classList.remove('opacity-60');
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(lembagaDebounceTimer);
                    lembagaDebounceTimer = setTimeout(runLembagaLiveFilter, 350);
                });
            }

            if (filterForm) {
                $(filterForm).find('select').on('change', function() {
                    runLembagaLiveFilter();
                });

                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    clearTimeout(lembagaDebounceTimer);
                    runLembagaLiveFilter();
                });
            }
        });

        
    </script>

    {{-- ======================================================== --}}
    {{-- 🖼️ KOTAK POP-UP MODAL PREVIEW GAMBAR (TIDAK FULL SCREEN) --}}
    {{-- ======================================================== --}}
    <div id="modalGambar" class="fixed inset-0 z-[9999] bg-black bg-opacity-70 hidden flex justify-center items-center p-4 backdrop-blur-sm transition-opacity">
        <div class="relative bg-white rounded-xl shadow-2xl max-w-3xl w-full flex flex-col border border-gray-400 overflow-hidden transform scale-100">
            
            {{-- Header Pop-Up --}}
            <div class="flex justify-between items-center p-3 bg-gray-100 border-b border-gray-400">
                <h3 id="judulModalGambar" class="text-sm font-bold text-black-800 tracking-wide uppercase">Preview Gambar</h3>
                <button onclick="tutupModalGambar()" class="text-black-500 hover:text-red-600 font-black text-xl leading-none px-2 transition">&times;</button>
            </div>
            
            {{-- Area Gambar --}}
            <div class="p-4 flex justify-center items-center bg-gray-200">
                <img id="sumberModalGambar" src="" alt="Preview" class="max-w-full max-h-[70vh] object-contain rounded shadow-sm border border-gray-400">
            </div>
        </div>
    </div>

    {{-- Script Pembuka & Penutup Pop-Up --}}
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
        
        // =======================================================
        // [BARU POIN 6] JAVASCRIPT ANTI-LOMPAT (STAY ON PAGE)
        // =======================================================
        
        // 1. Simpan posisi scroll saat di-scroll
        window.addEventListener('scroll', function() {
            localStorage.setItem('scrollPositionLembaga', window.scrollY);
        });

        // 2. Kembalikan posisi scroll saat halaman selesai di-load (refresh)
        const savedScrollPosition = localStorage.getItem('scrollPositionLembaga');
        if (savedScrollPosition) {
            // Gunakan setTimeout kecil untuk memastikan DOM sudah ter-render sempurna
            setTimeout(() => {
                window.scrollTo({
                    top: parseInt(savedScrollPosition),
                    behavior: 'instant' // Langsung lompat tanpa animasi (smooth) agar tidak pusing
                });
            }, 100);
        }

        // 3. (Opsional/Jaga-jaga) Jika ada tombol yang di-klik dan melakukan submit/refresh,
        // paksa simpan posisi terakhir detik itu juga
        $('form').on('submit', function() {
            localStorage.setItem('scrollPositionLembaga', window.scrollY);
        });
    </script>

    {{-- ======================================================== --}}
    {{-- 📄 KOTAK POP-UP MODAL PREVIEW PDF (FULL SCREEN)          --}}
    {{-- ======================================================== --}}
    <div id="modalPdf" class="fixed inset-0 z-[9999] bg-black bg-opacity-75 hidden flex justify-center items-center p-4 backdrop-blur-sm transition-opacity">
        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col border border-gray-400 overflow-hidden">
            {{-- Header Pop-Up --}}
            <div class="flex justify-between items-center p-3 bg-gray-100 border-b border-gray-400">
                <h3 id="judulModalPdf" class="text-sm font-bold text-black-800 tracking-wide uppercase">Preview Dokumen</h3>
                <button onclick="tutupModalPdf()" class="text-black-500 hover:text-red-600 font-black text-xl leading-none px-2 transition">&times;</button>
            </div>
            {{-- Area PDF (Pake Iframe) --}}
            <div class="flex-grow bg-gray-200 w-full h-full">
                <iframe id="sumberModalPdf" src="" class="w-full h-full border-none"></iframe>
            </div>
        </div>
    </div>

    <script>
        // Logika Buka/Tutup Modal PDF
        function bukaModalPdf(urlPdf, judul) {
            document.getElementById('sumberModalPdf').src = urlPdf;
            document.getElementById('judulModalPdf').innerText = judul;
            document.getElementById('modalPdf').classList.remove('hidden');
        }
        function tutupModalPdf() {
            document.getElementById('modalPdf').classList.add('hidden');
            document.getElementById('sumberModalPdf').src = ""; // Clear memori iframe
        }
    </script>

    {{-- ================================================================= --}}
    {{-- 🧩 [MODAL & SCRIPT] CUSTOM CONFIRM UNTUK TOMBOL AKSI              --}}
    {{-- ================================================================= --}}
    
    <div id="custom-confirm-modal" class="hidden fixed inset-0 z-[9999] flex items-center justify-center bg-black/50 backdrop-blur-sm px-4">
        <div class="bg-white rounded-md border border-gray-400 shadow-xl w-full max-w-sm p-4 transform scale-95 transition-transform duration-200">
            <div class="flex items-center gap-2 mb-3 pb-1 border-b border-gray-600">
                <span class="flex items-center justify-center w-5 h-5 rounded-full border border-gray-800 text-[10px] font-bold text-gray-800">?</span>
                <span class="block text-xs font-bold text-black-800 uppercase">Konfirmasi Tindakan</span>
            </div>
            <p id="custom-confirm-message" class="text-xs font-bold text-gray-700 mb-5"></p>
            <div class="flex justify-end gap-2">
                <button id="custom-confirm-cancel" type="button" class="px-3 py-1 h-[32px] border border-gray-400 rounded-md text-[10px] font-bold text-gray-600 hover:bg-gray-100 uppercase transition">Batal</button>
                <button id="custom-confirm-ok" type="button" class="px-3 py-1 h-[32px] border border-green-600 bg-green-600 rounded-md text-[10px] font-bold text-white hover:bg-green-700 uppercase shadow-sm transition">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>

    <script>
        // 1. Fungsi Inti untuk Membangun & Menampilkan Modal
        function showConfirmDialog(message, onConfirmCallback) {
            const modal = document.getElementById('custom-confirm-modal');
            const msgEl = document.getElementById('custom-confirm-message');
            const btnCancel = document.getElementById('custom-confirm-cancel');
            const btnOk = document.getElementById('custom-confirm-ok');

            // Set pesan teks secara dinamis
            msgEl.textContent = message;

            // Tampilkan modal
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.firstElementChild.classList.replace('scale-95', 'scale-100');
            }, 10);

            // Fungsi untuk menutup modal
            const closeModal = () => {
                modal.firstElementChild.classList.replace('scale-100', 'scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 150);
                
                // Hapus event listener agar tidak menumpuk
                btnCancel.removeEventListener('click', handleCancel);
                btnOk.removeEventListener('click', handleOk);
            };

            const handleCancel = () => closeModal();
            const handleOk = () => {
                closeModal();
                if (typeof onConfirmCallback === 'function') {
                    onConfirmCallback(); // Eksekusi submit form
                }
            };

            btnCancel.addEventListener('click', handleCancel);
            btnOk.addEventListener('click', handleOk);
        }

        // 2. Fungsi Pemicu (Trigger) yang dipanggil oleh Tombol HTML
        function triggerStatusUpdate(pesan, formId) {
            showConfirmDialog(pesan, function() {
                const formToSubmit = document.getElementById(formId);
                if(formToSubmit) {
                    formToSubmit.submit();
                } else {
                    console.error("Gagal: Form dengan ID '" + formId + "' tidak ditemukan.");
                }
            });
        }
    </script>

    @if(Auth::user()->role == 'admin')
        <form id="form-lembaga-bulk-delete" action="{{ route('lembaga.bulk_destroy') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
            <div id="lembaga-bulk-inputs"></div>
        </form>

        <script>
            function syncLembagaBulkState() {
                const selectAll = document.getElementById('select-all-lembaga');
                const checkboxes = document.querySelectorAll('.lembaga-checkbox');
                const checked = document.querySelectorAll('.lembaga-checkbox:checked');
                const btnBulk = document.getElementById('btn-lembaga-bulk-delete');
                const btnCancel = document.getElementById('btn-lembaga-bulk-cancel');
                const countBadge = document.getElementById('lembaga-bulk-count');
                const total = checked.length;

                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && total === checkboxes.length;
                    selectAll.indeterminate = total > 0 && total < checkboxes.length;
                }

                if (!btnBulk || !btnCancel || !countBadge) return;

                countBadge.textContent = total;
                if (total > 0) {
                    btnBulk.classList.remove('hidden');
                    btnBulk.title = `Hapus ${total} lembaga terpilih`;
                    btnCancel.classList.add('hidden');
                } else {
                    btnBulk.classList.add('hidden');
                    btnCancel.classList.remove('hidden');
                }
            }

            function enterLembagaBulkMode() {
                document.getElementById('lembaga-aksi-normal')?.classList.add('hidden');
                document.getElementById('lembaga-aksi-bulk')?.classList.remove('hidden');
                document.querySelectorAll('.lembaga-single-delete').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('.lembaga-bulk-wrap').forEach(el => el.classList.remove('hidden'));
                syncLembagaBulkState();
            }

            function exitLembagaBulkMode() {
                document.getElementById('lembaga-aksi-bulk')?.classList.add('hidden');
                document.getElementById('lembaga-aksi-normal')?.classList.remove('hidden');
                document.querySelectorAll('.lembaga-bulk-wrap').forEach(el => el.classList.add('hidden'));
                document.querySelectorAll('.lembaga-single-delete').forEach(el => el.classList.remove('hidden'));
                document.querySelectorAll('.lembaga-checkbox').forEach(cb => cb.checked = false);
                syncLembagaBulkState();
            }

            document.addEventListener('DOMContentLoaded', function () {
                const wrapper = document.getElementById('lembaga-results-wrapper');
                if (!wrapper) return;

                wrapper.addEventListener('change', function (e) {
                    if (e.target && e.target.id === 'select-all-lembaga') {
                        document.querySelectorAll('.lembaga-checkbox').forEach(cb => cb.checked = e.target.checked);
                        syncLembagaBulkState();
                    } else if (e.target && e.target.classList.contains('lembaga-checkbox')) {
                        syncLembagaBulkState();
                    }
                });
            });

            function submitLembagaBulkDelete() {
                const checked = Array.from(document.querySelectorAll('.lembaga-checkbox:checked'));
                if (checked.length === 0) return;

                showConfirmDialog(
                    `Yakin ingin menghapus ${checked.length} data lembaga terpilih beserta seluruh dokumen & fotonya?`,
                    function () {
                        const container = document.getElementById('lembaga-bulk-inputs');
                        container.innerHTML = '';
                        checked.forEach(cb => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'ids[]';
                            input.value = cb.value;
                            container.appendChild(input);
                        });
                        document.getElementById('form-lembaga-bulk-delete').submit();
                    }
                );
            }
        </script>
    @endif



</x-app-layout>