@extends('layouts.app')

@section('title', 'Dashboard Utama')

@section('content')
<div class="space-y-10">

    <!-- Time-based Hero Welcome Banner -->
    <div id="welcome-banner" class="p-8 md:p-10 rounded-3xl bg-gradient-to-r from-sky-900 via-ocean-800 to-slate-900 text-white shadow-2xl relative overflow-hidden border border-sky-700/30">
        <!-- Ambient Mesh Glow -->
        <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none animate-pulseSlow"></div>
        <div class="absolute top-0 right-1/4 w-56 h-56 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
            <div class="flex items-start gap-5">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-cyan-400 via-sky-500 to-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-lg shadow-sky-500/30 border border-white/20">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-300 text-xs sm:text-sm font-black uppercase tracking-wider mb-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-ping"></span>
                        <span>Sistem Pendataan Nelayan & Penyaluran Bantuan</span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight" id="greeting-text">
                        Selamat Datang, {{ Auth::user()->name ?? 'Administrator' }}!
                    </h1>
                    <p class="text-base md:text-lg font-medium text-slate-200 mt-2 max-w-3xl leading-relaxed">
                        Kelola data kelompok nelayan, pembudidaya, pengolahan hasil ikan, dan rekapitulasi penyaluran bantuan di Kabupaten Bengkalis secara real-time.
                    </p>
                </div>
            </div>

            <button onclick="document.getElementById('welcome-banner').remove()" class="self-start md:self-center text-slate-400 hover:text-white p-2.5 rounded-2xl hover:bg-white/10 transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    <!-- Quick Action Shortcuts Bar -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('kelompok.create') }}" class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:border-sky-500/50 hover:shadow-md transition-all flex items-center gap-4 group hover-lift">
            <div class="w-14 h-14 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center flex-shrink-0 group-hover:bg-sky-600 group-hover:text-white transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Aksi Cepat</p>
                <p class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-sky-600 transition-colors">Kelompok Baru</p>
            </div>
        </a>

        <a href="{{ route('distribusi.create') }}" class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:border-emerald-500/50 hover:shadow-md transition-all flex items-center gap-4 group hover-lift">
            <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Aksi Cepat</p>
                <p class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors">Catat Distribusi</p>
            </div>
        </a>

        <a href="{{ route('distribusi.export') }}" class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:border-teal-500/50 hover:shadow-md transition-all flex items-center gap-4 group hover-lift">
            <div class="w-14 h-14 rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center flex-shrink-0 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Laporan</p>
                <p class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-teal-600 transition-colors">Export Excel</p>
            </div>
        </a>

        <a href="{{ route('desa.index') }}" class="p-6 sm:p-7 rounded-3xl bg-white border border-slate-200/90 shadow-sm hover:border-indigo-500/50 hover:shadow-md transition-all flex items-center gap-4 group hover-lift">
            <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-wider">Master Data</p>
                <p class="text-base sm:text-lg font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors">Kelola Desa</p>
            </div>
        </a>
    </div>

    <!-- 4 Stats Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- KELOMPOK Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm hover:shadow-xl hover-lift transition-all duration-300 flex items-center justify-between group">
            <div>
                <p class="text-xs sm:text-sm font-black text-slate-400 uppercase tracking-widest">KELOMPOK BINAAN</p>
                <h3 class="text-4xl lg:text-5xl font-black text-slate-900 mt-2 tracking-tight group-hover:text-sky-600 transition-colors">{{ $totalKelompok }}</h3>
                <div class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 rounded-full bg-sky-50 text-sky-800 border border-sky-100 font-extrabold text-xs sm:text-sm">
                    <svg class="w-4.5 h-4.5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>Terdaftar Aktif</span>
                </div>
            </div>
            <div class="w-18 h-18 rounded-2xl bg-gradient-to-tr from-sky-500 to-blue-600 text-white flex items-center justify-center flex-shrink-0 shadow-lg shadow-sky-500/30 group-hover:scale-105 transition-transform p-4">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <!-- WILAYAH DESA Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm hover:shadow-xl hover-lift transition-all duration-300 flex items-center justify-between group">
            <div>
                <p class="text-xs sm:text-sm font-black text-slate-400 uppercase tracking-widest">WILAYAH DESA</p>
                <h3 class="text-4xl lg:text-5xl font-black text-slate-900 mt-2 tracking-tight group-hover:text-cyan-600 transition-colors">{{ $totalDesa }}</h3>
                <div class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 rounded-full bg-cyan-50 text-cyan-800 border border-cyan-100 font-extrabold text-xs sm:text-sm">
                    <svg class="w-4.5 h-4.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    <span>Cakupan Wilayah</span>
                </div>
            </div>
            <div class="w-18 h-18 rounded-2xl bg-gradient-to-tr from-cyan-500 to-teal-600 text-white flex items-center justify-center flex-shrink-0 shadow-lg shadow-cyan-500/30 group-hover:scale-105 transition-transform p-4">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
        </div>

        <!-- DISTRIBUSI Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm hover:shadow-xl hover-lift transition-all duration-300 flex items-center justify-between group">
            <div>
                <p class="text-xs sm:text-sm font-black text-slate-400 uppercase tracking-widest">TOTAL DISTRIBUSI</p>
                <h3 class="text-4xl lg:text-5xl font-black text-slate-900 mt-2 tracking-tight group-hover:text-emerald-600 transition-colors">{{ $totalDistribusi }}</h3>
                <div class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-100 font-extrabold text-xs sm:text-sm">
                    <svg class="w-4.5 h-4.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Telah Disalurkan</span>
                </div>
            </div>
            <div class="w-18 h-18 rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-600 text-white flex items-center justify-center flex-shrink-0 shadow-lg shadow-emerald-500/30 group-hover:scale-105 transition-transform p-4">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </div>
        </div>

        <!-- JENIS BANTUAN Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm hover:shadow-xl hover-lift transition-all duration-300 flex items-center justify-between group">
            <div>
                <p class="text-xs sm:text-sm font-black text-slate-400 uppercase tracking-widest">JENIS BANTUAN</p>
                <h3 class="text-4xl lg:text-5xl font-black text-slate-900 mt-2 tracking-tight group-hover:text-amber-600 transition-colors">{{ $totalJenisBantuan }}</h3>
                <div class="inline-flex items-center gap-1.5 mt-3 px-4 py-2 rounded-full bg-amber-50 text-amber-900 border border-amber-100 font-extrabold text-xs sm:text-sm">
                    <svg class="w-4.5 h-4.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Varian Bantuan</span>
                </div>
            </div>
            <div class="w-18 h-18 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-600 text-white flex items-center justify-center flex-shrink-0 shadow-lg shadow-amber-500/30 group-hover:scale-105 transition-transform p-4">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Interactive Data Visualization Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Chart 1: Distribusi per Jenis Bantuan (Bar Chart) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-7 md:p-8 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6 border-b border-slate-100">
                <div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Distribusi per Jenis Bantuan</h3>
                    <p class="text-xs sm:text-sm font-semibold text-slate-500 mt-0.5">Frekuensi penyaluran bantuan sarana dan prasarana perikanan</p>
                </div>
                <span class="px-3.5 py-1.5 rounded-xl bg-sky-50 text-sky-700 text-xs font-black uppercase tracking-wider self-start sm:self-auto border border-sky-100">
                    Statistik Penyaluran
                </span>
            </div>
            <div class="mt-6 h-64 sm:h-72 relative">
                <canvas id="bantuanChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Persebaran Kelompok per Kecamatan (Doughnut Chart) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-7 md:p-8 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6 border-b border-slate-100">
                <div>
                    <h3 class="text-xl font-black text-slate-900 tracking-tight">Persebaran Kelompok Binaan</h3>
                    <p class="text-xs sm:text-sm font-semibold text-slate-500 mt-0.5">Proporsi kelompok nelayan per kecamatan</p>
                </div>
                <span class="px-3.5 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-black uppercase tracking-wider self-start sm:self-auto border border-emerald-100">
                    Sebaran Wilayah
                </span>
            </div>
            <div class="mt-6 h-64 sm:h-72 relative flex items-center justify-center">
                <canvas id="kecamatanChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Data Tables Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Left Table: Kelompok Terbaru -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-sky-500 ring-4 ring-sky-100"></div>
                    <h3 class="font-extrabold text-slate-900 text-xl md:text-2xl">Kelompok Terbaru</h3>
                </div>
                <a href="{{ route('kelompok.index') }}" class="text-xs sm:text-sm font-black text-sky-600 hover:text-sky-800 flex items-center gap-1 transition-colors uppercase tracking-wider">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100/70 border-b border-slate-200/70 text-xs sm:text-sm font-black text-slate-500 uppercase tracking-wider">
                            <th class="py-5 px-8">NAMA KELOMPOK</th>
                            <th class="py-5 px-8">JENIS KELOMPOK</th>
                            <th class="py-5 px-8 text-right">STATUS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-base sm:text-lg">
                        @forelse($recentKelompoks as $kelompok)
                            <tr class="hover:bg-sky-50/40 transition-colors">
                                <td class="py-6 px-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-800 flex items-center justify-center font-black text-base flex-shrink-0 border border-sky-200">
                                            {{ strtoupper(substr($kelompok->nama_kelompok, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="font-extrabold text-slate-900 text-base sm:text-lg">{{ $kelompok->nama_kelompok }}</p>
                                            <p class="text-xs sm:text-sm font-bold font-mono text-slate-400 mt-0.5">{{ $kelompok->no_register }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-8">
                                    @if($kelompok->jenis_kelompok == 'Nelayan')
                                        <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-sky-100 text-sky-800 border border-sky-200">
                                            Nelayan
                                        </span>
                                    @elseif($kelompok->jenis_kelompok == 'Pengolahan Hasil Ikan')
                                        <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-amber-100 text-amber-900 border border-amber-200">
                                            Pengolahan Hasil Ikan
                                        </span>
                                    @else
                                        <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-cyan-100 text-cyan-800 border border-cyan-200">
                                            Budidaya Ikan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-6 px-8 text-right">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                        {{ $kelompok->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-12 text-center text-slate-400 text-base sm:text-lg font-semibold">Belum ada data kelompok perikanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Table: Distribusi Bantuan Terbaru -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden flex flex-col">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
                <div class="flex items-center gap-3">
                    <div class="w-4 h-4 rounded-full bg-emerald-500 ring-4 ring-emerald-100"></div>
                    <h3 class="font-extrabold text-slate-900 text-xl md:text-2xl">Distribusi Terbaru</h3>
                </div>
                <a href="{{ route('distribusi.index') }}" class="text-xs sm:text-sm font-black text-sky-600 hover:text-sky-800 flex items-center gap-1 transition-colors uppercase tracking-wider">
                    <span>Lihat Semua</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100/70 border-b border-slate-200/70 text-xs sm:text-sm font-black text-slate-500 uppercase tracking-wider">
                            <th class="py-5 px-8">TANGGAL</th>
                            <th class="py-5 px-8">KELOMPOK</th>
                            <th class="py-5 px-8">BANTUAN</th>
                            <th class="py-5 px-8 text-right">ASAL</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-base sm:text-lg">
                        @forelse($recentDistribusis as $dist)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="py-6 px-8 font-extrabold text-slate-600 whitespace-nowrap text-sm sm:text-base">
                                    {{ $dist->tanggal ? $dist->tanggal->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-6 px-8 font-extrabold text-slate-900 whitespace-nowrap text-base sm:text-lg">
                                    {{ $dist->kelompok->nama_kelompok ?? '-' }}
                                </td>
                                <td class="py-6 px-8 whitespace-nowrap">
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-sky-100 text-sky-800 border border-sky-200">
                                        {{ $dist->jenisBantuan->nama_bantuan ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-6 px-8 text-right whitespace-nowrap">
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                        {{ $dist->asal_bantuan }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-slate-400 text-base sm:text-lg font-semibold">Belum ada data distribusi bantuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Formal Greeting without Emojis
        const hour = new Date().getHours();
        const greetingEl = document.getElementById('greeting-text');
        if (greetingEl) {
            let timeGreeting = 'Selamat Datang';
            if (hour >= 4 && hour < 11) {
                timeGreeting = 'Selamat Pagi';
            } else if (hour >= 11 && hour < 15) {
                timeGreeting = 'Selamat Siang';
            } else if (hour >= 15 && hour < 18) {
                timeGreeting = 'Selamat Sore';
            } else {
                timeGreeting = 'Selamat Malam';
            }
            const name = "{{ Auth::user()->name ?? 'Administrator' }}";
            const role = "{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Petugas' }}";
            greetingEl.textContent = `${timeGreeting}, ${name} (${role})!`;
        }

        // Chart 1: Distribusi per Jenis Bantuan (Bar Chart)
        const ctxBantuan = document.getElementById('bantuanChart');
        if (ctxBantuan) {
            const bantuanLabels = @json($chartBantuanLabels ?? []);
            const bantuanValues = @json($chartBantuanValues ?? []);

            new Chart(ctxBantuan, {
                type: 'bar',
                data: {
                    labels: bantuanLabels.length > 0 ? bantuanLabels : ['Belum Ada Data'],
                    datasets: [{
                        label: 'Jumlah Distribusi',
                        data: bantuanValues.length > 0 ? bantuanValues : [0],
                        backgroundColor: '#0284c7',
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#071527',
                            padding: 12,
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 12 },
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: { weight: '600' }
                            },
                            grid: {
                                color: '#f1f5f9'
                            }
                        },
                        x: {
                            ticks: {
                                font: { weight: '600' },
                                maxRotation: 25,
                                minRotation: 0
                            },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Chart 2: Persebaran Kelompok per Kecamatan (Doughnut Chart)
        const ctxKecamatan = document.getElementById('kecamatanChart');
        if (ctxKecamatan) {
            const kecLabels = @json($chartKecamatanLabels ?? []);
            const kecValues = @json($chartKecamatanValues ?? []);

            new Chart(ctxKecamatan, {
                type: 'doughnut',
                data: {
                    labels: kecLabels.length > 0 ? kecLabels : ['Belum Ada Data'],
                    datasets: [{
                        data: kecValues.length > 0 ? kecValues : [1],
                        backgroundColor: [
                            '#0284c7',
                            '#0d9488',
                            '#02659b',
                            '#6366f1',
                            '#f59e0b',
                            '#10b981'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 14,
                                font: { size: 11, weight: '700' }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#071527',
                            padding: 12,
                            cornerRadius: 8
                        }
                    },
                    cutout: '68%'
                }
            });
        }
    });
</script>
@endpush
@endsection
