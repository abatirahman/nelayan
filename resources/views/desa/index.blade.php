@extends('layouts.app')

@section('title', 'Data Wilayah Desa')

@section('content')
<div class="space-y-8">

    <!-- Page Header & Action Bar -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Data Wilayah Desa</h1>
            <p class="text-base font-medium text-slate-500 mt-1">Cakupan wilayah desa dan kecamatan terdata di Kabupaten Bengkalis</p>
        </div>
        
        <!-- Search Bar & Tambah Button Container (Sejajar/Berdampingan) -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            <form action="{{ route('desa.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1 sm:w-72">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari desa atau kecamatan..." 
                           class="w-full pl-10 pr-4 py-3 rounded-2xl border border-slate-300 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 text-sm font-semibold text-slate-900 transition-all bg-white shadow-sm">
                </div>
                <button type="submit" class="px-4 py-3 bg-[#071527] hover:bg-[#040e1b] text-white font-extrabold text-sm rounded-2xl shadow-sm flex items-center gap-1.5 transition-all">
                    <span>Cari</span>
                </button>
                @if(request()->filled('search'))
                    <a href="{{ route('desa.index') }}" class="px-3.5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm rounded-2xl border border-slate-200 flex items-center gap-1 transition-all" title="Reset Pencarian">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Reset</span>
                    </a>
                @endif
            </form>

            @if(Auth::user()->isAdmin())
            <button onclick="document.getElementById('modal-tambah-desa').classList.remove('hidden')" 
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-sm shadow-md transition-all active:scale-[0.98] whitespace-nowrap">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Desa</span>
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
                    Menampilkan {{ $desas->total() }} hasil untuk kata kunci &ldquo;<span class="text-sky-600">{{ request('search') }}</span>&rdquo;
                </span>
                <a href="{{ route('desa.index') }}" class="text-xs font-bold text-sky-600 hover:text-sky-800 hover:underline">
                    &larr; Tampilkan Semua Data
                </a>
            @else
                <span class="text-sm font-bold text-slate-600">Total {{ $desas->total() }} desa terdaftar</span>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7">NO</th>
                        <th class="py-5 px-7">NAMA DESA</th>
                        <th class="py-5 px-7">KECAMATAN</th>
                        <th class="py-5 px-7">KABUPATEN</th>
                        @if(Auth::user()->isAdmin())
                        <th class="py-5 px-7 text-center">AKSI</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-base">
                    @forelse($desas as $index => $desa)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="py-6 px-7 font-extrabold text-slate-400 text-sm">
                                {{ $desas->firstItem() + $index }}
                            </td>
                            <td class="py-6 px-7 font-black text-slate-900 text-base sm:text-lg">
                                {{ Str::title($desa->nama_desa) }}
                            </td>
                            <td class="py-6 px-7 font-bold text-slate-700 text-base sm:text-lg">
                                {{ Str::title($desa->kecamatan) }}
                            </td>
                            <td class="py-6 px-7 font-bold text-slate-700 text-base sm:text-lg">
                                {{ Str::title($desa->kabupaten) }}
                            </td>
                            @if(Auth::user()->isAdmin())
                            <td class="py-6 px-7 text-center">
                                <div class="inline-flex items-center gap-2.5">
                                    <button onclick="editDesa({{ json_encode($desa) }})" class="px-4 py-2.5 rounded-xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('desa.destroy', $desa->id) }}" method="POST" class="form-delete" data-confirm-title="Hapus Data Desa?" data-confirm-text="Apakah Anda yakin ingin menghapus data desa {{ Str::title($desa->nama_desa) }}?">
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
                                        {{ request()->filled('search') ? 'Coba gunakan kata kunci lain atau bersihkan filter pencarian.' : 'Belum ada data desa yang tersimpan di sistem.' }}
                                    </p>
                                    @if(request()->filled('search'))
                                        <a href="{{ route('desa.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-xs transition-colors">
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
        <div class="px-7 py-4.5 border-t border-slate-100 bg-slate-50/50">
            {{ $desas->links() }}
        </div>
    </div>

</div>

@if(Auth::user()->isAdmin())
<!-- Modal Tambah Desa -->
<div id="modal-tambah-desa" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-900 text-xl">Tambah Wilayah Desa</h3>
            <button onclick="document.getElementById('modal-tambah-desa').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-2xl font-black">&times;</button>
        </div>
        <form action="{{ route('desa.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Nama Desa <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_desa" value="{{ old('nama_desa') }}" required placeholder="Contoh: Kelapapati" 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('nama_desa') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('nama_desa')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Kecamatan <span class="text-rose-600">*</span></label>
                <input type="text" name="kecamatan" value="{{ old('kecamatan', 'Kec. Bengkalis') }}" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('kecamatan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('kecamatan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Kabupaten <span class="text-rose-600">*</span></label>
                <input type="text" name="kabupaten" value="{{ old('kabupaten', 'Kab. Bengkalis') }}" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('kabupaten') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('kabupaten')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-tambah-desa').classList.add('hidden')" class="px-6 py-3.5 rounded-2xl border-2 border-slate-300 text-slate-800 text-sm font-extrabold">Batal</button>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-ocean-900 text-white text-sm font-extrabold hover:bg-ocean-950 shadow-lg">Simpan Desa</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Desa -->
<div id="modal-edit-desa" class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-md hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 w-full max-w-lg shadow-2xl space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-900 text-xl">Edit Wilayah Desa</h3>
            <button onclick="document.getElementById('modal-edit-desa').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-2xl font-black">&times;</button>
        </div>
        <form id="form-edit-desa" action="" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Nama Desa <span class="text-rose-600">*</span></label>
                <input type="text" name="nama_desa" id="edit_nama_desa" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('nama_desa') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('nama_desa')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Kecamatan <span class="text-rose-600">*</span></label>
                <input type="text" name="kecamatan" id="edit_kecamatan" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('kecamatan') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('kecamatan')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2">Kabupaten <span class="text-rose-600">*</span></label>
                <input type="text" name="kabupaten" id="edit_kabupaten" required 
                       class="w-full px-5 py-3.5 rounded-2xl border-2 {{ $errors->has('kabupaten') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-200' }} text-base font-bold text-slate-900 focus:border-sky-600">
                @error('kabupaten')
                    <span class="text-xs font-bold text-rose-600 mt-1.5 block">{{ $message }}</span>
                @enderror
            </div>
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('modal-edit-desa').classList.add('hidden')" class="px-6 py-3.5 rounded-2xl border-2 border-slate-300 text-slate-800 text-sm font-extrabold">Batal</button>
                <button type="submit" class="px-6 py-3.5 rounded-2xl bg-ocean-900 text-white text-sm font-extrabold hover:bg-ocean-950 shadow-lg">Perbarui Desa</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function editDesa(desa) {
        document.getElementById('form-edit-desa').action = '/desa/' + desa.id;
        document.getElementById('edit_nama_desa').value = desa.nama_desa;
        document.getElementById('edit_kecamatan').value = desa.kecamatan;
        document.getElementById('edit_kabupaten').value = desa.kabupaten;
        document.getElementById('modal-edit-desa').classList.remove('hidden');
    }

    @if($errors->any() && old('_method') !== 'PUT')
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('modal-tambah-desa').classList.remove('hidden');
        });
    @endif
</script>
@endpush
@endif
@endsection
