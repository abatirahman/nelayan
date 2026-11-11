@props([
    'title' => 'Belum ada data',
    'message' => null,
    'icon' => 'inbox',
    'actionUrl' => null,
    'actionLabel' => null,
    'actionOnclick' => null,
    'resetUrl' => null,
])

@php
    $icons = [
        'inbox' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-4.5a1 1 0 00-.9.55l-.7 1.4a1 1 0 01-.9.55h-3a1 1 0 01-.9-.55l-.7-1.4a1 1 0 00-.9-.55H4',
        'search' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
        'users' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m10-6.13a3 3 0 11-6 0 3 3 0 016 0zM7 10a3 3 0 106 0',
        'clipboard' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    ];
    $path = $icons[$icon] ?? $icons['inbox'];
    $btn = 'inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-sm shadow-lg transition-all active:scale-[0.98]';
    $plus = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>';
@endphp

<div class="max-w-md mx-auto py-4 text-center space-y-3">
    <div class="relative w-24 h-24 mx-auto">
        <div class="absolute inset-0 rounded-full bg-gradient-to-br from-sky-100 to-slate-100"></div>
        <div class="absolute inset-3 rounded-full bg-white border border-slate-200 shadow-inner flex items-center justify-center text-sky-500">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $path }}"/></svg>
        </div>
    </div>
    <p class="text-lg font-black text-slate-800">{{ $title }}</p>
    @if($message)
        <p class="text-sm text-slate-500 font-medium">{{ $message }}</p>
    @endif
    <div class="flex items-center justify-center flex-wrap gap-3 pt-1">
        @if($resetUrl)
            <a href="{{ $resetUrl }}" class="inline-flex items-center gap-1.5 px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold text-sm transition-colors">Bersihkan Filter</a>
        @endif
        @if($actionUrl && $actionLabel)
            <a href="{{ $actionUrl }}" class="{{ $btn }}">{!! $plus !!}<span>{{ $actionLabel }}</span></a>
        @elseif($actionOnclick && $actionLabel)
            <button type="button" onclick="{{ $actionOnclick }}" class="{{ $btn }}">{!! $plus !!}<span>{{ $actionLabel }}</span></button>
        @endif
    </div>
</div>
