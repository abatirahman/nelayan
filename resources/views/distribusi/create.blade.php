@extends('layouts.app')

@section('title', 'Catat Distribusi Bantuan')

@section('breadcrumbs')
<x-breadcrumb :items="[['label' => 'Distribusi Bantuan', 'url' => route('distribusi.index')], ['label' => 'Catat Distribusi']]" />
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Header & Back Button -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Catat Distribusi Bantuan</h1>
            <p class="text-base font-semibold text-slate-600 mt-1">Pencatatan penyaluran bantuan kepada kelompok nelayan binaan</p>
        </div>
        <a href="{{ route('distribusi.index') }}" class="px-5 py-3 rounded-2xl border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-sm inline-flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/90 shadow-md">
        <form action="{{ route('distribusi.store') }}" method="POST" class="space-y-7">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                <!-- Pilih Kelompok -->
                <div>
                    <label for="kelompok_id" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Pilih Kelompok <span class="text-rose-600">*</span></label>
                    <select name="kelompok_id" id="kelompok_id" required data-searchable
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="">-- Pilih Kelompok --</option>
                        @foreach($kelompoks as $kelompok)
                            <option value="{{ $kelompok->id }}" {{ old('kelompok_id') == $kelompok->id ? 'selected' : '' }}>
                                {{ $kelompok->nama_kelompok }} (Reg: {{ $kelompok->no_register }}) - {{ $kelompok->desa ? $kelompok->desa->nama_desa : 'Bengkalis' }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelompok_id') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Jenis Bantuan -->
                <div>
                    <label for="jenis_bantuan_id" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Jenis Bantuan <span class="text-rose-600">*</span></label>
                    <select name="jenis_bantuan_id" id="jenis_bantuan_id" required data-searchable
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="">-- Pilih Jenis Bantuan --</option>
                        @foreach($jenisBantuans as $jb)
                            <option value="{{ $jb->id }}" {{ old('jenis_bantuan_id') == $jb->id ? 'selected' : '' }}>
                                {{ $jb->nama_bantuan }} (Satuan: {{ $jb->satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_bantuan_id') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Jumlah -->
                <div>
                    <label for="jumlah" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Jumlah Bantuan <span class="text-rose-600">*</span></label>
                    <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}" min="1" required
                           class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                    @error('jumlah') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Asal Bantuan -->
                <div>
                    <label for="asal_bantuan" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Asal Sumber Bantuan <span class="text-rose-600">*</span></label>
                    <select name="asal_bantuan" id="asal_bantuan" required
                            class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                        <option value="Pemerintah Desa" {{ old('asal_bantuan') == 'Pemerintah Desa' ? 'selected' : '' }}>Pemerintah Desa</option>
                        <option value="Pemerintah Kabupaten Bengkalis" {{ old('asal_bantuan', 'Pemerintah Kabupaten Bengkalis') == 'Pemerintah Kabupaten Bengkalis' ? 'selected' : '' }}>Pemerintah Kabupaten Bengkalis</option>
                        <option value="Pemerintah Provinsi Riau" {{ old('asal_bantuan') == 'Pemerintah Provinsi Riau' ? 'selected' : '' }}>Pemerintah Provinsi Riau</option>
                        <option value="Kementerian Kelautan dan Perikanan" {{ old('asal_bantuan') == 'Kementerian Kelautan dan Perikanan' ? 'selected' : '' }}>Kementerian Kelautan dan Perikanan</option>
                    </select>
                    @error('asal_bantuan') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Tanggal Penyaluran -->
                <div>
                    <label for="tanggal" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Tanggal Penyaluran <span class="text-rose-600">*</span></label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                           class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">
                    @error('tanggal') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Kelengkapan / Spesifikasi Tambahan (Anti-Redundansi) -->
            <div class="p-6 rounded-3xl bg-slate-50 border-2 border-slate-200/80 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <label class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider">
                            Kelengkapan / Aksesoris / Spesifikasi Tambahan
                        </label>
                        <p class="text-xs font-semibold text-slate-500 mt-0.5">
                            Ketik kelengkapan atau spesifikasi paket bantuan jika ada (contoh: Pisau Daging, Blender, Wadah, dll).
                        </p>
                    </div>
                </div>

                <!-- Input + Button -->
                <div class="flex gap-2">
                    <input type="text" id="kelengkapan_input" placeholder="Ketik kelengkapan lain lalu tekan Enter atau Tambah..."
                           class="flex-1 px-5 py-3.5 rounded-2xl border-2 border-slate-200 bg-white focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-sm font-bold text-slate-900 transition-all"
                           onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomKelengkapan(); }">
                    <button type="button" onclick="addCustomKelengkapan()" class="px-6 py-3.5 bg-[#071527] hover:bg-[#040e1b] text-white font-extrabold text-sm rounded-2xl transition-all shadow-sm">
                        Tambah
                    </button>
                </div>

                <!-- Tags Container -->
                <div id="kelengkapan_tags_container" class="flex flex-wrap gap-2 min-h-[44px] p-3 rounded-2xl bg-white border border-slate-200">
                    <span id="kelengkapan_empty_notice" class="text-xs font-bold text-slate-400 italic self-center">Belum ada kelengkapan khusus yang ditambahkan (opsional).</span>
                </div>
            </div>

            <!-- Keterangan -->
            <div>
                <label for="keterangan" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Keterangan / Berita Acara</label>
                <textarea name="keterangan" id="keterangan" rows="3"
                          placeholder="Catatan tambahan mengenai penyerahan bantuan..."
                          class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 focus:ring-4 focus:ring-sky-500/10 text-base font-bold text-slate-900 transition-all">{{ old('keterangan') }}</textarea>
                @error('keterangan') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-base rounded-2xl shadow-xl shadow-sky-900/20 inline-flex items-center gap-2.5 transition-all active:scale-[0.98]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    <span>Simpan Catatan Distribusi</span>
                </button>
                <a href="{{ route('distribusi.index') }}" class="px-8 py-4 border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-base rounded-2xl transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>

@push('scripts')
<script>
    const kelengkapanList = new Set(@json(old('kelengkapan', [])));

    function renderKelengkapanTags() {
        const container = document.getElementById('kelengkapan_tags_container');
        if (!container) return;
        container.innerHTML = '';

        if (kelengkapanList.size === 0) {
            container.innerHTML = '<span id="kelengkapan_empty_notice" class="text-xs font-bold text-slate-400 italic self-center">Belum ada kelengkapan khusus yang ditambahkan (opsional).</span>';
            return;
        }

        kelengkapanList.forEach(item => {
            const tag = document.createElement('span');
            tag.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-black bg-sky-100 text-sky-900 border border-sky-300 shadow-2xs animate-fade-in';
            tag.innerHTML = `
                <span>${item}</span>
                <input type="hidden" name="kelengkapan[]" value="${item}">
                <button type="button" onclick="removeKelengkapanTag('${item.replace(/'/g, "\\'")}')" class="text-sky-600 hover:text-rose-600 transition-colors p-0.5 rounded-full hover:bg-rose-50">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            container.appendChild(tag);
        });
    }

    function addKelengkapanTag(text) {
        if (!text || !text.trim()) return;
        kelengkapanList.add(text.trim());
        renderKelengkapanTags();
    }

    function addCustomKelengkapan() {
        const input = document.getElementById('kelengkapan_input');
        const val = input.value.trim();
        if (val) {
            kelengkapanList.add(val);
            input.value = '';
            renderKelengkapanTags();
        }
    }

    function removeKelengkapanTag(text) {
        kelengkapanList.delete(text);
        renderKelengkapanTags();
    }

    document.addEventListener('DOMContentLoaded', renderKelengkapanTags);
</script>
@endpush
@endsection
