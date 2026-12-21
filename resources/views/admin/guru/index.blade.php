<x-app-layout>
    {{-- CONTAINER UTAMA --}}
    <div class="py-1 px-1 w-full"> 
        {{-- ============================================================ --}}
        {{-- 📊 [BARU - FASE 2] DASHBOARD TRANSPARAN INDIKATOR KUOTA KORCAM --}}
        {{-- ============================================================ --}}
        @if(Auth::user()->role == 'korcam' && isset($filterType) && $filterType == 'INSENTIF' && isset($kuotaSistem))
            <div class="mb-1 grid grid-cols-1 sm:grid-cols-5 gap-1">
                
                {{-- KOTAK 1: BIRU --}}
                {{-- Ganti p-4 menjadi px-4 py-2 (atau py-1 kalau mau lebih mepet lagi) --}}
                <div class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow-sm flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider leading-tight w-2/3">Kuota Insentif</p>
                    <h4 class="text-4xl font-black leading-none">{{ $kuotaSistem['total'] }}</h4>
                </div>

                {{-- KOTAK 2: HIJAU --}}
                <div class="bg-emerald-600 text-white px-4 py-2 rounded-lg shadow-sm flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider leading-tight w-2/3">Kuota Terpakai</p>
                    <h4 id="kuota-terpakai" class="text-4xl font-black leading-none">{{ $kuotaSistem['terpakai'] }}</h4>
                </div>

                {{-- KOTAK 3: MERAH --}}
                <div class="bg-red-500 text-white px-4 py-2 rounded-lg shadow-sm flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-wider leading-tight w-2/3">Sisa Kuota</p>
                    <h4 id="kuota-sisa" class="text-5xl font-black leading-none">{{ $kuotaSistem['sisa'] }}</h4>
                </div>
                
            </div>
        @endif
        



        {{-- ============================================== --}}
        {{-- 1. HEADER & CONTROL BAR (SATU KOTAK KOMPAK)    --}}
        {{-- ============================================== --}}
        <div class="mb-1 bg-white p-1 rounded-lg border border-gray-600 shadow-sm">
            <form id="guru-filter-form" action="{{ url()->current() }}" method="GET"> 
                
                {{-- BARIS 1: Judul Sejajar & Tombol Aksi --}}
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end mb-0 pb-0 border-b border-gray-200">
                    
                    {{-- Judul & Total (Diubah jadi sejajar pakai Flexbox) --}}
                    <div class="flex flex-wrap items-end gap-1 mb-0 lg:mb-0">
                        <h2 class="text-xl font-bold text-gray-800 uppercase tracking-tight leading-none">
                            {{ $title ?? 'Data Guru' }}
                        </h2>
                        <p class="text-xl text-gray-800 font-bold leading-none mb-0">
                            TOTAL : <span id="guru-total-count" class="font-bold text-gray-700">{{ $gurus->total() }}</span> GURU
                        </p>
                    </div>

                    @php
                        $createType = (isset($filterType) && ($filterType == 'ALL' || $filterType == 'INSENTIF')) ? 'MADIN' : ($filterType ?? 'MADIN');
                    @endphp
                    
                    {{-- Tombol Export & Tambah --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <a id="guru-export-link" href="{{ route('guru.export', request()->all() + ['type' => $filterType ?? 'ALL']) }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-md text-sm font-bold shadow-sm gap-1 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Download Excel
                        </a>
                        
                        {{-- Logika untuk menyembunyikan tombol di menu ALL dan INSENTIF --}}
                        @if(!in_array($filterType ?? '', ['ALL', 'INSENTIF']))
                            <a href="{{ route('guru.create', ['type' => $createType ?? 'MADIN']) }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-md text-sm font-bold shadow-sm gap-1 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Tambah Guru
                            </a>
                        @endif
                    </div>



                </div>

                {{-- BARIS 2: Jajaran Filter (Grid 7 Kolom Lurus 1 Baris) --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-7 gap-1 items-end">
                    
                    {{-- 1. Search --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Cari Nama / NIK</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau NIK..." 
                               class="w-full border border-gray-600 rounded-md px-2 py-1 text-sm focus:outline-none focus:border-blue-500 h-[32px]">
                    </div>

                    {{-- 2. Filter Kecamatan --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Kecamatan</label>
                        <select name="filter_kecamatan" id="filter_kecamatan" class="select2-filter w-full border border-gray-600 rounded-md px-1 py-1 text-sm focus:outline-none focus:border-blue-500 h-[36px]">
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
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Desa</label>
                        <select name="filter_desa" id="filter_desa" class="select2-filter w-full border border-gray-600 rounded-md px-1 py-1 text-sm focus:outline-none focus:border-blue-500 h-[36px]">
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

                    {{-- 4. Filter Lembaga --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Lembaga</label>
                        <select name="filter_lembaga" class="select2-filter w-full border border-gray-600 rounded-md px-1 py-1 text-sm focus:outline-none focus:border-blue-500 h-[36px]">
                            <option value="">- Semua Lembaga -</option>
                            @if(isset($list_lembaga))
                                @foreach($list_lembaga as $l)
                                    <option value="{{ $l->id }}" {{ request('filter_lembaga') == $l->id ? 'selected' : '' }}>
                                        {{ $l->nama_lembaga }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    {{-- 5. Filter Berkas --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Status Berkas</label>
                        <select name="filter_berkas" class="bg-gray-50 border border-gray-600 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full h-[32px] px-1 py-1">
                            <option value="">- Semua Status -</option>
                            <option value="kosong" {{ request('filter_berkas') == 'kosong' ? 'selected' : '' }}>📄 Kosong</option>
                            <option value="pending" {{ request('filter_berkas') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="ditolak" {{ request('filter_berkas') == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                            <option value="disetujui" {{ request('filter_berkas') == 'disetujui' ? 'selected' : '' }}>✅ Disetujui</option>
                        </select>
                    </div>

                    {{-- 6. Filter Insentif --}}
                    <div class="w-full">
                        <label class="text-[10px] font-bold text-gray-600 uppercase tracking-wider ml-1">Status Insentif</label>
                        <select name="filter_insentif" class="bg-gray-50 border border-gray-600 text-gray-900 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full h-[32px] px-1 py-1">
                            <option value="">- Semua -</option>
                            <option value="1" {{ request('filter_insentif') == '1' ? 'selected' : '' }}>✅ Diajukan</option>
                            <option value="0" {{ request('filter_insentif') == '0' ? 'selected' : '' }}>❌ Tidak Diajukan</option>
                        </select>
                    </div>

                    {{-- 7. Tombol Aksi (Cari & Reset) --}}
                    <div class="w-full flex gap-1 h-[32px]">
                        <button type="submit" class="flex-1 bg-blue-600 text-white rounded text-xs font-bold hover:bg-blue-700 flex items-center justify-center gap-1 shadow-sm transition">Cari</button>
                        <a href="{{ url()->current() }}" class="flex-1 bg-red-50 text-red-600 border border-red-200 rounded text-xs font-bold hover:bg-red-100 flex items-center justify-center shadow-sm transition">Reset</a>
                    </div>

                </div>
            </form>
        </div>

        {{-- ============================================================ --}}
        {{-- [BARU] PANEL IMPORT EXCEL SUPER KETAT                        --}}
        {{-- ============================================================ --}}
        {{-- TAMPILKAN PANEL HANYA DI MENU MADIN, TPQ, DAN PONPES --}}
        @if(isset($filterType) && in_array($filterType, ['MADIN', 'TPQ', 'PONPES']))
            <div class="mb-1 bg-emerald-50 border border-emerald-300 p-1 rounded-lg shadow-sm">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h3 class="text-sm font-bold italic text-emerald-600 flex items-center gap-1">
                            * Import Data Guru via Excel. Pastikan semua kolom terisi lengkap. Sistem akan memblokir NIK ganda.
                        </h3>
                    </div>
                    
                    {{-- Form Upload --}}
                    <form action="{{ route('guru.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2 w-full md:w-auto justify-end">
                        @csrf
                        <input type="file" name="file_excel" accept=".xlsx, .xls" required
                               class="text-xs text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border file:border-emerald-300 file:text-xs file:font-bold file:bg-white file:text-emerald-700 hover:file:bg-emerald-100 cursor-pointer">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded text-xs font-bold shadow-sm flex items-center gap-1 transition">
                            Impor
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Tempat Menampilkan Notifikasi Sukses / Error Massal --}}
        @if(session('success'))
            <div class="mb-2 bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-2 bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-xs font-bold">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        {{-- BLOK NOTIFIKASI ERROR EXCEL CUSTOM (REJECT-ALL) --}}
        @if (session('custom_excel_errors'))
            @php
                $barisBermasalah = collect(session('custom_excel_errors'))->map(function($pesan) {
                    preg_match('/Baris Ke-(\d+)/', $pesan, $matches);
                    return $matches[1] ?? null;
                })->filter()->unique()->count();
                $totalBarisError = $barisBermasalah > 0 ? $barisBermasalah : count(session('custom_excel_errors'));
            @endphp
            <div class="mb-2 bg-red-50 border-2 border-red-200 rounded-lg p-4 shadow-sm">
                <div class="flex items-center mb-2 text-red-800">
                    <span class="text-lg mr-2">⚠️</span>
                    <strong class="font-bold text-xs tracking-tight">Sistem Menolak File! Terdeteksi ada {{ $totalBarisError }} baris yang bermasalah / NIK Duplikat. Seluruh baris BATAL disimpan.</strong>
                </div>
                
                <div class="border-l-4 border-red-600 bg-white p-3 rounded shadow-inner">
                    <p class="font-bold text-red-900 text-[10px] mb-1 uppercase tracking-wide">Daftar Baris yang Bermasalah (Wajib Diperbaiki di Excel):</p>
                    <div class="max-h-40 overflow-y-auto text-[11px] text-red-700 font-medium custom-scrollbar">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach (session('custom_excel_errors') as $errorPesan)
                                <li>{!! $errorPesan !!}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- =========================== --}}
        {{-- 2. TABEL DATA --}}
        {{-- =========================== --}}
        <div id="guru-results-wrapper" class="transition-opacity duration-150">
        <div class="border border-gray-600 bg-white overflow-hidden">
            <div id="tabelGuruScroll" class="overflow-x-auto">
                {{-- PERLEBAR TABEL AGAR MUAT BANYAK KOLOM --}}
                <table class="w-full text-xs border-collapse min-w-[3000px]">
                    


                
                    {{-- HEADER TABEL --}}


                    {{-- HEADER TABEL DENGAN FILTER ALA EXCEL --}}
                    <style>
                        /* CSS kecil untuk styling scrollbar pop-up jika kepanjangan */
                        .excel-filter-popup { display: none; }
                        .excel-filter-popup.show { display: block; }
                    </style>

                    <thead>
                        <tr class="bg-gray-100 text-gray-800 uppercase text-[10px] tracking-wider font-bold h-9">
                            {{-- 1. NO (Excel) --}}
                            <th class="border border-gray-600 w-10 text-center sticky left-0 bg-gray-100 z-30">No</th>
                            
                            {{-- 2. NAMA LENGKAP (Excel - Dengan Filter) --}}
                            <th class="border border-gray-600 px-2 text-center w-48 sticky left-10 bg-gray-100 z-30 shadow-r relative">
                                <div class="flex items-center justify-between cursor-pointer hover:text-blue-600 transition" onclick="toggleExcelFilter('filter-nama')">
                                    <span>Nama Lengkap</span>
                                    <svg class="w-3 h-3 {{ request('col_nama') || (request('sort_col') == 'nama_lengkap') ? 'text-blue-600' : 'text-gray-500' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3 5a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm2 5a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z"></path></svg>
                                </div>
                                <div id="filter-nama" class="excel-filter-popup absolute top-full left-0 mt-1 w-48 bg-white border border-gray-400 shadow-2xl rounded-md z-[99] p-2 text-left font-normal normal-case">
                                    <form action="{{ url()->current() }}" method="GET">
                                        @foreach(request()->except(['col_nama', 'sort_col', 'sort_dir', 'page']) as $key => $value) <input type="hidden" name="{{ $key }}" value="{{ $value }}"> @endforeach
                                        <div class="mb-2 pb-2 border-b border-gray-300 flex flex-col gap-1">
                                            <button type="submit" name="sort_dir" value="asc" onclick="document.getElementById('sort_nama').value='nama_lengkap'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">A↓</span> Urutkan A-Z</button>
                                            <button type="submit" name="sort_dir" value="desc" onclick="document.getElementById('sort_nama').value='nama_lengkap'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">Z↑</span> Urutkan Z-A</button>
                                            <input type="hidden" id="sort_nama" name="sort_col" value="{{ request('sort_col') }}">
                                        </div>
                                        <div>
                                            <label class="text-[9px] font-bold text-gray-500 uppercase mb-1 block">Cari Nama Spesifik:</label>
                                            <input type="text" name="col_nama" value="{{ request('col_nama') }}" class="w-full border border-gray-400 rounded px-2 py-1 text-xs focus:border-blue-500" placeholder="Ketik nama...">
                                        </div>
                                        <div class="mt-2 flex gap-1">
                                            <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded text-[10px] w-full font-bold hover:bg-blue-700">Terapkan</button>
                                            @if(request('col_nama') || request('sort_col') == 'nama_lengkap')
                                                <a href="{{ request()->fullUrlWithQuery(['col_nama' => null, 'sort_col' => null, 'sort_dir' => null]) }}" class="bg-red-50 text-red-600 border border-red-200 px-2 py-1 rounded text-[10px] font-bold hover:bg-red-100 text-center">Clear</a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </th>

                            {{-- 3. TEMPAT TANGGAL LAHIR (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-36">Tempat Tanggal Lahir</th>

                            {{-- 4. JENIS KELAMIN (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-20">Jenis Kelamin</th>

                            {{-- 5. NIK (Excel - Dengan Filter) --}}
                            <th class="border border-gray-600 px-2 text-center w-32 relative">
                                <div class="flex items-center justify-between cursor-pointer hover:text-blue-600 transition" onclick="toggleExcelFilter('filter-nik')">
                                    <span>NIK</span>
                                    <svg class="w-3 h-3 {{ request('col_nik') || (request('sort_col') == 'nik') ? 'text-blue-600' : 'text-gray-500' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3 5a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm2 5a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z"></path></svg>
                                </div>
                                <div id="filter-nik" class="excel-filter-popup absolute top-full left-0 mt-1 w-48 bg-white border border-gray-400 shadow-2xl rounded-md z-[99] p-2 text-left font-normal normal-case">
                                    <form action="{{ url()->current() }}" method="GET">
                                        @foreach(request()->except(['col_nik', 'sort_col', 'sort_dir', 'page']) as $key => $value) <input type="hidden" name="{{ $key }}" value="{{ $value }}"> @endforeach
                                        <div class="mb-2 pb-2 border-b border-gray-300 flex flex-col gap-1">
                                            <button type="submit" name="sort_dir" value="asc" onclick="document.getElementById('sort_nik').value='nik'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">0↓</span> Urutkan 0-9</button>
                                            <button type="submit" name="sort_dir" value="desc" onclick="document.getElementById('sort_nik').value='nik'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">9↑</span> Urutkan 9-0</button>
                                            <input type="hidden" id="sort_nik" name="sort_col" value="{{ request('sort_col') }}">
                                        </div>
                                        <div>
                                            <label class="text-[9px] font-bold text-gray-500 uppercase mb-1 block">Cari NIK Spesifik:</label>
                                            <input type="text" name="col_nik" value="{{ request('col_nik') }}" class="w-full border border-gray-400 rounded px-2 py-1 text-xs focus:border-blue-500" placeholder="Ketik NIK...">
                                        </div>
                                        <div class="mt-2 flex gap-1">
                                            <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded text-[10px] w-full font-bold hover:bg-blue-700">Terapkan</button>
                                            @if(request('col_nik') || request('sort_col') == 'nik')
                                                <a href="{{ request()->fullUrlWithQuery(['col_nik' => null, 'sort_col' => null, 'sort_dir' => null]) }}" class="bg-red-50 text-red-600 border border-red-200 px-2 py-1 rounded text-[10px] font-bold hover:bg-red-100 text-center">Clear</a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </th>

                            {{-- 6. NAMA LEMBAGA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-48">Nama Lembaga Tempat Mengajar</th>

                            {{-- 7. JENIS LEMBAGA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-24">Jenis Lembaga</th>

                            {{-- 8. DESA LEMBAGA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-36">Desa Lembaga</th>

                            {{-- 9. KECAMATAN LEMBAGA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-36">Kecamatan Lembaga</th>

                            {{-- 10. ALAMAT GURU SESUAI KTP (Excel - Dengan Filter) --}}
                            <th class="border border-gray-600 px-2 text-center w-64 relative">
                                <div class="flex items-center text-center justify-between cursor-pointer hover:text-blue-600 transition" onclick="toggleExcelFilter('filter-alamat')">
                                    <span>Alamat Guru Sesuai KTP</span>
                                    <svg class="w-3 h-3 {{ request('col_alamat') ? 'text-blue-600' : 'text-gray-500' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3 5a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm2 5a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z"></path></svg>
                                </div>
                                <div id="filter-alamat" class="excel-filter-popup absolute top-full right-0 mt-1 w-48 bg-white border border-gray-400 shadow-2xl rounded-md z-[99] p-2 text-left font-normal normal-case">
                                    <form action="{{ url()->current() }}" method="GET">
                                        @foreach(request()->except(['col_alamat', 'page']) as $key => $value) <input type="hidden" name="{{ $key }}" value="{{ $value }}"> @endforeach
                                        <div>
                                            <label class="text-[9px] font-bold text-gray-500 uppercase mb-1 block">Cari Alamat Spesifik:</label>
                                            <input type="text" name="col_alamat" value="{{ request('col_alamat') }}" class="w-full border border-gray-400 rounded px-2 py-1 text-xs focus:border-blue-500" placeholder="Ketik jalan/dusun...">
                                        </div>
                                        <div class="mt-2 flex gap-1">
                                            <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded text-[10px] w-full font-bold hover:bg-blue-700">Terapkan</button>
                                            @if(request('col_alamat'))
                                                <a href="{{ request()->fullUrlWithQuery(['col_alamat' => null]) }}" class="bg-red-50 text-red-600 border border-red-200 px-2 py-1 rounded text-[10px] font-bold hover:bg-red-100 text-center">Clear</a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </th>

                            {{-- 11. DESA GURU (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-32">Desa Guru</th>

                            {{-- 12. KECAMATAN GURU (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-32">Kecamatan Guru</th>

                            {{-- 13. KABUPATEN GURU (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-28">Kabupaten Guru</th>

                            {{-- 14. AGAMA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-20">Agama</th>

                            {{-- 15. PEKERJAAN UTAMA (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-28">Pekerjaan Utama</th>

                            {{-- 16. NO HP (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-28">No HP</th>

                            {{-- 17. NAMA IBU KANDUNG (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-40">Nama Ibu Kandung</th>

                            {{-- 18. NOMER REKENING (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-40">Nomer Rekening</th>

                            {{-- 19. KETERANGAN (Excel) --}}
                            <th class="border border-gray-600 px-2 text-center w-40">Keterangan</th>

                            {{-- ================= KOLOM FITUR SISTEM WEB ================= --}}
                            {{-- 20. STATUS GURU (Dengan Filter) --}}
                            <th class="border border-gray-600 px-2 text-center w-32 relative">
                                <div class="flex items-center text-center justify-between cursor-pointer hover:text-blue-600 transition" onclick="toggleExcelFilter('filter-status')">
                                    <span>Status Pegawai</span>
                                    <svg class="w-3 h-3 {{ request('col_status_pegawai') || (request('sort_col') == 'status_kepegawaian') ? 'text-blue-600' : 'text-gray-500' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3 5a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm2 5a1 1 0 011-1h2a1 1 0 110 2h-2a1 1 0 01-1-1z"></path></svg>
                                </div>
                                <div id="filter-status" class="excel-filter-popup absolute top-full left-0 mt-1 w-48 bg-white border border-gray-400 shadow-2xl rounded-md z-[99] p-2 text-left font-normal normal-case">
                                    <form action="{{ url()->current() }}" method="GET">
                                        @foreach(request()->except(['col_status_pegawai', 'sort_col', 'sort_dir', 'page']) as $key => $value) <input type="hidden" name="{{ $key }}" value="{{ $value }}"> @endforeach
                                        <div class="mb-2 pb-2 border-b border-gray-300 flex flex-col gap-1">
                                            <button type="submit" name="sort_dir" value="asc" onclick="document.getElementById('sort_status').value='status_kepegawaian'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">A↓</span> Urutkan A-Z</button>
                                            <button type="submit" name="sort_dir" value="desc" onclick="document.getElementById('sort_status').value='status_kepegawaian'" class="w-full text-left px-2 py-1 hover:bg-blue-50 text-[10px] rounded flex items-center gap-2"><span class="text-blue-600 font-bold">Z↑</span> Urutkan Z-A</button>
                                            <input type="hidden" id="sort_status" name="sort_col" value="{{ request('sort_col') }}">
                                        </div>
                                        <div>
                                            <label class="text-[9px] font-bold text-gray-500 uppercase mb-1 block">Cari Status (PNS/NON-ASN DLL):</label>
                                            <input type="text" name="col_status_pegawai" value="{{ request('col_status_pegawai') }}" class="w-full border border-gray-400 rounded px-2 py-1 text-xs focus:border-blue-500" placeholder="Ketik status...">
                                        </div>
                                        <div class="mt-2 flex gap-1">
                                            <button type="submit" class="bg-blue-600 text-white px-2 py-1 rounded text-[10px] w-full font-bold hover:bg-blue-700">Terapkan</button>
                                            @if(request('col_status_pegawai') || request('sort_col') == 'status_kepegawaian')
                                                <a href="{{ request()->fullUrlWithQuery(['col_status_pegawai' => null, 'sort_col' => null, 'sort_dir' => null]) }}" class="bg-red-50 text-red-600 border border-red-200 px-2 py-1 rounded text-[10px] font-bold hover:bg-red-100 text-center">Clear</a>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </th>

                            {{-- 21. INSENTIF --}}
                            <th class="border border-gray-600 px-2 text-center w-24">Insentif</th>

                            {{-- 22. FILE KTP --}}
                            <th class="border border-gray-600 px-2 text-center w-32">File KTP</th> 

                            {{-- 23. FILE KK --}}
                            <th class="border border-gray-600 px-2 text-center w-32">File KK</th> 

                            {{-- 24. FILE REKENING --}}
                            <th class="border border-gray-600 px-2 text-center w-32">File Rekening</th> 

                            {{-- 25. AKSI --}}
                            <th class="border border-gray-600 px-2 text-center w-44 sticky right-0 bg-gray-100 z-30">
                                {{-- Mode Normal Header --}}
                                <div id="aksi-header-normal" class="flex items-center justify-center gap-1.5">
                                    <span>Aksi</span>
                                    <button type="button" onclick="enterBulkMode()" title="Mode Hapus Banyak"
                                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded border border-red-300 bg-red-50 text-red-600 hover:bg-red-100 transition text-[10px] font-bold uppercase">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                        <span>Pilih</span>
                                    </button>
                                </div>
                                {{-- Mode Bulk Header --}}
                                <div id="aksi-header-bulk" class="hidden flex items-center justify-center gap-1.5 py-0.5">
                                    <label class="inline-flex items-center gap-1 cursor-pointer text-[10px] font-bold text-gray-700 uppercase" title="Pilih semua di halaman ini">
                                        <input type="checkbox" id="select-all-guru" class="w-3.5 h-3.5 rounded border-gray-400 text-red-600 focus:ring-red-500 cursor-pointer">
                                        <span>Semua</span>
                                    </label>
                                    <button type="button" id="btn-bulk-delete" onclick="submitBulkDelete()"
                                        class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded border border-red-600 bg-red-600 text-white hover:bg-red-700 cursor-pointer transition text-[10px] font-bold uppercase shadow-xs">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        <span id="bulk-delete-count">0</span>
                                    </button>
                                    <button type="button" id="btn-bulk-cancel" onclick="exitBulkMode()" title="Batal pilih banyak"
                                        class="px-2 py-0.5 rounded border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 transition text-[10px] font-bold uppercase">
                                        Batal
                                    </button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    
                    {{-- BODY TABEL --}}
                    <tbody class="text-gray-900 font-semibold text-[11px] divide-y divide-gray-600">

                        @forelse($gurus as $index => $guru)
                            {{-- LOGIKA WARNA BARIS SUPER SIMPEL (FASE 2) --}}
                            @php
                                // 1. Cek Kelayakan (PNS/PPPK/Inpassing = Merah)
                                $isTidakLayak = in_array(strtoupper($guru->status_kepegawaian ?? ''), ['PNS', 'PPPK']) || strtoupper($guru->status_sertifikasi ?? '') == 'INPASSING';
                                
                                // Penentuan Warna Default (Standby = Putih)
                                $rowClass = 'hover:bg-gray-50 bg-white';
                                $stickyClass = 'bg-white';

                                if ($isTidakLayak) {
                                    $rowClass = 'bg-red-50 hover:bg-red-100';
                                    $stickyClass = 'bg-red-50';
                                } elseif ($guru->penerima_insentif == 1) {
                                    $rowClass = 'bg-emerald-50 hover:bg-emerald-100'; 
                                    $stickyClass = 'bg-emerald-50';
                                }
                            @endphp

                            <tr id="row-guru-{{ $guru->id }}" class="{{ $rowClass }} transition duration-75 whitespace-nowrap">
                              
                                {{-- 1. NO (Excel) --}}
                                <td class="border border-gray-600 py-1 text-center font-medium sticky left-0 z-10 {{ $isTidakLayak ? 'bg-red-100' : 'bg-gray-50' }}">
                                    {{ $gurus->firstItem() + $index }}
                                </td>

                                {{-- 2. NAMA LENGKAP (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 font-semibold sticky left-10 z-10 shadow-r {{ $stickyClass }}">
                                    {{ $guru->nama_lengkap }}
                                    @if($isTidakLayak)
                                        <span class="block text-[9px] text-red-600 font-normal italic">(Tidak Berhak Mendapat Insentif)</span>
                                    @endif

                                    {{-- BADGE INDIKATOR STATUS BERKAS GURU --}}
                                    <div class="mt-1 flex flex-wrap gap-1">
                                        @if($guru->status_berkas == 'bermasalah')
                                            <span class="inline-flex items-center bg-orange-50 text-orange-700 text-[9px] font-bold px-1 py-0.5 rounded border border-orange-200 tracking-wide">
                                                File Belum Lengkap
                                            </span>
                                        @elseif($guru->status_berkas == 'pending')
                                            <span class="inline-flex items-center bg-blue-50 text-blue-700 text-[9px] font-bold px-1 py-0.5 rounded border border-blue-200 tracking-wide">
                                                Sedang Diverifikasi
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 3. TEMPAT TANGGAL LAHIR (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">
                                    {{ $guru->tempat_lahir ?? 'KEDIRI' }}{{ !empty($guru->tanggal_lahir) ? ', ' . \Carbon\Carbon::parse($guru->tanggal_lahir)->format('d-m-Y') : '' }}
                                </td>

                                {{-- 4. JENIS KELAMIN (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-center">
                                    {{ $guru->jenis_kelamin }}
                                </td>

                                {{-- 5. NIK (Excel) --}}
                                <td class="border border-gray-600 font-semibold px-2 py-1 text-gray-600">
                                    {{ $guru->nik }}
                                </td>

                                {{-- 6. NAMA LEMBAGA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">
                                    {{ $guru->lembaga->nama_lembaga ?? '-' }}
                                </td>

                                {{-- 7. JENIS LEMBAGA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-center">
                                    @php
                                        $j = $guru->lembaga->jenis_lembaga ?? '-';
                                        $color = match($j) {
                                            'TPQ' => 'text-green-700 bg-green-100 border-green-300',
                                            'MADIN' => 'text-blue-700 bg-blue-100 border-blue-300',
                                            'PONPES' => 'text-purple-700 bg-purple-100 border-purple-300',
                                            default => 'text-gray-600 bg-gray-100 border-gray-600'
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold border {{ $color }}">
                                        {{ $j }}
                                    </span>
                                </td>

                                {{-- 8. DESA LEMBAGA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">
                                    {{ $guru->lembaga->desa->nama_desa ?? '-' }}
                                </td>

                                {{-- 9. KECAMATAN LEMBAGA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">
                                    {{ $guru->lembaga->kecamatan->nama_kecamatan ?? '-' }}
                                </td>

                                {{-- 10. ALAMAT GURU SESUAI KTP (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 truncate max-w-xs" title="{{ $guru->alamat_ktp }}">
                                    {{ Str::limit($guru->alamat_ktp, 30) }}
                                </td>

                                {{-- 11. DESA GURU (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">{{ $guru->desa ?? '-' }}</td>

                                {{-- 12. KECAMATAN GURU (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">{{ $guru->kecamatan ?? '-' }}</td>

                                {{-- 13. KABUPATEN GURU (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-center">{{ $guru->kabupaten }}</td>

                                {{-- 14. AGAMA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-center">{{ $guru->agama }}</td>

                                {{-- 15. PEKERJAAN UTAMA (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-center font-bold text-gray-700">{{ $guru->pekerjaan_utama ?: ($guru->status_kepegawaian ?? 'GURU') }}</td>

                                {{-- 16. NO HP (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">{{ $guru->no_hp }}</td>

                                {{-- 17. NAMA IBU KANDUNG (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1">{{ $guru->nama_ibu_kandung }}</td>

                                {{-- 18. NOMER REKENING (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 ">{{ $guru->nomor_rekening }}</td>

                                {{-- 19. KETERANGAN (Excel) --}}
                                <td class="border border-gray-600 px-2 py-1 text-gray-500 italic">{{ $guru->keterangan ?? '-' }}</td>

                                {{-- ================= KOLOM FITUR SISTEM WEB ================= --}}
                                {{-- 20. STATUS GURU --}}
                                <td class="border border-gray-600 px-2 py-1 text-center">
                                    <div class="flex flex-col gap-1 items-center">
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-gray-100 border text-gray-600">
                                            {{ $guru->status_kepegawaian ?? '-' }}
                                        </span>
                                        @if(strtoupper($guru->status_sertifikasi) == 'SERTIFIKASI' || strtoupper($guru->status_sertifikasi) == 'INPASSING')
                                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 border border-blue-200">
                                                {{ $guru->status_sertifikasi }}
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 21. INSENTIF --}}
                                <td class="border border-gray-600 px-2 py-1 text-center align-middle">
                                    @if($isTidakLayak)
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-100 text-red-700 border border-red-300">
                                            TIDAK BERHAK
                                        </span>
                                    @else
                                        @if(Auth::user()->role == 'korcam' && isset($filterType) && $filterType == 'INSENTIF')
                                            <form id="form-toggle-{{ $guru->id }}" action="{{ route('guru.toggle_insentif', $guru->id) }}" method="POST" onsubmit="event.preventDefault(); toggleInsentifSatset({{ $guru->id }});">
                                                @csrf
                                                <div id="btn-container-{{ $guru->id }}">
                                                    @if($guru->penerima_insentif == 1)
                                                        <button type="submit" class="text-[10px] font-bold px-2 py-1 rounded-md bg-green-600 text-white border border-green-700 hover:bg-red-600 hover:text-white transition duration-200 shadow-sm group w-full text-center cursor-pointer">
                                                            <span class="group-hover:hidden">BERHAK & DIAJUKAN</span>
                                                            <span class="hidden group-hover:inline">COPOT JATAH</span>
                                                        </button>
                                                    @else
                                                        <button type="submit" class="text-[10px] font-bold px-2 py-1 rounded-md bg-yellow-500 text-white border border-yellow-600 hover:bg-emerald-600 hover:text-white transition duration-200 shadow-sm w-full text-center cursor-pointer">
                                                            BERHAK (tidak diajukan)
                                                        </button>
                                                    @endif
                                                </div>
                                            </form>
                                        @else
                                            @if($guru->penerima_insentif == 1)
                                                <span class="text-[10px] font-bold px-2 py-1 rounded-md bg-green-100 text-green-800 border border-green-500 block text-center">
                                                    BERHAK & DIAJUKAN
                                                </span>
                                            @else
                                                <span class="text-[10px] font-bold px-2 py-1 rounded-md bg-yellow-100 text-yellow-800 border border-yellow-500 block text-center">
                                                    BERHAK (tidak diajukan)
                                                </span>
                                            @endif
                                        @endif
                                    @endif
                                </td>

                                {{-- 22. FILE KTP --}}
                                <td class="border border-gray-600 px-2 py-1 text-center {{ $isTidakLayak ? 'bg-red-100' : 'bg-gray-50' }}">
                                    @if($guru->file_ktp)
                                        <div class="flex flex-col items-center">
                                            <button type="button" onclick="bukaModalPdf('{{ asset('dokumen/' . $guru->file_ktp) }}', 'KTP - {{ addslashes($guru->nama_lengkap) }}')" class="text-blue-600 underline font-bold hover:text-blue-800 mb-1 cursor-pointer">
                                                Lihat
                                            </button>
                                            @php
                                                $s = $guru->status_ktp;
                                                $c = ($s == 'Disetujui') ? 'bg-green-100 text-green-700' : (($s == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700');
                                            @endphp
                                            <span class="text-[9px] px-1.5 rounded border {{ $c }}">{{ $s }}</span>
                                        </div>
                                    @else
                                        <span class="text-red-400 italic">-</span>
                                    @endif
                                </td>

                                {{-- 23. FILE KK --}}
                                <td class="border border-gray-600 px-2 py-1 text-center {{ $isTidakLayak ? 'bg-red-100' : 'bg-white' }}">
                                    @if($guru->file_kk)
                                        <div class="flex flex-col items-center">
                                            <button type="button" onclick="bukaModalPdf('{{ asset('dokumen/' . $guru->file_kk) }}', 'KK - {{ addslashes($guru->nama_lengkap) }}')" class="text-green-600 underline font-bold hover:text-green-800 mb-1 cursor-pointer">
                                                Lihat
                                            </button>
                                            @php
                                                $s = $guru->status_kk;
                                                $c = ($s == 'Disetujui') ? 'bg-green-100 text-green-700' : (($s == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700');
                                            @endphp
                                            <span class="text-[9px] px-1.5 rounded border {{ $c }}">{{ $s }}</span>
                                        </div>
                                    @else
                                        <span class="text-red-400 italic">-</span>
                                    @endif
                                </td>

                                {{-- 24. FILE REKENING --}}
                                <td class="border border-gray-600 px-2 py-1 text-center {{ $isTidakLayak ? 'bg-red-100' : 'bg-gray-50' }}">
                                    @if($guru->file_bukurekening)
                                        <div class="flex flex-col items-center">
                                            <button type="button" onclick="bukaModalPdf('{{ asset('dokumen/' . $guru->file_bukurekening) }}', 'Buku Rekening - {{ addslashes($guru->nama_lengkap) }}')" class="text-purple-600 underline font-bold hover:text-purple-800 mb-1 cursor-pointer">
                                                Lihat
                                            </button>
                                            @php
                                                $s = $guru->status_bukurekening;
                                                $c = ($s == 'Disetujui') ? 'bg-green-100 text-green-700' : (($s == 'Ditolak') ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700');
                                            @endphp
                                            <span class="text-[9px] px-1.5 rounded border {{ $c }}">{{ $s }}</span>
                                        </div>
                                    @else
                                        <span class="text-red-400 italic">-</span>
                                    @endif
                                </td>

                                {{-- 25. AKSI --}}
                                <td class="border border-gray-600 py-1 text-center sticky right-0 z-10 shadow-l {{ $stickyClass }}">
                                    <div class="flex justify-center gap-1 px-1">
                                        {{-- LIHAT --}}
                                        <a href="{{ route('guru.show', $guru->id) }}" class="p-1 bg-blue-100 text-blue-700 border border-blue-300 rounded hover:bg-blue-200 transition" title="Lihat Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>

                                        {{-- VERIFIKASI --}}
                                        @if(Auth::user()->role == 'admin' || Auth::user()->role == 'verifikator')
                                            <a href="{{ route('guru.verifikasi', $guru->id) }}" class="p-1 bg-purple-100 text-purple-700 border border-purple-300 rounded hover:bg-purple-200 transition" title="Verifikasi">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </a>
                                        @endif

                                        {{-- EDIT --}}
                                        <a href="{{ route('guru.edit', $guru->id) }}" class="p-1 bg-yellow-100 text-yellow-700 border border-yellow-300 rounded hover:bg-yellow-200 transition" title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </a>

                                        {{-- HAPUS (Atau Checkbox saat Mode Pilih Massal) --}}
                                        <form id="form-delete-{{ $guru->id }}" action="{{ route('guru.destroy', $guru->id) }}" method="POST" class="inline single-delete-btn">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="triggerStatusUpdate('Yakin ingin menghapus data ini beserta file dokumennya?', 'form-delete-{{ $guru->id }}')" class="p-1 bg-red-100 text-red-700 border border-red-300 rounded hover:bg-red-200 transition" title="Hapus Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>

                                        <label class="bulk-checkbox-wrap hidden inline-flex items-center justify-center p-1 bg-red-50 border border-red-300 rounded cursor-pointer hover:bg-red-100 transition" title="Pilih untuk dihapus">
                                            <input type="checkbox" value="{{ $guru->id }}" class="guru-checkbox w-4 h-4 rounded border-red-400 text-red-600 focus:ring-red-500 cursor-pointer">
                                        </label>
                                    </div>
                                </td>
                            </tr>


                        @empty
                            <tr>
                                <td colspan="25" class="border border-gray-600 px-4 py-8 text-center bg-gray-50 text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <span class="text-2xl mb-1">📂</span>
                                        <p>Belum ada data guru. Silakan klik tombol+ Tambah.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- PAGINATION --}}
        <div class="mt-2 text-xs">
            {{ $gurus->withQueryString()->links() }}
        </div>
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
        .select2-container .select2-selection--single { height: 32px; border-color: #9ca3af; border-radius: 0.375rem; font-size: 0.875rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 30px; color: #374151; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 30px; }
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
                    desaSelect.append('<option value="">- Pilih Kecamatan Dulu -</option>');
                }

                // Refresh tampilan Select2
                desaSelect.trigger('change.select2');
            }

            // Jalankan saat kecamatan diubah
            $('#filter_kecamatan').on('change', updateDesaFilter);
            
            // Jalankan saat pertama kali halaman dimuat
            updateDesaFilter();

            // 3. Live Search & Auto-Filter (tanpa perlu klik Cari)
            const filterForm = document.getElementById('guru-filter-form');
            const searchInput = filterForm ? filterForm.querySelector('input[name="search"]') : null;
            const resultsWrapper = document.getElementById('guru-results-wrapper');
            let guruDebounceTimer = null;
            let guruAbortController = null;

            async function runGuruLiveFilter() {
                if (!filterForm || !resultsWrapper) return;

                if (guruAbortController) {
                    guruAbortController.abort();
                }
                guruAbortController = new AbortController();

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
                        signal: guruAbortController.signal
                    });
                    if (!response.ok) return;

                    const html = await response.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');

                    const newWrapper = doc.getElementById('guru-results-wrapper');
                    const newTotal = doc.getElementById('guru-total-count');
                    const currentTotal = document.getElementById('guru-total-count');
                    const exportLink = document.getElementById('guru-export-link');

                    if (newWrapper) {
                        resultsWrapper.innerHTML = newWrapper.innerHTML;
                    }
                    if (newTotal && currentTotal) {
                        currentTotal.textContent = newTotal.textContent;
                    }
                    if (exportLink) {
                        const exportParams = new URLSearchParams(params);
                        exportParams.set('type', "{{ $filterType ?? 'ALL' }}");
                        exportLink.href = "{{ route('guru.export') }}" + '?' + exportParams.toString();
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
                    clearTimeout(guruDebounceTimer);
                    guruDebounceTimer = setTimeout(runGuruLiveFilter, 350);
                });
            }

            if (filterForm) {
                $(filterForm).find('select').on('change', function() {
                    runGuruLiveFilter();
                });

                filterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    clearTimeout(guruDebounceTimer);
                    runGuruLiveFilter();
                });
            }
        });
    </script>
    {{-- ======================================================== --}}
    {{-- 📄 KOTAK POP-UP MODAL PREVIEW PDF (IDENTIK DENGAN LEMBAGA) --}}
    {{-- ======================================================== --}}
    <div id="modalPdf" style="z-index: 9999999 !important;" class="fixed inset-0 bg-black bg-opacity-75 hidden flex justify-center items-center p-4 backdrop-blur-sm transition-opacity">
        <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col border border-gray-400 overflow-hidden" style="z-index: 10000000 !important;">
            {{-- Header Pop-Up Abu-abu Terang --}}
            <div class="flex justify-between items-center p-3 bg-gray-100 border-b border-gray-400 select-none">
                <h3 id="judulModalPdf" class="text-sm font-bold text-black-800 tracking-wide uppercase">Preview Dokumen</h3>
                <button type="button" onclick="tutupModalPdf()" class="text-black-500 hover:text-red-600 font-black text-xl leading-none px-2 transition cursor-pointer">&times;</button>
            </div>
            {{-- Area PDF (Iframe) --}}
            <div class="flex-grow bg-gray-200 w-full h-full">
                <iframe id="sumberModalPdf" src="" class="w-full h-full border-none"></iframe>
            </div>
        </div>
    </div>

    {{-- ================================================================= --}}
    {{-- 🧩 [DIKEMBALIKAN] CUSTOM CONFIRM MODAL UNTUK HAPUS & STATUS       --}}
    {{-- ================================================================= --}}
    <div id="custom-confirm-modal" style="z-index: 999998;" class="hidden fixed inset-0 flex items-center justify-center bg-black/60 p-4">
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

    {{-- 🛑 MODAL PERINGATAN ELEGAN PRESISI TENGAH LAYAR --}}
    <div id="custom-alert-modal" style="z-index: 9999999;" class="hidden fixed inset-0 flex items-center justify-center bg-black/60 p-4 backdrop-blur-xs">
        <div class="bg-white rounded-xl border border-gray-300 shadow-2xl w-full max-w-sm p-5 text-center transform scale-95 transition-transform duration-200">
            <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-3 text-2xl font-bold shadow-inner">
                ⚠️
            </div>
            <h3 id="custom-alert-title" class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-1.5">Pemberitahuan Sistem</h3>
            <p id="custom-alert-message" class="text-xs text-gray-600 font-medium leading-relaxed mb-5 whitespace-pre-line text-center"></p>
            <button type="button" onclick="closeCustomAlert()" class="w-full py-2 bg-gray-900 hover:bg-black text-white text-xs font-bold rounded-lg shadow-sm transition cursor-pointer">
                Saya Mengerti
            </button>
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

    <form id="form-bulk-delete" action="{{ route('guru.bulk_destroy') }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
        <div id="bulk-delete-inputs"></div>
    </form>

    <script>
        function syncBulkState() {
            const selectAll = document.getElementById('select-all-guru');
            const checkboxes = document.querySelectorAll('.guru-checkbox');
            const checked = document.querySelectorAll('.guru-checkbox:checked');
            const btnBulk = document.getElementById('btn-bulk-delete');
            const btnCancel = document.getElementById('btn-bulk-cancel');
            const countBadge = document.getElementById('bulk-delete-count');
            const total = checked.length;

            if (selectAll) {
                selectAll.checked = checkboxes.length > 0 && total === checkboxes.length;
                selectAll.indeterminate = total > 0 && total < checkboxes.length;
            }

            if (!btnBulk || !btnCancel || !countBadge) return;

            countBadge.textContent = total;
            if (total > 0) {
                btnBulk.classList.remove('hidden');
                btnBulk.title = `Hapus ${total} data terpilih`;
                btnCancel.classList.add('hidden');
            } else {
                btnBulk.classList.add('hidden');
                btnCancel.classList.remove('hidden');
            }
        }

        function enterBulkMode() {
            document.getElementById('aksi-header-normal')?.classList.add('hidden');
            document.getElementById('aksi-header-bulk')?.classList.remove('hidden');
            document.querySelectorAll('.single-delete-btn').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.bulk-checkbox-wrap').forEach(el => el.classList.remove('hidden'));
            syncBulkState();
        }

        function exitBulkMode() {
            document.getElementById('aksi-header-bulk')?.classList.add('hidden');
            document.getElementById('aksi-header-normal')?.classList.remove('hidden');
            document.querySelectorAll('.bulk-checkbox-wrap').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.single-delete-btn').forEach(el => el.classList.remove('hidden'));
            document.querySelectorAll('.guru-checkbox').forEach(cb => cb.checked = false);
            syncBulkState();
        }

        document.addEventListener('DOMContentLoaded', function () {
            const wrapper = document.getElementById('guru-results-wrapper');
            if (!wrapper) return;

            wrapper.addEventListener('change', function (e) {
                if (e.target && e.target.id === 'select-all-guru') {
                    document.querySelectorAll('.guru-checkbox').forEach(cb => cb.checked = e.target.checked);
                    syncBulkState();
                } else if (e.target && e.target.classList.contains('guru-checkbox')) {
                    syncBulkState();
                }
            });
        });

        function submitBulkDelete() {
            const checked = Array.from(document.querySelectorAll('.guru-checkbox:checked'));
            if (checked.length === 0) return;

            showConfirmDialog(
                `Yakin ingin menghapus ${checked.length} data guru terpilih beserta file dokumennya?`,
                function () {
                    const container = document.getElementById('bulk-delete-inputs');
                    container.innerHTML = '';
                    checked.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        container.appendChild(input);
                    });
                    document.getElementById('form-bulk-delete').submit();
                }
            );
        }
    </script>

    <script>
        // Fungsi buka tutup pop-up per kolom
        function toggleExcelFilter(id) {
            // Tutup semua popup lain yang sedang terbuka
            document.querySelectorAll('.excel-filter-popup').forEach(el => {
                if(el.id !== id) el.classList.remove('show');
            });
            
            // Toggle (Buka/Tutup) popup yang diklik
            const popup = document.getElementById(id);
            popup.classList.toggle('show');
        }

        // Fungsi otomatis tutup popup jika user klik area kosong di luar tabel
        document.addEventListener('click', function(event) {
            // Cek apakah area yang diklik bukan bagian dari header filter
            const isClickInside = event.target.closest('th');
            if (!isClickInside) {
                document.querySelectorAll('.excel-filter-popup').forEach(el => {
                    el.classList.remove('show');
                });
            }
        });
    </script>

    <script>
        // Logika Buka/Tutup Modal PDF (Identik Lembaga + Support Tombol Escape)
        function bukaModalPdf(urlPdf, judul) {
            document.getElementById('sumberModalPdf').src = urlPdf;
            document.getElementById('judulModalPdf').innerText = judul;
            document.getElementById('modalPdf').classList.remove('hidden');
        }

        function tutupModalPdf() {
            document.getElementById('modalPdf').classList.add('hidden');
            document.getElementById('sumberModalPdf').src = ""; // Clear memori iframe
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                tutupModalPdf();
            }
        });

        // 1. SCROLL MEMORY: Mengunci & Mengembalikan Posisi Geser Kolom Terakhir
        const elTabelScroll = document.getElementById('tabelGuruScroll');
        if (elTabelScroll) {
            // Rekam posisi koordinat X setiap kali tabel digeser
            elTabelScroll.addEventListener('scroll', function() {
                sessionStorage.setItem('posisi_scroll_tabel_guru', elTabelScroll.scrollLeft);
            });

            // Kembalikan posisi tabel saat menu navbar diklik atau halaman dimuat ulang
            const posisiTersimpan = sessionStorage.getItem('posisi_scroll_tabel_guru');
            if (posisiTersimpan !== null) {
                elTabelScroll.scrollLeft = posisiTersimpan;
            }
        }

        // FUNGSI PENGENDALI MODAL PERINGATAN TENGAH LAYAR
        function showCustomAlert(title, message) {
            const modal = document.getElementById('custom-alert-modal');
            const titleEl = document.getElementById('custom-alert-title');
            const msgEl = document.getElementById('custom-alert-message');

            if (!modal) return;
            titleEl.textContent = title;
            msgEl.textContent = message;

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.firstElementChild.classList.replace('scale-95', 'scale-100');
            }, 10);
        }

        function closeCustomAlert() {
            const modal = document.getElementById('custom-alert-modal');
            if (!modal) return;
            modal.firstElementChild.classList.replace('scale-100', 'scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 150);
        }

        // 2. FUNGSI TOGGLE INSENTIF SATSET DENGAN MODAL ALERT ELEGAN
        function toggleInsentifSatset(guruId) {
            const form = document.getElementById('form-toggle-' + guruId);
            const container = document.getElementById('btn-container-' + guruId);
            const row = document.getElementById('row-guru-' + guruId);
            const elTerpakai = document.getElementById('kuota-terpakai');
            const elSisa = document.getElementById('kuota-sisa');

            if (!form || !container) return;

            const isCurrentlyActive = container.querySelector('.bg-green-600') !== null;
            const sisaSaatIni = elSisa ? parseInt(elSisa.innerText) : 0;

            // 🛡️ SATPAM FRONTEND: Munculkan modal tengah layar jika kuota habis
            if (!isCurrentlyActive && sisaSaatIni <= 0) {
                showCustomAlert(
                    "KUOTA INSENTIF HABIS!",
                    "Jatah alokasi insentif untuk kecamatan Anda sudah terisi penuh (Sisa: 0 slot).\n\nSilakan klik 'COPOT JATAH' pada guru lain terlebih dahulu jika ingin mengalihkan jatah kuota."
                );
                return;
            }

            const htmlAwal = container.innerHTML;

            // 1. Ubah visual tombol seketika (Optimistic UI)
            if (isCurrentlyActive) {
                container.innerHTML = `
                    <button type="submit" class="text-[10px] font-bold px-2 py-1 rounded-md bg-yellow-500 text-white border border-yellow-600 hover:bg-emerald-600 hover:text-white transition duration-200 shadow-sm w-full text-center cursor-pointer">
                        BERHAK (tidak diajukan)
                    </button>
                `;
                if (row) {
                    row.classList.remove('bg-emerald-50', 'hover:bg-emerald-100');
                    row.classList.add('bg-white', 'hover:bg-gray-50');
                }
                if (elTerpakai && elSisa) {
                    elTerpakai.innerText = Math.max(0, parseInt(elTerpakai.innerText) - 1);
                    elSisa.innerText = parseInt(elSisa.innerText) + 1;
                }
            } else {
                container.innerHTML = `
                    <button type="submit" class="text-[10px] font-bold px-2 py-1 rounded-md bg-green-600 text-white border border-green-700 hover:bg-red-600 hover:text-white transition duration-200 shadow-sm group w-full text-center cursor-pointer">
                        <span class="group-hover:hidden">BERHAK & DIAJUKAN</span>
                        <span class="hidden group-hover:inline">COPOT JATAH</span>
                    </button>
                `;
                if (row) {
                    row.classList.remove('bg-white', 'hover:bg-gray-50');
                    row.classList.add('bg-emerald-50', 'hover:bg-emerald-100');
                }
                if (elTerpakai && elSisa) {
                    elTerpakai.innerText = parseInt(elTerpakai.innerText) + 1;
                    elSisa.innerText = Math.max(0, parseInt(elSisa.innerText) - 1);
                }
            }

            // 2. Kirim ke database di latar belakang
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(async response => {
                const data = await response.json();
                
                if (!response.ok || !data.success) {
                    container.innerHTML = htmlAwal;
                    showCustomAlert("AKSI DITOLAK!", data.message || 'Sistem menolak perubahan alokasi insentif.');
                    setTimeout(() => { window.location.reload(); }, 1800);
                }
            })
            .catch(error => {
                container.innerHTML = htmlAwal;
                showCustomAlert("KONEKSI TERPUTUS", "Gagal menghubungi server. Layar akan dimuat ulang.");
                setTimeout(() => { window.location.reload(); }, 1500);
            });
        }
    </script>
</x-app-layout>