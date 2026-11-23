@extends('layouts.app')

@section('title', 'Distribusi Bantuan')

@section('content')
<div class="space-y-8">

    <!-- Page Header & Action Buttons -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Distribusi Bantuan Perikanan</h1>
            <p class="text-sm font-semibold text-slate-500 mt-1">Riwayat penyaluran bantuan kepada kelompok nelayan, budidaya, dan pengolahan</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('distribusi.export', request()->query()) }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 hover:from-emerald-700 hover:to-teal-800 text-white font-extrabold text-sm shadow-md shadow-emerald-900/10 transition-all active:scale-[0.98] hover-lift">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('distribusi.create') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-700 hover:to-blue-800 text-white font-extrabold text-sm shadow-md shadow-sky-900/10 transition-all active:scale-[0.98] hover-lift">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Catat Distribusi</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Card -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm">
        <form action="{{ route('distribusi.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4">
            <!-- Search -->
            <div class="lg:col-span-4 relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama kelompok, no register..." 
                       class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 text-sm font-semibold text-slate-900 transition-all">
            </div>

            <!-- Asal Bantuan -->
            <div class="lg:col-span-2">
                <select name="asal_bantuan" class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 text-sm font-bold text-slate-800">
                    <option value="Semua Asal" {{ request('asal_bantuan') == 'Semua Asal' ? 'selected' : '' }}>Semua Sumber Asal</option>
                    <option value="Pemerintah Desa" {{ request('asal_bantuan') == 'Pemerintah Desa' ? 'selected' : '' }}>Pemerintah Desa</option>
                    <option value="Pemerintah Kabupaten Bengkalis" {{ request('asal_bantuan') == 'Pemerintah Kabupaten Bengkalis' ? 'selected' : '' }}>Pemerintah Kabupaten Bengkalis</option>
                    <option value="Pemerintah Provinsi Riau" {{ request('asal_bantuan') == 'Pemerintah Provinsi Riau' ? 'selected' : '' }}>Pemerintah Provinsi Riau</option>
                    <option value="Kementerian Kelautan dan Perikanan" {{ request('asal_bantuan') == 'Kementerian Kelautan dan Perikanan' ? 'selected' : '' }}>Kementerian Kelautan dan Perikanan</option>
                </select>
            </div>

            <!-- Tahun -->
            <div class="lg:col-span-2">
                <select name="tahun" class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 text-sm font-bold text-slate-800">
                    <option value="Semua Tahun">Semua Tahun</option>
                    @foreach($tahuns as $t)
                        <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Jenis Bantuan -->
            <div class="lg:col-span-2">
                <select name="jenis_bantuan_id" class="w-full px-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 text-sm font-bold text-slate-800">
                    <option value="Semua Jenis">Semua Jenis</option>
                    @foreach($jenisBantuans as $jb)
                        <option value="{{ $jb->id }}" {{ request('jenis_bantuan_id') == $jb->id ? 'selected' : '' }}>{{ $jb->nama_bantuan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Button -->
            <div class="lg:col-span-2">
                <button type="submit" class="w-full py-3 px-5 bg-[#071527] hover:bg-[#040e1b] text-white font-extrabold text-sm rounded-2xl shadow-sm flex items-center justify-center gap-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between">
            <span class="text-sm font-extrabold text-slate-700 uppercase tracking-wider">Menampilkan {{ $distribusis->total() }} data distribusi</span>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7">NO</th>
                        <th class="py-5 px-7">NAMA KELOMPOK</th>
                        <th class="py-5 px-7">ALAMAT / DESA</th>
                        <th class="py-5 px-7">JENIS BANTUAN</th>
                        <th class="py-5 px-7">JUMLAH</th>
                        <th class="py-5 px-7">ASAL BANTUAN</th>
                        <th class="py-5 px-7">TAHUN</th>
                        <th class="py-5 px-7 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-base">
                    @forelse($distribusis as $index => $dist)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="py-6 px-7 font-extrabold text-slate-400 text-sm">
                                {{ $distribusis->firstItem() + $index }}
                            </td>
                            <td class="py-6 px-7 max-w-xs">
                                <p class="font-black text-slate-900 text-base uppercase leading-snug tracking-tight mb-2">{{ $dist->kelompok->nama_kelompok ?? '-' }}</p>
                                @if($dist->kelompok)
                                    <span class="inline-block px-3 py-1 rounded-xl bg-slate-100 text-slate-800 font-mono text-xs sm:text-sm font-extrabold border border-slate-200/90 shadow-2xs">
                                        {{ $dist->kelompok->no_register }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-6 px-7 max-w-xs">
                                @php
                                    $cleanAlamat = trim($dist->kelompok->alamat ?? '');
                                @endphp
                                @if($cleanAlamat !== '' && $cleanAlamat !== '-')
                                    <p class="font-bold text-slate-900 text-sm sm:text-base leading-relaxed">{{ $cleanAlamat }}</p>
                                @endif
                                @if($dist->kelompok && $dist->kelompok->desa)
                                    <div class="inline-flex items-center gap-1.5 {{ ($cleanAlamat !== '' && $cleanAlamat !== '-') ? 'mt-2' : '' }} px-3 py-1.5 rounded-xl text-xs sm:text-sm font-extrabold bg-sky-50 text-sky-900 border border-sky-200/80 shadow-2xs">
                                        <svg class="w-4 h-4 text-sky-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span>Desa {{ Str::title($dist->kelompok->desa->nama_desa) }}</span>
                                    </div>
                                @elseif($cleanAlamat === '' || $cleanAlamat === '-')
                                    <span class="text-slate-400 font-bold text-sm">-</span>
                                @endif
                            </td>
                            <td class="py-6 px-7 max-w-xs">
                                <span class="inline-flex px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-sky-100 text-sky-900 border border-sky-200 shadow-2xs">
                                    {{ $dist->jenisBantuan->nama_bantuan ?? '-' }}
                                </span>
                                @if(!empty($dist->kelengkapan) && is_array($dist->kelengkapan))
                                    @php
                                        $kelengkapanAll = array_values($dist->kelengkapan);
                                        $kelengkapanVisible = array_slice($kelengkapanAll, 0, 2);
                                        $kelengkapanHidden = count($kelengkapanAll) - count($kelengkapanVisible);
                                    @endphp
                                    <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                        @foreach($kelengkapanVisible as $item)
                                            <span class="inline-flex items-center gap-1 max-w-[11rem] px-2.5 py-1 rounded-lg text-xs font-extrabold bg-amber-50 text-amber-800 border border-amber-200/90 shadow-2xs" title="{{ $item }}">
                                                <svg class="w-3 h-3 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                                <span class="truncate">{{ $item }}</span>
                                            </span>
                                        @endforeach
                                        @if($kelengkapanHidden > 0)
                                            <button type="button"
                                                    class="btn-kelengkapan-more inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-extrabold bg-slate-800 text-white hover:bg-slate-700 transition-colors cursor-pointer"
                                                    data-title="{{ $dist->kelompok->nama_kelompok ?? 'Kelompok' }} — {{ $dist->jenisBantuan->nama_bantuan ?? '' }}"
                                                    data-items="{{ json_encode($kelengkapanAll) }}">
                                                +{{ $kelengkapanHidden }} lainnya
                                            </button>
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td class="py-6 px-7 font-black text-slate-900 text-base whitespace-nowrap">
                                {{ $dist->jumlah }} <span class="font-semibold uppercase tracking-wider text-slate-600 text-xs sm:text-sm">{{ $dist->jenisBantuan->satuan ?? 'UNIT' }}</span>
                            </td>
                            <td class="py-6 px-7">
                                @if(str_contains($dist->asal_bantuan, 'Desa'))
                                    <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                        {{ $dist->asal_bantuan }}
                                    </span>
                                @elseif(str_contains($dist->asal_bantuan, 'Kabupaten'))
                                    <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-indigo-100 text-indigo-900 border border-indigo-200">
                                        {{ $dist->asal_bantuan }}
                                    </span>
                                @elseif(str_contains($dist->asal_bantuan, 'Provinsi'))
                                    <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-sky-100 text-sky-900 border border-sky-200">
                                        {{ $dist->asal_bantuan }}
                                    </span>
                                @else
                                    <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs sm:text-sm font-extrabold bg-amber-100 text-amber-900 border border-amber-200">
                                        {{ $dist->asal_bantuan }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-6 px-7 whitespace-nowrap">
                                <span class="px-3 py-1.5 rounded-xl bg-slate-100 font-black text-slate-900 text-xs sm:text-sm border border-slate-200 inline-block">
                                    {{ $dist->tahun }}
                                </span>
                                <p class="text-xs sm:text-sm font-bold text-slate-500 mt-1.5">
                                    {{ $dist->tanggal ? $dist->tanggal->format('d/m/Y') : '-' }}
                                </p>
                            </td>
                            <td class="py-6 px-7 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('distribusi.edit', $dist->id) }}" class="px-4 py-2.5 rounded-xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    @if(Auth::user()->hasAdminAccess())
                                    <form action="{{ route('distribusi.destroy', $dist->id) }}" method="POST" class="form-delete" data-confirm-title="Hapus Data Distribusi?" data-confirm-text="Apakah Anda yakin ingin menghapus data distribusi bantuan ini?">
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
                        <td colspan="8" class="py-14">
                            @if(collect(request()->except('page'))->filter()->isNotEmpty())
                                <x-empty-state icon="search" title="Tidak ada hasil yang cocok" message="Coba ubah kata kunci atau bersihkan filter pencarian." :reset-url="route('distribusi.index')" />
                            @else
                                <x-empty-state icon="clipboard" title="Belum ada riwayat distribusi bantuan" message="Data akan tampil di sini setelah ditambahkan." action-url="{{ route('distribusi.create') }}" action-label="Catat Distribusi" />
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $distribusis->links() }}
        </div>
    </div>

</div>

<!-- Modal: Daftar lengkap kelengkapan -->
<dialog id="kelengkapanModal" class="m-auto w-[92%] max-w-md rounded-3xl p-0 shadow-2xl backdrop:bg-slate-900/50 backdrop:backdrop-blur-sm">
    <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-100">
        <div>
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Kelengkapan / Spesifikasi</p>
            <h3 id="kelengkapanModalTitle" class="text-base font-black text-slate-900 uppercase leading-snug mt-1"></h3>
        </div>
        <button type="button" id="kelengkapanModalClose" class="text-slate-400 hover:text-slate-700 text-2xl leading-none" aria-label="Tutup">&times;</button>
    </div>
    <ul id="kelengkapanModalList" class="px-6 py-5 max-h-[60vh] overflow-y-auto flex flex-wrap gap-2"></ul>
</dialog>

<script>
    (function () {
        const modal = document.getElementById('kelengkapanModal');
        const title = document.getElementById('kelengkapanModalTitle');
        const list = document.getElementById('kelengkapanModalList');

        document.querySelectorAll('.btn-kelengkapan-more').forEach(function (btn) {
            btn.addEventListener('click', function () {
                title.textContent = btn.dataset.title;
                list.innerHTML = '';
                JSON.parse(btn.dataset.items).forEach(function (item) {
                    const li = document.createElement('li');
                    li.className = 'px-3 py-1.5 rounded-lg text-sm font-extrabold bg-amber-50 text-amber-800 border border-amber-200/90';
                    li.textContent = item;
                    list.appendChild(li);
                });
                modal.showModal();
            });
        });

        document.getElementById('kelengkapanModalClose').addEventListener('click', function () { modal.close(); });
        modal.addEventListener('click', function (e) { if (e.target === modal) modal.close(); });
    })();
</script>
@endsection

