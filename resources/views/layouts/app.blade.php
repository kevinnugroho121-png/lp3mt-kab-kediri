<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'LP3MT') }}</title>

    {{-- Favicon Tab Browser --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo_lp3mt.png') }}">

    {{-- 1. FONTS --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- 2. VITE (AlpineJS sudah dibundle di app.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>document.documentElement.classList.add('is-booting');</script>

    {{-- 3. LIBRARY --}}
    <script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        html.is-booting *, html.is-booting *::before, html.is-booting *::after {
            transition: none !important;
            animation-duration: 0s !important;
        }
        
        /* Custom Scrollbar (Sembunyikan tapi tetap bisa scroll) */
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
    
    <div class="min-h-screen flex flex-col">
        
        {{-- ======================================================== --}}
        {{-- NAVBAR ATAS --}}
        {{-- ======================================================== --}}
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-[0_2px_15px_-3px_rgba(0,0,0,0.05)]">
            <div class="w-full px-2 sm:px-4">
                <div class="flex items-center justify-between h-20">
                    
                    {{-- 1. LOGO KIRI --}}
                    <a href="{{ route('dashboard') }}" class="transform hover:scale-105 transition duration-200">
                        <img src="{{ asset('images/logo_lp3mt.png') }}" 
                             alt="Logo LP3MT Kabupaten Kediri" 
                             width="48" 
                             height="48" 
                             class="h-12 w-auto object-contain">
                    </a>

                    {{-- 2. MENU UTAMA (SAMA UNTUK SEMUA ROLE KECUALI WILAYAH & USER) --}}
                    <div class="flex-1 flex items-center justify-start overflow-x-auto hide-scroll px-2 py-2">
                        <div class="flex items-center gap-1"> 
                            
                            {{-- A. DASHBOARD (SEMUA ROLE) --}}
                            <a href="{{ route('dashboard') }}" 
                               class="flex items-center justify-center h-12 px-3 rounded-lg transition-all duration-200 border border-transparent whitespace-nowrap
                               {{ request()->routeIs('dashboard') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm' : 'text-black-500 hover:bg-gray-50 hover:text-green-700' }}">
                               <span class="text-sm font-bold">DASHBOARD</span>
                            </a>
                            
                            {{-- B. DATA WILAYAH (HANYA ADMIN PUSAT) --}}
                            @if(Auth::user()->role == 'admin')
                                <a href="{{ route('kecamatan.index') }}" 
                                   class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                                   {{ request()->routeIs('kecamatan.*', 'desa.*') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm font-bold' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                                   <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">DATA</span>
                                   <span class="text-sm font-bold">WILAYAH</span>
                                </a>

                                {{-- DIVIDER --}}
                                <div class="h-8 w-px bg-gray-200 mx-1 shrink-0"></div>
                            @endif

                            {{-- C. DATA LEMBAGA (SEMUA ROLE) --}}
                            <a href="{{ route('lembaga.index') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('lembaga.*') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm' : 'text-black-500 hover:bg-gray-50 hover:text-green-700' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">DATA</span>
                               <span class="text-sm font-bold">LEMBAGA</span>
                            </a>

                            {{-- D. GURU MADIN (SEMUA ROLE) --}}
                            <a href="{{ route('guru.madin') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('guru.madin') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm font-bold' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">GURU</span>
                               <span class="text-sm font-bold">MADIN</span>
                            </a>

                            {{-- E. GURU TPQ (SEMUA ROLE) --}}
                            <a href="{{ route('guru.tpq') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('guru.tpq') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm font-bold' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">GURU</span>
                               <span class="text-sm font-bold">TPQ</span>
                            </a>

                            {{-- F. GURU PONPES (SEMUA ROLE) --}}
                            <a href="{{ route('guru.ponpes') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('guru.ponpes') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm font-bold' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">GURU</span>
                               <span class="text-sm font-bold">PONPES</span>
                            </a>

                            {{-- G. SEMUA GURU (SEMUA ROLE) --}}
                            <a href="{{ route('guru.index') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('guru.index') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">SEMUA</span>
                               <span class="text-sm font-bold">GURU</span>
                            </a>

                            {{-- [BARU] SEMUA SANTRI / MURID --}}
                            <a href="{{ route('santri.index') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('santri.*') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">DATA</span>
                               <span class="text-sm font-bold">SANTRI</span>
                            </a>

                            {{-- H. INSENTIF (SEMUA ROLE) --}}
                            <a href="{{ route('guru.insentif') }}" 
                               class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                               {{ request()->routeIs('guru.insentif') ? 'bg-green-50 text-green-700 border-green-200 shadow-sm font-bold' : 'text-black-500 hover:bg-gray-50 hover:text-green-700 font-medium' }}">
                               <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">DATA</span>
                               <span class="text-sm font-bold flex items-center gap-1">INSENTIF</span>
                            </a>

                            {{-- I. MANAJEMEN USER & GALERI FOTO --}}
                            @if(Auth::user()->role == 'admin' || Auth::user()->role == 'verifikator' || Auth::user()->role == 'superadmin')
                                {{-- DIVIDER --}}
                                <div class="h-8 w-px bg-gray-200 mx-1 shrink-0"></div>
                                
                                <a href="{{ route('user.index') }}" 
                                   class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                                   {{ request()->routeIs('user.*') ? 'bg-blue-50 text-blue-700 border-blue-200 shadow-sm' : 'text-black-500 hover:bg-blue-50 hover:text-blue-700' }}">
                                   <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">MANAJEMEN</span>
                                   <span class="text-sm font-bold">USER</span>
                                </a>

                                {{-- J. [BARU] MENU GALERI DOKUMENTASI --}}
                                <a href="{{ route('dokumentasi.index') }}" 
                                   class="flex flex-col items-center justify-center h-12 px-2.5 lg:px-3 rounded-lg transition-all duration-200 border border-transparent leading-none whitespace-nowrap
                                   {{ request()->routeIs('dokumentasi.*') ? 'bg-blue-50 text-blue-700 border-blue-200 shadow-sm' : 'text-black-500 hover:bg-blue-50 hover:text-blue-700' }}">
                                   <span class="text-[10px] font-medium uppercase tracking-wide opacity-70 mb-0.5">GALERI</span>
                                   <span class="text-sm font-bold">FOTO</span>
                                </a>
                            @endif

                        </div>
                    </div>

                    {{-- 3. PROFIL AVATAR (KANAN) --}}
                    <div class="shrink-0 flex items-center ml-4">
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" class="flex items-center gap-2 focus:outline-none group">
                                <div class="text-right hidden xl:block">
                                    <p class="text-sm font-bold text-slate-700 group-hover:text-green-700 transition">{{ Auth::user()->name }}</p>
                                </div>
                                <div class="relative">
                                    <img width="40" height="40" class="h-10 w-10 rounded-full object-cover border-2 border-white ring-2 ring-gray-100 group-hover:ring-green-200 transition shadow-sm" 
                                         src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=10b981&color=fff&bold=true&size=128" 
                                         alt="Foto Profil {{ Auth::user()->name }}" />
                                    <span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-500 ring-2 ring-white"></span>
                                </div>
                            </button>
                            {{-- Dropdown Profil & Logout --}}
                            <div x-show="open" x-cloak class="absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50 origin-top-right">
                                
                                {{-- Info User --}}
                                <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 rounded-t-xl">
                                    <p class="text-sm font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                {{-- Tombol Profil --}}
                                <div class="p-1 border-b border-gray-50">
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 rounded-lg hover:bg-blue-50 hover:text-blue-700 transition font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        Edit Profil & Password
                                    </a>
                                </div>

                                {{-- Tombol Logout --}}
                                <form method="POST" action="{{ route('logout') }}" class="p-1">
                                    @csrf
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" class="flex items-center gap-2 px-4 py-2.5 text-sm text-red-600 rounded-lg hover:bg-red-50 transition font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                        Log Out
                                    </a>
                                </form>
                            </div>



                        </div>
                    </div>

                </div>
            </div>
        </nav>

        {{-- MAIN CONTENT --}}
        <main class="flex-1 w-full pb-8 pt-0 px-0 sm:px-0">
            {{ $slot ?? '' }} 
            @yield('content')
        </main>
        
        <footer class="py-6 text-center text-xs text-slate-500 border-t border-gray-100 mt-auto">
            &copy; {{ date('Y') }} LP3MT Kabupaten Kediri. All rights reserved.
        </footer>

    </div>

    <script>
        requestAnimationFrame(() => requestAnimationFrame(() => document.documentElement.classList.remove('is-booting')));

        // Global Save-As File Manager Picker untuk tombol download/export
        (function () {
            if (!('showSaveFilePicker' in window)) return;

            function guessFileMeta(anchor, urlObj) {
                const path = urlObj.pathname.toLowerCase();
                const today = new Date().toISOString().slice(0, 10);
                let name = anchor.getAttribute('data-filename') || anchor.getAttribute('download') || '';

                if (!name) {
                    if (path.includes('guru/export-excel')) {
                        const type = (urlObj.searchParams.get('type') || 'SEMUA').toUpperCase();
                        name = `Data_Guru_${type}_LP3MT_${today}.xlsx`;
                    } else if (path.includes('lembaga/export-excel')) {
                        name = `Data_Lembaga_LP3MT_${today}.xlsx`;
                    } else if (path.includes('download-santri')) {
                        name = `Data_Santri_Lembaga_${today}.xlsx`;
                    } else if (path.includes('template-santri')) {
                        name = `Template_Santri_LP3MT_${today}.xlsx`;
                    } else {
                        const lastSeg = urlObj.pathname.split('/').pop();
                        name = lastSeg && lastSeg.includes('.') ? decodeURIComponent(lastSeg) : `Download_${today}`;
                    }
                }

                const ext = name.includes('.') ? '.' + name.split('.').pop().toLowerCase() : '.xlsx';
                const mimeMap = {
                    '.xlsx': { 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet': ['.xlsx'] },
                    '.xls':  { 'application/vnd.ms-excel': ['.xls'] },
                    '.csv':  { 'text/csv': ['.csv'] },
                    '.pdf':  { 'application/pdf': ['.pdf'] },
                    '.zip':  { 'application/zip': ['.zip'] },
                    '.sql':  { 'application/sql': ['.sql'] },
                    '.docx': { 'application/vnd.openxmlformats-officedocument.wordprocessingml.document': ['.docx'] }
                };

                return {
                    suggestedName: name,
                    accept: mimeMap[ext] || { 'application/octet-stream': [ext] }
                };
            }

            function isDownloadLink(anchor, urlObj) {
                if (anchor.hasAttribute('download')) return true;
                const path = urlObj.pathname.toLowerCase();
                if (
                    path.includes('export-excel') ||
                    path.includes('download-santri') ||
                    path.includes('template-santri') ||
                    path.includes('/backup/download')
                ) {
                    return true;
                }
                return /\.(xlsx|xls|csv|zip|sql|docx|doc)$/i.test(path);
            }

            document.addEventListener('click', async function (e) {
                const anchor = e.target.closest('a[href]');
                if (!anchor || anchor.target === '_blank' || anchor.hasAttribute('onclick')) return;

                let urlObj;
                try {
                    urlObj = new URL(anchor.href, window.location.origin);
                } catch (_) {
                    return;
                }

                if (urlObj.origin !== window.location.origin || !isDownloadLink(anchor, urlObj)) return;

                e.preventDefault();
                const meta = guessFileMeta(anchor, urlObj);

                try {
                    const fileHandle = await window.showSaveFilePicker({
                        suggestedName: meta.suggestedName,
                        types: [{ description: 'File Unduhan', accept: meta.accept }]
                    });

                    const originalHtml = anchor.innerHTML;
                    anchor.classList.add('pointer-events-none', 'opacity-70');

                    try {
                        const response = await fetch(anchor.href, { credentials: 'same-origin' });
                        if (!response.ok) throw new Error('HTTP ' + response.status);

                        const blob = await response.blob();
                        const writable = await fileHandle.createWritable();
                        await writable.write(blob);
                        await writable.close();

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Disimpan!',
                                text: `File "${fileHandle.name}" berhasil diunduh.`,
                                showConfirmButton: false,
                                timer: 2200,
                                timerProgressBar: true
                            });
                        }
                    } finally {
                        anchor.innerHTML = originalHtml;
                        anchor.classList.remove('pointer-events-none', 'opacity-70');
                    }
                } catch (err) {
                    if (err && err.name === 'AbortError') return; // User klik Cancel di File Manager
                    window.location.href = anchor.href; // Fallback jika gagal
                }
            });
        })();

        // Global Live Search & Auto-Filter untuk form dengan atribut data-live-filter
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-live-filter]').forEach(function (form) {
                const targetSel = form.getAttribute('data-live-filter');
                const countSel = form.getAttribute('data-live-count');
                const wrapper = document.querySelector(targetSel);
                if (!wrapper) return;

                let debounceTimer = null;
                let abortController = null;

                async function runFilter() {
                    if (abortController) abortController.abort();
                    abortController = new AbortController();

                    const params = new URLSearchParams(new FormData(form));
                    for (const [k, v] of Array.from(params.entries())) {
                        if (!v) params.delete(k);
                    }

                    const qs = params.toString();
                    const url = form.action + (qs ? '?' + qs : '');
                    wrapper.classList.add('opacity-60');

                    try {
                        const res = await fetch(url, {
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                            signal: abortController.signal
                        });
                        if (!res.ok) return;

                        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                        const newWrapper = doc.querySelector(targetSel);
                        if (newWrapper) wrapper.innerHTML = newWrapper.innerHTML;

                        if (countSel) {
                            const curCount = document.querySelector(countSel);
                            const newCount = doc.querySelector(countSel);
                            if (curCount && newCount) curCount.textContent = newCount.textContent;
                        }

                        window.history.replaceState({}, '', url);
                    } catch (err) {
                        if (err && err.name !== 'AbortError') console.error('Live filter error:', err);
                    } finally {
                        wrapper.classList.remove('opacity-60');
                    }
                }

                form.querySelectorAll('input[type="text"], input[type="search"]').forEach(function (input) {
                    input.addEventListener('input', function () {
                        clearTimeout(debounceTimer);
                        debounceTimer = setTimeout(runFilter, 350);
                    });
                });

                if (typeof window.jQuery !== 'undefined') {
                    window.jQuery(form).find('select').on('change', runFilter);
                } else {
                    form.querySelectorAll('select').forEach(function (sel) {
                        sel.addEventListener('change', runFilter);
                    });
                }

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    clearTimeout(debounceTimer);
                    runFilter();
                });
            });
        });

        // Global Auto-Kompres Gambar (> 500 KB -> < 500 KB) sebelum preview/submit
        (function () {
            const MAX_IMAGE_BYTES = 500 * 1024;

            function loadImageFromFile(file) {
                return new Promise((resolve, reject) => {
                    const url = URL.createObjectURL(file);
                    const img = new Image();
                    img.onload = () => {
                        URL.revokeObjectURL(url);
                        resolve(img);
                    };
                    img.onerror = (err) => {
                        URL.revokeObjectURL(url);
                        reject(err);
                    };
                    img.src = url;
                });
            }

            function canvasToJpegBlob(canvas, quality) {
                return new Promise((resolve) => {
                    canvas.toBlob((blob) => resolve(blob), 'image/jpeg', quality);
                });
            }

            async function compressImageUnder500Kb(file) {
                const img = await loadImageFromFile(file);
                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;
                const maxDim = 1600;

                if (width > maxDim || height > maxDim) {
                    const scale = Math.min(maxDim / width, maxDim / height);
                    width = Math.max(1, Math.round(width * scale));
                    height = Math.max(1, Math.round(height * scale));
                }

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                let bestBlob = null;

                for (let step = 0; step < 4; step++) {
                    canvas.width = width;
                    canvas.height = height;
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, width, height);
                    ctx.drawImage(img, 0, 0, width, height);

                    for (const q of [0.85, 0.72, 0.6, 0.48, 0.36]) {
                        const blob = await canvasToJpegBlob(canvas, q);
                        if (blob) {
                            bestBlob = blob;
                            if (blob.size <= MAX_IMAGE_BYTES) {
                                const baseName = file.name.replace(/\.[^.]+$/, '');
                                return new File([blob], baseName + '.jpg', {
                                    type: 'image/jpeg',
                                    lastModified: Date.now()
                                });
                            }
                        }
                    }

                    width = Math.max(320, Math.round(width * 0.78));
                    height = Math.max(320, Math.round(height * 0.78));
                }

                if (bestBlob) {
                    const baseName = file.name.replace(/\.[^.]+$/, '');
                    return new File([bestBlob], baseName + '.jpg', {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });
                }
                return file;
            }

            document.addEventListener('change', async function (e) {
                const input = e.target;
                if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return;

                if (input.dataset.autoCompressed === '1') {
                    delete input.dataset.autoCompressed;
                    return;
                }

                const files = Array.from(input.files || []);
                if (files.length === 0) return;

                const needsCompress = files.some(f => f.type && f.type.startsWith('image/') && f.size > MAX_IMAGE_BYTES);
                if (!needsCompress) return;

                e.stopImmediatePropagation();

                try {
                    const dt = new DataTransfer();
                    for (const f of files) {
                        if (f.type && f.type.startsWith('image/') && f.size > MAX_IMAGE_BYTES) {
                            dt.items.add(await compressImageUnder500Kb(f));
                        } else {
                            dt.items.add(f);
                        }
                    }
                    input.files = dt.files;
                } catch (err) {
                    console.error('Auto-compress error:', err);
                }

                input.dataset.autoCompressed = '1';
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }, true);
        })();
    </script>

    @if(session('success') || session('error') || session('warning'))
    {{-- SWEETALERT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success')) Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), showConfirmButton: false, timer: 3000, timerProgressBar: true }); @endif
            @if(session('error')) Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')), confirmButtonColor: '#d33' }); @endif
            @if(session('warning')) Swal.fire({ icon: 'warning', title: 'Perhatian', text: @json(session('warning')), confirmButtonColor: '#f59e0b' }); @endif
        });
    </script>
    @endif

</body>
</html>