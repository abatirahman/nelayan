@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')

@section('content')
<div class="space-y-8">

    <div>
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Riwayat Aktivitas</h1>
        <p class="text-base font-semibold text-slate-600 mt-1">Jejak audit perubahan data oleh petugas (terbaru di atas)</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/70">
            <span class="text-sm font-bold text-slate-700">Total {{ $logs->total() }} aktivitas tercatat</span>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7 whitespace-nowrap">Waktu</th>
                        <th class="py-5 px-7">Nama Petugas</th>
                        <th class="py-5 px-7">Aktivitas</th>
                        <th class="py-5 px-7">Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($logs as $log)
                        @php
                            $badge = match ($log->action) {
                                'CREATE' => 'bg-emerald-100 text-emerald-800',
                                'UPDATE' => 'bg-amber-100 text-amber-800',
                                default => 'bg-rose-100 text-rose-800',
                            };
                            $keys = array_unique(array_merge(array_keys($log->old_values ?? []), array_keys($log->new_values ?? [])));
                            $fmt = fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (is_null($v) ? '-' : (is_bool($v) ? ($v ? 'true' : 'false') : (string) $v));
                        @endphp
                        <tr class="hover:bg-sky-50/50 transition-colors align-top">
                            <td class="py-5 px-7 whitespace-nowrap font-bold text-slate-700">
                                {{ $log->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y') }}
                                <span class="block text-xs font-mono text-slate-500">{{ $log->created_at->format('H:i:s') }}</span>
                            </td>
                            <td class="py-5 px-7 font-black text-slate-900">
                                {{ $log->user->name ?? $log->username ?? 'Sistem' }}
                                <span class="block text-xs font-semibold text-slate-500">{{ $log->role }}@if($log->ip_address) · {{ $log->ip_address }}@endif</span>
                            </td>
                            <td class="py-5 px-7">
                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $badge }}">{{ $log->action }}</span>
                                <span class="block mt-2 font-bold text-slate-800">{{ $log->description }}</span>
                            </td>
                            <td class="py-5 px-7">
                                @if($keys)
                                    <details>
                                        <summary class="cursor-pointer text-sky-700 font-bold">{{ count($keys) }} field</summary>
                                        <table class="mt-2 text-xs w-full">
                                            @foreach($keys as $k)
                                                <tr class="border-t border-slate-100">
                                                    <td class="pr-3 py-1 font-mono font-bold text-slate-600">{{ $k }}</td>
                                                    <td class="pr-3 py-1 text-rose-700 break-all">{{ $fmt($log->old_values[$k] ?? null) }}</td>
                                                    <td class="py-1 text-emerald-700 break-all">{{ $fmt($log->new_values[$k] ?? null) }}</td>
                                                </tr>
                                            @endforeach
                                        </table>
                                        <p class="text-[10px] text-slate-400 mt-1">Kolom: field · sebelum · sesudah</p>
                                    </details>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-14">
                            @if(collect(request()->except('page'))->filter()->isNotEmpty())
                                <x-empty-state icon="search" title="Tidak ada hasil yang cocok" message="Coba ubah kata kunci atau bersihkan filter pencarian." />
                            @else
                                <x-empty-state icon="clipboard" title="Belum ada aktivitas tercatat" message="Data akan tampil di sini setelah ditambahkan."  />
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="px-7 py-5 border-t border-slate-100">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
