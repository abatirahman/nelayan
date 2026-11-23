@extends('layouts.app')

@section('title', 'Data Kelompok Perikanan')

@section('content')
<div class="space-y-8">

    <!-- Page Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Data Kelompok Perikanan</h1>
            <p class="text-base font-semibold text-slate-500 mt-1">Kabupaten Bengkalis &mdash; Kelompok nelayan, budidaya, dan pengolahan hasil ikan</p>
        </div>
        <a href="{{ route('kelompok.create') }}" class="inline-flex items-center gap-2 px-6 py-4 rounded-2xl bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-700 hover:to-blue-800 text-white font-black text-base shadow-md shadow-sky-900/10 transition-all active:scale-[0.98] hover-lift">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Kelompok</span>
        </a>
    </div>

    <!-- Filter & Search Card -->
    <div class="bg-white rounded-3xl p-7 border border-slate-200/90 shadow-sm">
        <form action="{{ route('kelompok.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-5">
            <!-- Search -->
            <div class="lg:col-span-4 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kelompok, no register, alamat..." 
                       class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-slate-300 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 text-base font-semibold text-slate-900 transition-all">
            </div>

            <!-- Dropdown Jenis -->
            <div class="lg:col-span-2">
                <select name="jenis_kelompok" class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-sky-500 text-base font-bold text-slate-800">
                    <option value="Semua Jenis" {{ request('jenis_kelompok') == 'Semua Jenis' ? 'selected' : '' }}>Semua Jenis</option>
                    <option value="Nelayan" {{ request('jenis_kelompok') == 'Nelayan' ? 'selected' : '' }}>Nelayan</option>
                    <option value="Pengolahan Hasil Ikan" {{ request('jenis_kelompok') == 'Pengolahan Hasil Ikan' ? 'selected' : '' }}>Pengolahan Hasil Ikan</option>
                    <option value="Budidaya Ikan" {{ request('jenis_kelompok') == 'Budidaya Ikan' ? 'selected' : '' }}>Budidaya Ikan</option>
                </select>
            </div>

            <!-- Dropdown Status -->
            <div class="lg:col-span-2">
                <select name="status" class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-sky-500 text-base font-bold text-slate-800">
                    <option value="Semua Status" {{ request('status') == 'Semua Status' ? 'selected' : '' }}>Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <!-- Dropdown Desa -->
            <div class="lg:col-span-2">
                <select name="desa_id" class="w-full px-4 py-3.5 rounded-2xl border border-slate-300 focus:border-sky-500 text-base font-bold text-slate-800">
                    <option value="Semua Desa">Semua Desa</option>
                    @foreach($desas as $d)
                        <option value="{{ $d->id }}" {{ request('desa_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_desa }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Button -->
            <div class="lg:col-span-2">
                <button type="submit" class="w-full py-3.5 px-6 bg-[#071527] hover:bg-[#040e1b] text-white font-black text-base rounded-2xl shadow-sm flex items-center justify-center gap-2 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
            <span class="text-sm font-extrabold text-slate-700 uppercase tracking-wider">Menampilkan {{ $kelompoks->total() }} kelompok terdaftar</span>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7">NO</th>
                        <th class="py-5 px-7">NO. REGISTER</th>
                        <th class="py-5 px-7">NAMA KELOMPOK</th>
                        <th class="py-5 px-7">ALAMAT / DESA</th>
                        <th class="py-5 px-7">JENIS KELOMPOK</th>
                        <th class="py-5 px-7">STATUS</th>
                        <th class="py-5 px-7 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-base">
                    @forelse($kelompoks as $index => $kelompok)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="py-6 px-7 font-extrabold text-slate-400 text-sm">
                                {{ $kelompoks->firstItem() + $index }}
                            </td>
                            <td class="py-6 px-7 font-bold">
                                <span class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-900 font-mono text-sm font-extrabold border border-slate-200 inline-block shadow-2xs">
                                    {{ $kelompok->no_register }}
                                </span>
                            </td>
                            <td class="py-6 px-7 max-w-xs">
                                <p class="font-black text-slate-900 text-base sm:text-lg uppercase leading-snug tracking-tight mb-2">{{ $kelompok->nama_kelompok }}</p>
                                @if($kelompok->no_hp)
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-sky-50 text-sky-800 border border-sky-100 font-bold text-xs sm:text-sm">
                                        <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                        <span>{{ $kelompok->no_hp }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-6 px-7 max-w-xs">
                                @php
                                    $cleanAlamat = trim($kelompok->alamat ?? '');
                                @endphp
                                @if($cleanAlamat !== '' && $cleanAlamat !== '-')
                                    <p class="font-bold text-slate-900 text-sm sm:text-base leading-relaxed">{{ $cleanAlamat }}</p>
                                @endif
                                @if($kelompok->desa)
                                    <div class="inline-flex items-center gap-1.5 {{ ($cleanAlamat !== '' && $cleanAlamat !== '-') ? 'mt-2' : '' }} px-3 py-1.5 rounded-xl text-xs sm:text-sm font-extrabold bg-sky-50 text-sky-900 border border-sky-200/80 shadow-2xs">
                                        <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Desa {{ Str::title($kelompok->desa->nama_desa) }}</span>
                                    </div>
                                @elseif($cleanAlamat === '' || $cleanAlamat === '-')
                                    <span class="text-slate-400 font-bold text-sm">-</span>
                                @endif
                            </td>
                            <td class="py-6 px-7">
                                @if($kelompok->jenis_kelompok == 'Nelayan')
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-sky-600 text-white shadow-sm">
                                        Nelayan
                                    </span>
                                @elseif($kelompok->jenis_kelompok == 'Pengolahan Hasil Ikan')
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-amber-500 text-white shadow-sm">
                                        Pengolahan Hasil Ikan
                                    </span>
                                @else
                                    <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-cyan-600 text-white shadow-sm">
                                        Budidaya Ikan
                                    </span>
                                @endif
                            </td>
                            <td class="py-6 px-7">
                                @if($kelompok->status == 'Aktif')
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-extrabold bg-rose-100 text-rose-800 border border-rose-200">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-6 px-7 text-center">
                                <div class="inline-flex items-center gap-2.5">
                                    <a href="{{ route('kelompok.edit', $kelompok->id) }}" class="px-4 py-2.5 rounded-xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    @if(Auth::user()->hasAdminAccess())
                                    <form action="{{ route('kelompok.destroy', $kelompok->id) }}" method="POST" class="form-delete" data-confirm-title="Hapus Data Kelompok?" data-confirm-text="Apakah Anda yakin ingin menghapus kelompok {{ $kelompok->nama_kelompok }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2.5 rounded-xl border-2 border-rose-200 text-rose-700 hover:bg-rose-50 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-14">
                            @if(collect(request()->except('page'))->filter()->isNotEmpty())
                                <x-empty-state icon="search" title="Tidak ada hasil yang cocok" message="Coba ubah kata kunci atau bersihkan filter pencarian." :reset-url="route('kelompok.index')" />
                            @else
                                <x-empty-state icon="users" title="Belum ada data kelompok perikanan" message="Data akan tampil di sini setelah ditambahkan." action-url="{{ route('kelompok.create') }}" action-label="Tambah Kelompok" />
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-7 py-5 border-t border-slate-100 bg-slate-50/50">
            {{ $kelompoks->links() }}
        </div>
    </div>

</div>
@endsection

