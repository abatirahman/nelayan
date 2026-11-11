@extends('layouts.app')

@section('title', 'Edit Data Kelompok')

@section('breadcrumbs')
<x-breadcrumb :items="[['label' => 'Kelompok Perikanan', 'url' => route('kelompok.index')], ['label' => 'Edit Kelompok']]" />
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Header & Back Button -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit Data Kelompok Perikanan</h1>
            <p class="text-base font-semibold text-slate-600 mt-1">Perbarui data kelompok binaan Dinas Kelautan dan Perikanan</p>
        </div>
        <a href="{{ route('kelompok.index') }}" class="px-5 py-3 rounded-2xl border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-sm inline-flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/90 shadow-md">
        <form action="{{ route('kelompok.update', $kelompok->id) }}" method="POST" class="space-y-7">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                <!-- No. Register -->
                <div>
                    <label for="no_register" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">No. Register <span class="text-rose-600">*</span></label>
                    <input type="text" name="no_register" id="no_register" value="{{ old('no_register', $kelompok->no_register) }}" required
                           class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                    @error('no_register') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Kelompok -->
                <div>
                    <label for="nama_kelompok" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Nama Kelompok <span class="text-rose-600">*</span></label>
                    <input type="text" name="nama_kelompok" id="nama_kelompok" value="{{ old('nama_kelompok', $kelompok->nama_kelompok) }}" required
                           class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                    @error('nama_kelompok') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Jenis Kelompok -->
                <div>
                    <label for="jenis_kelompok" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Jenis Kelompok <span class="text-rose-600">*</span></label>
                    <select name="jenis_kelompok" id="jenis_kelompok" required
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="Nelayan" {{ old('jenis_kelompok', $kelompok->jenis_kelompok) == 'Nelayan' ? 'selected' : '' }}>1. Nelayan</option>
                        <option value="Pengolahan Hasil Ikan" {{ old('jenis_kelompok', $kelompok->jenis_kelompok) == 'Pengolahan Hasil Ikan' ? 'selected' : '' }}>2. Pengolahan Hasil Ikan</option>
                        <option value="Budidaya Ikan" {{ old('jenis_kelompok', $kelompok->jenis_kelompok) == 'Budidaya Ikan' ? 'selected' : '' }}>3. Budidaya Ikan</option>
                    </select>
                    @error('jenis_kelompok') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Status Nelayan / Kelompok <span class="text-rose-600">*</span></label>
                    <select name="status" id="status" required
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="Aktif" {{ old('status', $kelompok->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Tidak Aktif" {{ old('status', $kelompok->status) == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                    @error('status') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Wilayah Desa -->
                <div>
                    <label for="desa_id" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Wilayah Desa</label>
                    <select name="desa_id" id="desa_id" data-searchable
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="">-- Pilih Desa (Opsional) --</option>
                        @foreach($desas as $desa)
                            <option value="{{ $desa->id }}" {{ old('desa_id', $kelompok->desa_id) == $desa->id ? 'selected' : '' }}>
                                Desa {{ $desa->nama_desa }} ({{ $desa->kecamatan }})
                            </option>
                        @endforeach
                    </select>
                    @error('desa_id') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- No. HP -->
                <div>
                    <label for="no_hp" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">No. Kontak / HP</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $kelompok->no_hp) }}"
                           class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                    @error('no_hp') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Alamat -->
            <div>
                <label for="alamat" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Alamat Lengkap</label>
                <textarea name="alamat" id="alamat" rows="4"
                          class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">{{ old('alamat', $kelompok->alamat) }}</textarea>
                @error('alamat') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-base rounded-2xl shadow-xl shadow-sky-900/20 inline-flex items-center gap-2.5 transition-all active:scale-[0.98]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Perbarui Data Kelompok</span>
                </button>
                <a href="{{ route('kelompok.index') }}" class="px-8 py-4 border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-base rounded-2xl transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
