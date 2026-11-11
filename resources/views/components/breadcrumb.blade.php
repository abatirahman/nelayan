@props(['items' => []])

{{-- items: [['label' => 'Kelompok', 'url' => route(...)], ['label' => 'Tambah']] ; item terakhir = halaman aktif --}}
<nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-1.5 text-sm font-bold">
    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 text-slate-500 hover:text-sky-700 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3v-6h6v6h3a1 1 0 001-1V10"/></svg>
        <span>Dashboard</span>
    </a>
    @foreach($items as $item)
        <svg class="w-4 h-4 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        @if(! $loop->last && ! empty($item['url']))
            <a href="{{ $item['url'] }}" class="text-slate-500 hover:text-sky-700 transition-colors">{{ $item['label'] }}</a>
        @else
            <span class="text-slate-900 px-2.5 py-0.5 rounded-lg bg-sky-100/80 text-sky-800" aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
