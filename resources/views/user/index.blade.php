@extends('layouts.app')

@section('title', 'Kelola Pengguna Sistem')

@section('content')
<div class="space-y-8">

    <!-- Page Header & Action -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Kelola Pengguna Sistem</h1>
            <p class="text-base font-semibold text-slate-600 mt-1">Daftar pengguna dan hak akses aplikasi pendataan nelayan</p>
        </div>
        <a href="{{ route('user.create') }}" class="inline-flex items-center gap-2.5 px-6 py-4 rounded-2xl bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-base shadow-lg transition-all active:scale-[0.98]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah User</span>
        </a>
    </div>

    <!-- Table Container -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-md overflow-hidden">
        <div class="px-7 py-5 border-b border-slate-100 bg-slate-50/70">
            <span class="text-sm font-bold text-slate-700">Total {{ $users->total() }} pengguna terdaftar</span>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/90 border-b border-slate-200 text-xs sm:text-sm font-black text-slate-600 uppercase tracking-wider">
                        <th class="py-5 px-7">NO</th>
                        <th class="py-5 px-7">NAMA PETUGAS</th>
                        <th class="py-5 px-7">USERNAME</th>
                        <th class="py-5 px-7 text-center">ROLE</th>
                        <th class="py-5 px-7 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-base">
                    @forelse($users as $index => $u)
                        <tr class="hover:bg-sky-50/50 transition-colors">
                            <td class="py-6 px-7 font-extrabold text-slate-400 text-sm">
                                {{ $users->firstItem() + $index }}
                            </td>
                            <td class="py-6 px-7 font-black text-slate-900 text-base sm:text-lg">
                                {{ $u->name }}
                            </td>
                            <td class="py-6 px-7 font-bold font-mono text-slate-700 text-base sm:text-lg">
                                {{ $u->username }}
                            </td>
                            <td class="py-6 px-7 text-center">
                                @if($u->role == 'super_admin')
                                    <span class="px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-sm">
                                        super admin
                                    </span>
                                @elseif($u->role == 'admin')
                                    <span class="px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-slate-900 text-white shadow-sm">
                                        admin
                                    </span>
                                @else
                                    <span class="px-4 py-2 rounded-full text-xs sm:text-sm font-black bg-slate-500 text-white shadow-sm">
                                        petugas
                                    </span>
                                @endif
                            </td>
                            <td class="py-6 px-7 text-center">
                                <div class="inline-flex items-center gap-2.5">
                                    <a href="{{ route('user.edit', $u->id) }}" class="px-4 py-2.5 rounded-xl border-2 border-slate-300 text-slate-800 hover:bg-slate-100 text-xs sm:text-sm font-extrabold inline-flex items-center gap-1.5 transition-colors">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    <!-- Hapus hanya untuk akun petugas (sesuai USER FLOW & mockup) -->
                                    @if(Auth::user()->canDeleteUser($u))
                                        <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="form-delete" data-confirm-title="Hapus Pengguna?" data-confirm-text="Apakah Anda yakin ingin menghapus akun {{ $u->name }}?">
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
                        <td colspan="5" class="py-14">
                            @if(collect(request()->except('page'))->filter()->isNotEmpty())
                                <x-empty-state icon="search" title="Tidak ada hasil yang cocok" message="Coba ubah kata kunci atau bersihkan filter pencarian." />
                            @else
                                <x-empty-state icon="users" title="Belum ada pengguna petugas" message="Data akan tampil di sini setelah ditambahkan." action-url="{{ route('user.create') }}" action-label="Tambah User" />
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-7 py-5 border-t border-slate-100 bg-slate-50/50">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection
