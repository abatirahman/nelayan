@extends('layouts.app')

@section('title', 'Jenis Bantuan Perikanan')

@section('content')
<div class="space-y-8">

    <!-- Page Header & Action Bar -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Jenis Bantuan Perikanan</h1>
            <p class="text-base font-medium text-slate-500 mt-1">Master komoditas dan sarana yang dapat disalurkan kepada nelayan</p>
        </div>

        <!-- Search Bar & Tambah Button Container (Sejajar/Berdampingan) -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form action="{{ route('jenis-bantuan.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1 sm:w-72">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari jenis bantuan, satuan..." 
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 text-sm font-semibold text-slate-900 transition-all bg-white shadow-sm">
                </div>
                <button type="submit" class="px-4 py-3 bg-[#071527] hover:bg-[#040e1b] text-white font-extrabold text-sm rounded-2xl shadow-sm flex items-center gap-1.5 transition-all">
                    <span>Cari</span>
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('jenis-bantuan.index') }}" class="px-3.5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm rounded-2xl border border-slate-200 flex items-center gap-1 transition-all" title="Reset Pencarian">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            @if(Auth::user()->isAdmin())
            <button onclick="document.getElementById('modal-tambah-bantuan').classList.remove('hidden')" 
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-sm shadow-md transition-all active:scale-[0.98] whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Jenis Bantuan</span>
            </button>
            @endif
        </div>
    </div>

    <!-- Alert Error Validasi -->
    @if($errors->any())
        <div class="p-5 md:p-6 rounded-3xl bg-rose-50 border-2 border-rose-200 text-rose-950 flex items-start gap-4 shadow-sm animate-fade-in">
            <div class="w-10 h-10 rounded-2xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div class="flex-1">
                <p class="text-xs font-black text-rose-700 uppercase tracking-wider">Gagal Menyimpan Data</p>
                <ul class="mt-1 list-disc list-inside text-sm font-bold text-rose-900 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-4 border-b border-slate-100 bg-slate-50/60 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            @if(request()->filled('search'))
                <span class="text-sm font-extrabold text-slate-700">
                    Menampilkan {{ $jenisBantuans->total() }} hasil untuk kata kunci &ldquo;<span class="text-sky-600">{{ request('search') }}</span>&rdquo;
                </span>
                <a href="{{ route('jenis-bantuan.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-800 hover:underline">
                    &larr; Tampilkan Semua Data
                </a>
            @else
                <span class="text-sm font-bold text-slate-600">Total {{ $jenisBantuans->total() }} jenis bantuan tersedia</span>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7">NO</th>
                        <th class="py-5 px-7">NAMA BANTUAN</th>
                        <th class="py-5 px-7 text-center">SATUAN</th>
                        <th class="py-5 px-7">KETERANGAN</th>
                        @if(Auth::user()->isAdmin())
                        <th class="py-5 px-7 text-center">AKSI</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-base">
                    @forelse($jenisBantuans as $index => $jb)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="py-6 px-7 font-extrabold text-slate-400 text-sm">
                                {{ $jenisBantuans->firstItem() + $index }}
                            </td>
                            <td class="py-6 px-7 font-black text-slate-900 text-base sm:text-lg">
                                {{ $jb->nama_bantuan }}
                            </td>
                            <td class="py-6 px-7 text-center">
                                <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold uppercase tracking-wider bg-slate-800 text-white shadow-sm inline-block">
                                    {{ $jb->satuan }}
                                </span>
                            </td>
                            <td class="py-6 px-7 font-semibold text-slate-700 text-base sm:text-lg">
                                {{ $jb->keterangan ?? '-' }}
                            </td>
                            @if(Auth::user()->isAdmin())
                            <td class="py-6 px-7 text-center">
                                <div class="inline-flex items-center gap-2.5">
                                    <button onclick="editBantuan({{ json_encode($jb) }})" class="px-4 py-2.5 rounded-xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('jenis-bantuan.destroy', $jb->id) }}" method="POST" class="form-delete" data-confirm-title="Hapus Jenis Bantuan?" data-confirm-text="Apakah Anda yakin ingin menghapus {{ $jb->nama_bantuan }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2.5 rounded-xl border-2 border-rose-200 text-rose-700 hover:bg-rose-50 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->isAdmin() ? 5 : 4 }}" class="py-16 text-center">
                                <div class="max-w-md mx-auto space-y-3">
                                    <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center border border-slate-200 shadow-inner">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </div>
                                    <p class="text-lg font-black text-slate-800">
                                        Tidak ada data yang sesuai dengan pencarian.
                                    </p>
                                    <p class="text-sm text-slate-500 font-medium">
                                        {{ request()->filled('search') ? 'Coba gunakan kata kunci lain atau bersihkan filter pencarian.' : 'Belum ada master jenis bantuan yang tersimpan di sistem.' }}
                                    </p>
                                    @if(request()->filled('search'))
                                        <a href="{{ route('jenis-bantuan.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition-colors">
                                            Bersihkan Pencarian
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-7 py-5 border-t border-slate-100 bg-slate-50/50">
            {{ $jenisBantuans->links() }}
        </div>
    </div>

</div>

@if(Auth::user()->isAdmin())
<!-- Modal Tambah Jenis Bantuan -->
<div id="modal-tambah-bantuan" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-900 text-xl">Tambah Jenis Bantuan</h3>
            <button onclick="document.getElementById('modal-tambah-bantuan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-2xl font-black">&times;</button>
        </div>
        <form action="{{ route('jenis-bantuan.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Nama Bantuan <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_bantuan" value="{{ old('nama_bantuan') }}" required placeholder="Contoh: Mesin Tempel" 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('nama_bantuan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('nama_bantuan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Satuan <span class="text-rose-600">*</span></label>
                <input type="text" name="satuan" value="{{ old('satuan') }}" required placeholder="Contoh: Unit / Liter / Paket" 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('satuan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('satuan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Rincian deskripsi bantuan..." 
                          class="w-full px-5 py-3.5 rounded-2xl border-2 border-slate-200 text-base font-bold text-slate-900 focus:border-sky-600">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-tambah-bantuan').classList.add('hidden')" class="px-6 py-3.5 rounded-2xl border-2 border-slate-300 text-slate-800 text-sm font-extrabold">Batal</button>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-ocean-900 text-white text-sm font-extrabold hover:bg-ocean-950 shadow-lg">Simpan Bantuan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jenis Bantuan -->
<div id="modal-edit-bantuan" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-900 text-xl">Edit Jenis Bantuan</h3>
            <button onclick="document.getElementById('modal-edit-bantuan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-2xl font-black">&times;</button>
        </div>
        <form id="form-edit-bantuan" action="" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Nama Bantuan <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_bantuan" id="edit_nama_bantuan" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('nama_bantuan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('nama_bantuan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Satuan <span class="text-rose-600">*</span></label>
                <input type="text" name="satuan" id="edit_satuan" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('satuan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('satuan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Keterangan</label>
                <textarea name="keterangan" id="edit_keterangan" rows="3" class="w-full px-5 py-3.5 rounded-2xl border-2 border-slate-200 text-base font-bold text-slate-900 focus:border-sky-600"></textarea>
                @error('keterangan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-bantuan').classList.add('hidden')" class="px-6 py-3.5 rounded-2xl border-2 border-slate-300 text-slate-800 text-sm font-extrabold">Batal</button>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-ocean-900 text-white text-sm font-extrabold hover:bg-ocean-950 shadow-lg">Perbarui Bantuan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function editBantuan(jb) {
        document.getElementById('form-edit-bantuan').action = '/jenis-bantuan/' + jb.id;
        document.getElementById('edit_nama_bantuan').value = jb.nama_bantuan;
        document.getElementById('edit_satuan').value = jb.satuan;
        document.getElementById('edit_keterangan').value = jb.keterangan || '';
        document.getElementById('modal-edit-bantuan').classList.remove('hidden');
    }

    @if($errors->any() && old('_method') !== 'PUT')
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('modal-tambah-bantuan').classList.remove('hidden');
        });
    @endif
</script>
@endpush
@endif
@endsection
