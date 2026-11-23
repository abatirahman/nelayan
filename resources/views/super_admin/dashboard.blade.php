@extends('layouts.app')

@section('title', 'Dashboard Super Admin')

@section('content')
<div class="space-y-8">

    <!-- Hero -->
    <div class="p-8 md:p-10 rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-amber-900 text-white shadow-2xl relative overflow-hidden border border-amber-500/20">
        <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <p class="text-xs font-black uppercase tracking-widest text-amber-300">Panel Kendali Tertinggi</p>
        <h1 class="text-3xl md:text-4xl font-black tracking-tight mt-2">Dashboard Super Admin</h1>
        <p class="text-base font-semibold text-slate-300 mt-2">Kelola seluruh akun, pantau audit sistem, dan atur backup database.</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach([
            ['Total Pengguna', $totalUsers, 'text-slate-900'],
            ['Super Admin', $roleCounts['super_admin'] ?? 0, 'text-amber-600'],
            ['Administrator', $roleCounts['admin'] ?? 0, 'text-sky-700'],
            ['Petugas', $roleCounts['petugas'] ?? 0, 'text-emerald-700'],
        ] as [$label, $value, $color])
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md p-6">
                <p class="text-xs font-black uppercase tracking-wider text-slate-500">{{ $label }}</p>
                <p class="text-4xl font-black mt-2 {{ $color }}">{{ number_format($value) }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Backup panel -->
        <div class="xl:col-span-1 bg-white rounded-3xl border border-slate-200/90 shadow-md p-7 space-y-6">
            <div>
                <h2 class="text-xl font-black text-slate-900">Backup Database</h2>
                <p class="text-sm font-semibold text-slate-500 mt-1">Dikirim otomatis setiap 2 minggu (Senin 01:00).</p>
            </div>

            @unless($mailerIsReal)
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-bold">
                    Mailer aktif: <code>{{ $mailer }}</code>. Email tidak benar-benar terkirim — atur <code>MAIL_MAILER=smtp</code> di <code>.env</code>.
                </div>
            @endunless

            <div class="text-sm space-y-1.5 font-semibold text-slate-700">
                <p>Penerima: <span class="font-black text-slate-900">{{ $recipient }}</span></p>
                <p>Backup terakhir sukses:
                    <span class="font-black text-slate-900">{{ $lastSuccess ? $lastSuccess->created_at->translatedFormat('d M Y H:i') : 'Belum ada' }}</span>
                </p>
            </div>

            <form action="{{ route('super-admin.backup') }}" method="POST">
                @csrf
                <button type="submit" id="btn-backup-now"
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-4 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-extrabold text-base shadow-lg transition-all active:scale-[0.98]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.3" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    <span>Backup &amp; Kirim Email Sekarang</span>
                </button>
            </form>

            <form action="{{ route('super-admin.backup-settings') }}" method="POST" class="space-y-4 pt-5 border-t border-slate-100">
                @csrf
                @method('PUT')
                <h3 class="text-sm font-black uppercase tracking-wider text-slate-700">Konfigurasi</h3>
                <div>
                    <label for="recipient" class="block text-xs font-extrabold text-slate-700 uppercase tracking-wider mb-2">Email Penerima</label>
                    <input type="email" name="recipient" id="recipient" value="{{ old('recipient', $recipient) }}" required maxlength="255"
                           class="w-full px-4 py-3 rounded-2xl border-2 border-slate-200 focus:border-amber-500 text-sm font-bold text-slate-900 transition-all">
                    @error('recipient') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
                <label class="flex items-center gap-3 text-sm font-bold text-slate-800">
                    <input type="hidden" name="scheduled_enabled" value="0">
                    <input type="checkbox" name="scheduled_enabled" value="1" {{ old('scheduled_enabled', $scheduledEnabled) ? 'checked' : '' }} class="w-5 h-5 rounded accent-amber-600">
                    Aktifkan backup terjadwal otomatis
                </label>
                <button type="submit" class="w-full px-5 py-3 rounded-2xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 font-extrabold text-sm transition-colors">Simpan Konfigurasi</button>
            </form>
        </div>

        <!-- Backup history -->
        <div class="xl:col-span-2 bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
            <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/70">
                <h2 class="text-lg font-black text-slate-900">Riwayat Backup</h2>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100/90 border-b border-slate-200 text-xs font-black text-slate-600 uppercase tracking-wider">
                            <th class="py-4 px-6">Waktu</th>
                            <th class="py-4 px-6">Pemicu</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6">Ukuran</th>
                            <th class="py-4 px-6">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($backups as $b)
                            <tr class="hover:bg-amber-50/40 transition-colors">
                                <td class="py-4 px-6 font-bold text-slate-800 whitespace-nowrap">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-700">{{ $b->trigger === 'manual' ? 'Manual' : 'Terjadwal' }}@if($b->user) <span class="text-slate-400">({{ $b->user->name }})</span>@endif</td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-black {{ $b->isSuccess() ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $b->isSuccess() ? 'Sukses' : 'Gagal' }}</span>
                                </td>
                                <td class="py-4 px-6 font-semibold text-slate-700 whitespace-nowrap">{{ $b->size_bytes ? number_format($b->size_bytes / 1048576, 2).' MB' : '-' }}</td>
                                <td class="py-4 px-6 text-slate-600 font-medium max-w-xs truncate" title="{{ $b->error_message }}">{{ $b->error_message ?: ($b->attached ? 'Terlampir ke '.$b->recipient : 'Tanpa lampiran') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-12"><x-empty-state icon="inbox" title="Belum ada riwayat backup" message="Gunakan tombol Backup &amp; Kirim Email Sekarang untuk mencoba." /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- System audit -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between gap-4">
            <h2 class="text-lg font-black text-slate-900">Audit Sistem Terbaru <span class="text-slate-400 font-bold text-sm">({{ number_format($totalAudit) }} total)</span></h2>
            <a href="{{ route('audit-logs.index') }}" class="text-sm font-extrabold text-sky-700 hover:text-sky-900">Lihat semua &rarr;</a>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($recentAudit as $log)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-4 px-6 font-bold text-slate-700 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-4 px-6 font-black text-slate-900">{{ $log->username ?? 'sistem' }} <span class="text-xs text-slate-400 font-bold">({{ $log->role }})</span></td>
                            <td class="py-4 px-6"><span class="px-3 py-1 rounded-full text-xs font-black bg-slate-100 text-slate-700">{{ $log->action }}</span></td>
                            <td class="py-4 px-6 font-medium text-slate-600">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr><td class="py-10"><x-empty-state icon="clipboard" title="Belum ada aktivitas tercatat" /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
