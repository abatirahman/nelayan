@extends('layouts.app')

@section('title', 'Edit User Petugas')

@section('breadcrumbs')
<x-breadcrumb :items="[['label' => 'Kelola Pengguna', 'url' => route('user.index')], ['label' => 'Edit User']]" />
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-8">

    <!-- Header & Back Button -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Edit User Petugas</h1>
            <p class="text-base font-semibold text-slate-600 mt-1">Perbarui data atau password user</p>
        </div>
        <a href="{{ route('user.index') }}" class="px-5 py-3 rounded-2xl border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-sm inline-flex items-center gap-2 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/90 shadow-md">
        <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Nama Lengkap Petugas <span class="text-rose-600">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 text-base font-bold text-slate-900 transition-all">
                @error('name') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="username" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Username Login <span class="text-rose-600">*</span></label>
                <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" required
                       class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 text-base font-bold text-slate-900 transition-all">
                @error('username') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" id="password" placeholder="Minimal 6 karakter"
                       class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 text-base font-bold text-slate-900 transition-all">
                @error('password') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="role" class="block text-sm font-extrabold text-slate-900 uppercase tracking-wider mb-2.5">Role Akses <span class="text-rose-600">*</span></label>
                <select name="role" id="role" required class="w-full px-5 py-4 rounded-2xl border-2 border-slate-200 focus:border-sky-600 text-base font-bold text-slate-900 transition-all">
                    <option value="petugas" {{ old('role', $user->role) == 'petugas' ? 'selected' : '' }}>Petugas Lapangan</option>
                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                    @if(Auth::user()->isSuperAdmin())
                    <option value="super_admin" {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    @endif
                </select>
                @error('role') <span class="text-xs text-rose-600 font-bold block mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
                <button type="submit" class="px-8 py-4 bg-gradient-to-r from-sky-600 to-ocean-800 hover:from-sky-700 hover:to-ocean-900 text-white font-extrabold text-base rounded-2xl shadow-xl shadow-sky-900/20 inline-flex items-center gap-2.5 transition-all active:scale-[0.98]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>Perbarui User</span>
                </button>
                <a href="{{ route('user.index') }}" class="px-8 py-4 border-2 border-slate-300 text-slate-800 hover:bg-slate-200 font-extrabold text-base rounded-2xl transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
