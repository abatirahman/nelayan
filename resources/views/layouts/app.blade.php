<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pendataan Nelayan') - Dinas Kelautan dan Perikanan Kab. Bengkalis</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        ocean: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0284c7',
                            600: '#02659b',
                            700: '#034e78',
                            800: '#073c5c',
                            900: '#092540',
                            950: '#051424',
                        }
                    },
                    keyframes: {
                        toastIn: {
                            '0%': { transform: 'translateY(-20px) scale(0.95)', opacity: '0' },
                            '100%': { transform: 'translateY(0) scale(1)', opacity: '1' }
                        },
                        pulseSlow: {
                            '0%, 100%': { opacity: '0.4' },
                            '50%': { opacity: '0.8' }
                        }
                    },
                    animation: {
                        toastIn: 'toastIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                        pulseSlow: 'pulseSlow 4s ease-in-out infinite'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px; /* High-legibility base font size for senior staff */
            background-color: #f8fafc;
            color: #0f172a;
            line-height: 1.75; /* Generous line height so multi-line text is clean and spacious */
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(9, 37, 64, 0.5);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(56, 189, 248, 0.35);
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(56, 189, 248, 0.7);
        }
        .glass-header {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(2, 132, 199, 0.12), 0 8px 10px -6px rgba(2, 132, 199, 0.06);
        }

        /* ─── Searchable Select ───────────────────────────── */
        .ss-wrapper { position: relative; }
        .ss-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 14px 20px;
            border-radius: 1rem;
            border: 2px solid #e2e8f0;
            background: #fff;
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            cursor: pointer;
            transition: border-color 0.2s, box-shadow 0.2s;
            text-align: left;
        }
        .ss-trigger:focus, .ss-trigger.open {
            border-color: #0284c7;
            box-shadow: 0 0 0 4px rgba(2, 132, 199, 0.1);
            outline: none;
        }
        .ss-trigger .ss-chevron {
            flex-shrink: 0;
            transition: transform 0.25s ease;
            color: #64748b;
        }
        .ss-trigger.open .ss-chevron { transform: rotate(180deg); }
        .ss-dropdown {
            position: absolute;
            z-index: 9999;
            top: calc(100% + 6px);
            left: 0; right: 0;
            background: #fff;
            border: 2px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.12);
            overflow: hidden;
            display: none;
            flex-direction: column;
        }
        .ss-dropdown.open { display: flex; }
        .ss-search-box {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            flex-shrink: 0;
        }
        .ss-search-box input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 0.75rem;
            border: 2px solid #e2e8f0;
            font-size: 0.95rem;
            font-weight: 600;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.2s;
        }
        .ss-search-box input:focus { border-color: #0284c7; }
        .ss-list {
            max-height: 240px;
            overflow-y: auto;
            padding: 6px;
        }
        .ss-option {
            padding: 12px 14px;
            border-radius: 0.6rem;
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            cursor: pointer;
            transition: background 0.15s;
        }
        .ss-option:hover, .ss-option.focused { background: #f0f9ff; color: #0284c7; }
        .ss-option.selected { background: #e0f2fe; color: #0369a1; font-weight: 800; }
        .ss-option.hidden { display: none; }
        .ss-empty {
            padding: 16px;
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
            font-weight: 600;
            display: none;
        }
        /* Mobile adjustments */
        @media (max-width: 640px) {
            .ss-trigger { font-size: 0.95rem; padding: 12px 16px; }
            .ss-option { font-size: 0.95rem; padding: 11px 12px; }
            .ss-list { max-height: 200px; }
        }
    </style>
</head>
<body class="text-slate-900 antialiased bg-slate-100/70 min-h-screen flex flex-col md:flex-row">

    <!-- Mobile Header Navigation Topbar -->
    <header class="md:hidden sticky top-0 z-40 bg-[#071527] text-white border-b border-slate-800 px-5 py-3.5 flex items-center justify-between shadow-xl">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 p-1 flex items-center justify-center flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" onerror="this.onerror=null; this.src='{{ asset('images/logo.svg') }}';" alt="Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <h1 class="font-bold text-white tracking-wide text-base leading-tight">SIM-NELAYAN</h1>
                <p class="text-xs text-slate-400 font-medium">DKP Kab. Bengkalis</p>
            </div>
        </div>

        <button id="mobile-menu-toggle" class="p-2.5 rounded-xl bg-slate-800/80 text-sky-300 hover:text-white hover:bg-slate-700 transition-colors focus:outline-none">
            <svg id="hamburger-icon" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg id="close-icon" class="w-7 h-7 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </header>

    <!-- Mobile Navigation Drawer Backdrop Overlay -->
    <div id="mobile-backdrop" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-40 hidden transition-opacity duration-300 md:hidden"></div>

    <!-- Sidebar Navigation -->
    <aside id="sidebar-drawer" class="fixed md:fixed top-0 left-0 h-screen z-50 md:z-30 w-80 bg-gradient-to-b from-[#071527] via-[#09223d] to-[#040e1b] text-white flex flex-col shadow-2xl transition-transform duration-300 -translate-x-full md:translate-x-0 flex-shrink-0">
        <!-- Sidebar Header / Logo (Tinggi h-[84px] sejajar lurus dengan Top Navbar) -->
        <div class="h-[84px] px-6 flex items-center gap-3.5 border-b border-slate-800/80 bg-slate-950/40 flex-shrink-0">
            <div class="w-12 h-12 rounded-2xl bg-white/10 p-1.5 flex items-center justify-center flex-shrink-0 shadow-sm border border-white/10">
                <img src="{{ asset('images/logo.png') }}" onerror="this.onerror=null; this.src='{{ asset('images/logo.svg') }}';" alt="Logo DKP Bengkalis" class="w-full h-full object-contain">
            </div>
            <div class="min-w-0">
                <h1 class="font-extrabold text-white tracking-wide text-lg leading-tight truncate">SIM-NELAYAN</h1>
                <p class="text-xs text-slate-400 font-semibold tracking-normal truncate mt-0.5">DKP Kab. Bengkalis</p>
            </div>
        </div>

        <!-- Navigation Links Container -->
        <div class="flex-1 overflow-y-auto custom-scrollbar p-5 flex flex-col">
            <nav class="flex-1 flex flex-col justify-between gap-6 min-h-full py-1">
                <!-- Group 1: Menu Utama -->
                <div class="space-y-3 md:space-y-3.5">
                    <div class="px-3 pb-2 flex items-center gap-2">
                        <span class="text-xs font-black tracking-widest text-sky-400 uppercase">Menu Utama</span>
                        <div class="h-px flex-1 bg-slate-800/80"></div>
                    </div>
                    
                    <a href="{{ route('dashboard') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('kelompok.index') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('kelompok.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Data Kelompok</span>
                    </a>

                    <a href="{{ route('distribusi.index') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('distribusi.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        <span>Distribusi Bantuan</span>
                    </a>
                </div>

                <!-- Group 2: Master Data -->
                <div class="space-y-3 md:space-y-3.5">
                    <div class="px-3 pb-2 flex items-center gap-2">
                        <span class="text-xs font-black tracking-widest text-slate-400 uppercase">Master Data</span>
                        <div class="h-px flex-1 bg-slate-800/80"></div>
                    </div>

                    <a href="{{ route('desa.index') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('desa.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Data Desa</span>
                    </a>

                    <a href="{{ route('jenis-bantuan.index') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('jenis-bantuan.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span>Jenis Bantuan</span>
                    </a>
                </div>

                @if(Auth::user()->isSuperAdmin())
                <div class="space-y-3 md:space-y-3.5">
                    <div class="px-3 pb-2 flex items-center gap-2">
                        <span class="text-xs font-black tracking-widest text-amber-400 uppercase">Super Admin</span>
                        <div class="h-px flex-1 bg-slate-800/80"></div>
                    </div>
                    <a href="{{ route('super-admin.dashboard') }}"
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('super-admin.*') ? 'bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg shadow-amber-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>Dashboard Super Admin</span>
                    </a>
                </div>
                @endif

                <!-- Group 3: Pengaturan -->
                @if(Auth::user()->hasAdminAccess())
                <div class="space-y-3 md:space-y-3.5">
                    <div class="px-3 pb-2 flex items-center gap-2">
                        <span class="text-xs font-black tracking-widest text-sky-400 uppercase">Pengaturan</span>
                        <div class="h-px flex-1 bg-slate-800/80"></div>
                    </div>

                    <a href="{{ route('user.index') }}" 
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('user.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>Kelola User</span>
                    </a>

                    <a href="{{ route('audit-logs.index') }}"
                       class="flex items-center gap-4 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base transition-all duration-200 group {{ request()->routeIs('audit-logs.*') ? 'bg-gradient-to-r from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30 ring-1 ring-white/20' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span>Riwayat Aktivitas</span>
                    </a>
                </div>
                @endif
            </nav>
        </div>

        <!-- Logout Button (mt-auto) -->
        <div class="p-5 border-t border-slate-800/80 bg-slate-950/50 flex-shrink-0 mt-auto">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3.5 px-4 py-3.5 md:py-4 rounded-2xl font-extrabold text-base text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-all duration-200 group">
                    <svg class="w-6 h-6 flex-shrink-0 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Keluar Sistem</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 bg-slate-100/70 md:ml-80 min-h-screen">
        <!-- Topbar Header: Tingginya h-[84px] sejajar lurus dengan area logo sidebar -->
        <header class="glass-header border-b border-slate-200/80 px-6 md:px-10 h-[84px] flex items-center justify-between sticky top-0 z-20 shadow-sm">
            <div class="flex items-center gap-3.5">
                <div class="w-3.5 h-3.5 rounded-full bg-emerald-500 animate-pulse shadow-md shadow-emerald-500/50 flex-shrink-0"></div>
                <div>
                    <div id="realtime-clock" class="text-base sm:text-lg font-black text-slate-900 tracking-tight leading-snug">
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                    </div>
                    <p class="text-xs font-bold text-sky-700 uppercase tracking-wider mt-0.5">
                        Dinas Kelautan dan Perikanan Kab. Bengkalis
                    </p>
                </div>
            </div>
            
            <div class="flex items-center gap-3 md:gap-4">
                <div class="flex items-center gap-3 bg-white shadow-sm border border-slate-200/90 rounded-full px-5 py-2.5 hover:shadow transition-all">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-sky-500 via-blue-600 to-indigo-600 text-white flex items-center justify-center font-black text-base shadow-md">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-base font-extrabold text-slate-900 block leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</span>
                        <span class="text-xs font-black uppercase tracking-widest text-sky-600">
                            {{ Auth::user()->roleLabel() }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        @hasSection('breadcrumbs')
            <div class="px-6 md:px-10 py-3 bg-white/70 border-b border-slate-200/70 backdrop-blur">
                @yield('breadcrumbs')
            </div>
        @endif

        <!-- Main Body Container -->
        <div class="p-6 md:p-10 flex-1 space-y-8">
            <!-- Alert Success Toast -->
            @if(session('success'))
                <div id="alert-success" class="animate-toastIn p-5 md:p-6 rounded-3xl bg-emerald-500/10 border-2 border-emerald-500/30 text-emerald-950 flex items-center justify-between shadow-lg shadow-emerald-500/5">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-emerald-700 uppercase tracking-wider">Sukses</p>
                            <p class="text-lg font-extrabold text-emerald-950">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('alert-success').remove()" class="text-emerald-700 hover:text-emerald-950 p-2 rounded-xl hover:bg-emerald-200/50 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            <!-- Alert Error Toast -->
            @if(session('error'))
                <div id="alert-error" class="animate-toastIn p-5 md:p-6 rounded-3xl bg-rose-500/10 border-2 border-rose-500/30 text-rose-950 flex items-center justify-between shadow-lg shadow-rose-500/5">
                    <div class="flex items-center gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-rose-600 text-white flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-rose-700 uppercase tracking-wider">Peringatan / Gagal</p>
                            <p class="text-lg font-extrabold text-rose-950">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="document.getElementById('alert-error').remove()" class="text-rose-700 hover:text-rose-950 p-2 rounded-xl hover:bg-rose-200/50 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="px-8 py-5 border-t border-slate-200/80 bg-white/50 text-center text-sm font-bold text-slate-500">
            &copy; {{ date('Y') }} Dinas Kelautan dan Perikanan Kabupaten Bengkalis. Hak Cipta Dilindungi Undang-Undang.
        </footer>
    </main>

    <!-- Mobile Drawer & Realtime Date Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Drawer Elements
            const menuToggle = document.getElementById('mobile-menu-toggle');
            const drawer = document.getElementById('sidebar-drawer');
            const backdrop = document.getElementById('mobile-backdrop');
            const hamburgerIcon = document.getElementById('hamburger-icon');
            const closeIcon = document.getElementById('close-icon');

            function toggleDrawer() {
                const isOpen = !drawer.classList.contains('-translate-x-full');
                if (isOpen) {
                    drawer.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                } else {
                    drawer.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    hamburgerIcon.classList.add('hidden');
                    closeIcon.classList.remove('hidden');
                }
            }

            if (menuToggle && drawer && backdrop) {
                menuToggle.addEventListener('click', toggleDrawer);
                backdrop.addEventListener('click', toggleDrawer);
            }

            // Realtime Clock
            const clockEl = document.getElementById('realtime-clock');
            if (clockEl) {
                function updateClock() {
                    const now = new Date();
                    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit' };
                    clockEl.textContent = now.toLocaleString('id-ID', options).replace(/\./g, ':') + ' WIB';
                }
                updateClock();
                setInterval(updateClock, 1000);
            }

            // Auto-dismiss Toast Alerts after 6 seconds
            ['alert-success', 'alert-error'].forEach(id => {
                const alertEl = document.getElementById(id);
                if (alertEl) {
                    setTimeout(() => {
                        alertEl.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        alertEl.style.opacity = '0';
                        alertEl.style.transform = 'translateY(-10px)';
                        setTimeout(() => alertEl.remove(), 400);
                    }, 6000);
                }
            });
        });
    </script>

    <!-- Global Searchable Select Component -->
    <script>
    class SearchableSelect {
        constructor(selectEl, placeholder) {
            this.select = selectEl;
            this.placeholder = placeholder || '-- Pilih --';
            this.options = Array.from(selectEl.options);
            this.isOpen = false;
            this._build();
            this._bindEvents();
        }

        _build() {
            // Hide original select but keep it for form submission
            this.select.style.display = 'none';

            // Wrapper
            this.wrapper = document.createElement('div');
            this.wrapper.className = 'ss-wrapper';

            // Trigger button (shows current selection)
            this.trigger = document.createElement('button');
            this.trigger.type = 'button';
            this.trigger.className = 'ss-trigger';
            this.trigger.setAttribute('aria-haspopup', 'listbox');

            this.triggerLabel = document.createElement('span');
            this.triggerLabel.className = 'ss-trigger-label truncate';

            this.chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            this.chevron.setAttribute('class', 'ss-chevron w-5 h-5');
            this.chevron.setAttribute('fill', 'none');
            this.chevron.setAttribute('stroke', 'currentColor');
            this.chevron.setAttribute('viewBox', '0 0 24 24');
            this.chevron.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>';

            this.trigger.appendChild(this.triggerLabel);
            this.trigger.appendChild(this.chevron);

            // Dropdown
            this.dropdown = document.createElement('div');
            this.dropdown.className = 'ss-dropdown';
            this.dropdown.setAttribute('role', 'listbox');

            // Search box
            const searchBox = document.createElement('div');
            searchBox.className = 'ss-search-box';
            this.searchInput = document.createElement('input');
            this.searchInput.type = 'text';
            this.searchInput.placeholder = 'Ketik untuk mencari...';
            this.searchInput.setAttribute('autocomplete', 'off');
            searchBox.appendChild(this.searchInput);

            // Options list
            this.list = document.createElement('div');
            this.list.className = 'ss-list custom-scrollbar';

            // Empty state
            this.emptyMsg = document.createElement('div');
            this.emptyMsg.className = 'ss-empty';
            this.emptyMsg.textContent = 'Tidak ada hasil ditemukan';

            // Build options
            this.optionEls = [];
            this.options.forEach((opt, i) => {
                const el = document.createElement('div');
                el.className = 'ss-option';
                el.setAttribute('role', 'option');
                el.dataset.value = opt.value;
                el.dataset.label = opt.text;
                el.textContent = opt.text;
                if (opt.value === '' && opt.text.startsWith('--')) {
                    el.dataset.isPlaceholder = '1';
                }
                if (opt.selected) {
                    el.classList.add('selected');
                    this.triggerLabel.textContent = opt.value ? opt.text : '';
                }
                el.addEventListener('click', () => this._selectOption(el, opt));
                this.list.appendChild(el);
                this.optionEls.push(el);
            });

            // Set initial trigger text
            if (!this.triggerLabel.textContent) {
                this.triggerLabel.textContent = this._getSelectedLabel();
            }
            if (!this.triggerLabel.textContent) {
                this.triggerLabel.textContent = '';
                this.trigger.style.color = '#94a3b8';
                // Show placeholder text
                const ph = this.options.find(o => !o.value);
                if (ph) this.triggerLabel.textContent = ph.text;
            }

            this.dropdown.appendChild(searchBox);
            this.dropdown.appendChild(this.list);
            this.dropdown.appendChild(this.emptyMsg);

            this.wrapper.appendChild(this.trigger);
            this.wrapper.appendChild(this.dropdown);

            this.select.parentNode.insertBefore(this.wrapper, this.select);
            this.wrapper.appendChild(this.select);
        }

        _getSelectedLabel() {
            const sel = this.options.find(o => o.selected && o.value);
            return sel ? sel.text : '';
        }

        _selectOption(el, opt) {
            // Remove old selected
            this.optionEls.forEach(o => o.classList.remove('selected'));
            el.classList.add('selected');

            // Update real select
            this.select.value = opt.value;
            this.select.dispatchEvent(new Event('change', { bubbles: true }));

            // Update trigger label
            this.triggerLabel.textContent = opt.text;
            this.trigger.style.color = opt.value ? '#0f172a' : '#94a3b8';

            this._close();
        }

        _open() {
            this.isOpen = true;
            this.trigger.classList.add('open');
            this.dropdown.classList.add('open');
            this.searchInput.value = '';
            this._filter('');
            setTimeout(() => this.searchInput.focus(), 50);
        }

        _close() {
            this.isOpen = false;
            this.trigger.classList.remove('open');
            this.dropdown.classList.remove('open');
        }

        _filter(query) {
            const q = query.toLowerCase().trim();
            let visible = 0;
            this.optionEls.forEach(el => {
                const label = el.dataset.label.toLowerCase();
                if (label.includes(q)) {
                    el.classList.remove('hidden');
                    visible++;
                } else {
                    el.classList.add('hidden');
                }
            });
            this.emptyMsg.style.display = visible === 0 ? 'block' : 'none';
        }

        _bindEvents() {
            this.trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                this.isOpen ? this._close() : this._open();
            });

            this.searchInput.addEventListener('input', (e) => {
                this._filter(e.target.value);
            });

            // Close on outside click
            document.addEventListener('click', (e) => {
                if (!this.wrapper.contains(e.target)) this._close();
            });

            // Close on Escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) this._close();
            });
        }
    }

    // Auto-init all elements with data-searchable attribute
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('select[data-searchable]').forEach(sel => {
            new SearchableSelect(sel);
        });

        // Proteksi Double-Submission: nonaktifkan tombol submit + tampilkan spinner setelah submit pertama
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement) || e.defaultPrevented) return;
            if ((form.getAttribute('method') || 'get').toLowerCase() === 'get') return;
            if (form.classList.contains('form-delete') || form.hasAttribute('data-confirm-delete')) return;
            if (form.dataset.submitting === 'true') { e.preventDefault(); return; }
            form.dataset.submitting = 'true';

            const btn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
            setTimeout(function() {
                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function(b) {
                    b.disabled = true;
                    b.classList.add('opacity-70', 'cursor-not-allowed');
                });
                if (btn && btn.tagName === 'BUTTON') {
                    btn.insertAdjacentHTML('afterbegin', '<svg class="submit-spinner animate-spin w-5 h-5 mr-2 inline-block" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>');
                }
            }, 0);
        });

        // Reset state bila halaman dipulihkan dari cache (tombol Back)
        window.addEventListener('pageshow', function(e) {
            if (!e.persisted) return;
            document.querySelectorAll('form[data-submitting]').forEach(function(f) {
                delete f.dataset.submitting;
                f.querySelectorAll('.submit-spinner').forEach(function(s) { s.remove(); });
                f.querySelectorAll('button[disabled], input[disabled]').forEach(function(b) {
                    b.disabled = false;
                    b.classList.remove('opacity-70', 'cursor-not-allowed');
                });
            });
        });

        // Global Delete Confirmation via SweetAlert2
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form && (form.classList.contains('form-delete') || form.hasAttribute('data-confirm-delete'))) {
                if (form.dataset.confirmed === 'true') {
                    return;
                }
                e.preventDefault();
                const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Hapus Data';
                const text = form.getAttribute('data-confirm-text') || 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';

                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-3xl shadow-2xl p-6',
                        confirmButton: 'rounded-xl font-bold px-6 py-3',
                        cancelButton: 'rounded-xl font-semibold px-6 py-3'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    }
                });
            }
        });
    });
    </script>
    @stack('scripts')
</body>
</html>


