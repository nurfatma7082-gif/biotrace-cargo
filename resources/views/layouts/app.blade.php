<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BioTrace' }} — Pelacakan Cold-Chain Medis</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                },
            },
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Leaflet.js -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background:
                radial-gradient(circle at 8% 12%, rgba(254, 205, 211, 0.72) 0%, transparent 42%),
                radial-gradient(circle at 90% 10%, rgba(167, 243, 208, 0.70) 0%, transparent 42%),
                radial-gradient(circle at 80% 85%, rgba(221, 214, 254, 0.65) 0%, transparent 44%),
                radial-gradient(circle at 18% 82%, rgba(254, 240, 138, 0.50) 0%, transparent 40%),
                linear-gradient(135deg, #fff7ed 0%, #fdf2f8 48%, #ecfdf5 100%);
            background-attachment: fixed;
        }
        .leaflet-container { font-family: inherit; }

        @keyframes fx-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .fx-ticker-track {
            display: flex;
            width: max-content;
            animation: fx-marquee 42s linear infinite;
        }
        .fx-ticker-wrapper:hover .fx-ticker-track {
            animation-play-state: paused;
        }

        @keyframes beacon-pulse {
            0% { transform: scale(0.9); opacity: 0.9; }
            70% { transform: scale(2.1); opacity: 0; }
            100% { transform: scale(2.1); opacity: 0; }
        }
        .beacon-ring {
            animation: beacon-pulse 2s cubic-bezier(0.24, 0, 0.38, 1) infinite;
        }
    </style>
</head>
<body class="min-h-full text-slate-800 antialiased font-sans">

@if(auth()->check() && !request()->routeIs('login') && !request()->routeIs('landing'))
    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebarOverlay" onclick="toggleSidebar(false)" class="fixed inset-0 bg-rose-950/30 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        <!-- Left Navigation Sidebar (Bright Soft Pastel Glass) -->
        <aside id="appSidebar" class="print:hidden fixed lg:sticky top-0 left-0 z-50 h-screen w-72 shrink-0 bg-white/85 backdrop-blur-2xl border-r border-rose-200/80 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shadow-xl shadow-rose-100/60">
            <div>
                <!-- Brand Header -->
                <div class="px-5 py-5 border-b border-rose-100 flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-0.5 shadow-md shadow-rose-200">
                            <div class="w-full h-full rounded-[14px] bg-white flex items-center justify-center">
                                <svg class="w-6 h-6 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z"/>
                                </svg>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xl font-extrabold tracking-tight text-slate-900">Bio<span class="text-rose-500">Trace</span></span>
                                <span class="px-1.5 py-0.5 text-[10px] font-bold uppercase rounded-md bg-emerald-100 text-emerald-700 border border-emerald-200">LIVE</span>
                            </div>
                            <span class="block text-[11px] uppercase tracking-wider text-rose-500/80 font-bold">Cold-Chain Medis</span>
                        </div>
                    </a>
                    <button onclick="toggleSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-rose-50">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Navigation Section -->
                <div class="px-4 py-5 space-y-1.5">
                    <p class="px-3 mb-2 text-[11px] font-bold uppercase tracking-widest text-rose-400">Menu Utama</p>

                    <a href="{{ route('landing') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition text-slate-700 hover:bg-rose-50 hover:text-rose-600">
                        <i data-lucide="globe" class="w-4 h-4 text-amber-500"></i>
                        <span>Halaman Utama</span>
                    </a>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'bg-gradient-to-r from-rose-400 via-pink-400 to-amber-400 text-white shadow-md shadow-rose-200' : 'text-slate-700 hover:bg-rose-50 hover:text-rose-600' }}">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ route('shipments.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('shipments.*') ? 'bg-gradient-to-r from-rose-400 via-pink-400 to-amber-400 text-white shadow-md shadow-rose-200' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        <i data-lucide="package-check" class="w-4 h-4"></i>
                        <span>Pengiriman Spesimen</span>
                    </a>

                    <a href="{{ route('exceptions.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('exceptions.*') ? 'bg-gradient-to-r from-rose-400 via-pink-400 to-amber-400 text-white shadow-md shadow-rose-200' : 'text-slate-700 hover:bg-violet-50 hover:text-violet-700' }}">
                        <i data-lucide="shield-alert" class="w-4 h-4"></i>
                        <span>Pengecualian Suhu</span>
                    </a>

                    @if(Auth::user()->isAdmin())
                    <p class="px-3 pt-4 mb-2 text-[11px] font-bold uppercase tracking-widest text-rose-600/80">Administrasi &amp; Audit</p>

                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('reports.*') ? 'bg-gradient-to-r from-rose-400 via-pink-400 to-amber-400 text-white shadow-md shadow-rose-200' : 'text-slate-700 hover:bg-amber-50 hover:text-amber-700' }}">
                        <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>
                        <span>Laporan Manajemen</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-sky-400 to-indigo-400 text-white shadow-md shadow-sky-200' : 'text-slate-700 hover:bg-sky-50 hover:text-sky-700' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Pengguna &amp; Peran</span>
                    </a>

                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-gradient-to-r from-amber-400 to-orange-400 text-white shadow-md shadow-amber-200' : 'text-slate-700 hover:bg-amber-50 hover:text-amber-700' }}">
                        <i data-lucide="history" class="w-4 h-4"></i>
                        <span>Audit Log Sistem</span>
                    </a>

                    <a href="{{ route('carriers.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('carriers.*') ? 'bg-gradient-to-r from-emerald-400 to-teal-400 text-white shadow-md shadow-emerald-200' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-700' }}">
                        <i data-lucide="plane" class="w-4 h-4"></i>
                        <span>Carrier Bersertifikat</span>
                    </a>

                    <a href="{{ route('locations.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('locations.*') ? 'bg-gradient-to-r from-emerald-400 to-teal-400 text-white shadow-md shadow-emerald-200' : 'text-slate-700 hover:bg-amber-50 hover:text-amber-700' }}">
                        <i data-lucide="building-2" class="w-4 h-4"></i>
                        <span>Fasilitas &amp; Node Hub</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Bottom Visual Card & User Profile -->
            <div class="p-4 space-y-3 border-t border-rose-100">
                <div class="relative rounded-2xl overflow-hidden border border-emerald-200 shadow-sm">
                    <img src="{{ asset('images/cryo-pastel.jpg') }}" alt="Fasilitas Biobank Kriogenik" class="w-full h-24 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent p-3 flex flex-col justify-end">
                        <div class="flex items-center gap-1.5 text-[11px] font-bold text-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>LN2 Cryo Standby -196°C</span>
                        </div>
                        <p class="text-[11px] text-white/95 font-medium">Protokol IATA CEIV Aktif</p>
                    </div>
                </div>

                <div class="p-3 rounded-2xl bg-gradient-to-r from-rose-50 via-amber-50 to-emerald-50 border border-rose-200/70 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                        <div class="flex items-center gap-1.5 mt-0.5">
                            <span class="w-2 h-2 rounded-full {{ Auth::user()->role === 'ADMIN' ? 'bg-violet-500' : (Auth::user()->role === 'OPERATOR' ? 'bg-emerald-500' : 'bg-rose-500') }}"></span>
                            <span class="text-[11px] text-slate-600 font-mono truncate">{{ Auth::user()->role }}</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Keluar" class="p-2 rounded-xl bg-rose-100 hover:bg-rose-500 text-rose-600 hover:text-white border border-rose-200 transition">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Right Main Workspace -->
        <div class="flex-1 min-w-0 flex flex-col">
            <!-- Top Bar: Clock + Weather + Scrolling Real-Time FX Ticker -->
            <header class="print:hidden sticky top-0 z-30 bg-white/85 backdrop-blur-2xl border-b border-rose-200/70 shadow-sm">
                <!-- Row 1: Mobile Toggle + Real-Time Clock + Live Weather + Quick Actions -->
                <div class="px-3 sm:px-6 lg:px-8 py-2 sm:py-2.5 flex items-center justify-between gap-2 border-b border-rose-100">
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <button onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl bg-rose-100 text-rose-600 border border-rose-200 shrink-0">
                            <i data-lucide="menu" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </button>

                        <!-- Live Clock -->
                        <div class="flex items-center gap-2 px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl bg-gradient-to-r from-rose-50 to-amber-50 border border-rose-200/80 shrink-0">
                            <i data-lucide="clock" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-rose-500"></i>
                            <div class="leading-tight">
                                <div class="flex items-center gap-1.5 sm:gap-2">
                                    <span id="liveClockTime" class="font-mono text-xs sm:text-sm font-extrabold text-slate-900">--:--:--</span>
                                    <span class="text-[9px] sm:text-[10px] font-bold px-1 sm:px-1.5 py-0.5 rounded bg-rose-500 text-white">WIB</span>
                                </div>
                                <span id="liveClockDate" class="hidden sm:block text-[11px] text-slate-600 font-medium">Memuat tanggal...</span>
                            </div>
                        </div>

                        <!-- World Hub Clocks -->
                        <div class="hidden xl:flex items-center gap-3 px-3 py-1.5 rounded-xl bg-violet-50/90 border border-violet-200/70 text-xs font-mono text-slate-700">
                            <span class="flex items-center gap-1"><span class="text-emerald-600 font-bold">SIN</span> <span id="clockSin">--:--</span></span>
                            <span class="text-violet-300">|</span>
                            <span class="flex items-center gap-1"><span class="text-rose-500 font-bold">FRA</span> <span id="clockFra">--:--</span></span>
                            <span class="text-violet-300">|</span>
                            <span class="flex items-center gap-1"><span class="text-amber-600 font-bold">TYO</span> <span id="clockTyo">--:--</span></span>
                        </div>
                    </div>

                    <!-- Top Live Weather Widget -->
                    <div class="flex items-center gap-2 shrink-0">
                        @php
                            $wTemp = $topWeather['temperature_celsius'] ?? '--';
                            $wHum = $topWeather['humidity_pct'] ?? '--';
                            $wWind = $topWeather['wind_speed_kmh'] ?? '--';
                            $wLabel = $topWeather['condition_label'] ?? 'Cerah';
                            $wIcon = $topWeather['icon_name'] ?? 'cloud-sun';
                        @endphp
                        <div id="topWeatherWidget" class="flex items-center gap-2 sm:gap-3 px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/80">
                            <i data-lucide="{{ $wIcon }}" class="w-4 h-4 sm:w-5 sm:h-5 text-amber-500"></i>
                            <div class="leading-tight">
                                <div class="flex items-center gap-1 sm:gap-1.5">
                                    <span class="text-[11px] sm:text-xs font-extrabold text-slate-900">JKT</span>
                                    <span id="topWeatherTemp" class="font-mono text-[11px] sm:text-xs font-extrabold text-emerald-600">{{ $wTemp }}°C</span>
                                    <span id="topWeatherLabel" class="hidden md:inline text-[11px] text-emerald-700 font-semibold">• {{ $wLabel }}</span>
                                </div>
                                <div class="hidden sm:block text-[10px] text-slate-600 font-mono">
                                    Kelembaban <span id="topWeatherHum">{{ $wHum }}</span>% • Angin <span id="topWeatherWind">{{ $wWind }}</span> km/j
                                </div>
                            </div>
                        </div>

                        @if(!Auth::user()->isCustomer())
                        <a href="{{ route('shipments.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-md shadow-rose-200 transition">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Kirim Baru</span>
                        </a>
                        @endif
                    </div>
                </div>

                <!-- Row 2: Live Scrolling Multi-Country Exchange Rate Ticker -->
                <div class="bg-gradient-to-r from-rose-100/90 via-amber-50/90 to-emerald-100/90 px-4 py-1.5 flex items-center gap-3 overflow-hidden">
                    <div class="shrink-0 flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/90 border border-rose-200 text-[11px] font-extrabold text-rose-600 uppercase tracking-wider shadow-sm">
                        <i data-lucide="trending-up" class="w-3.5 h-3.5 text-emerald-500"></i>
                        <span>Kurs Valas Live</span>
                        <span id="fxSourceBadge" class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px]">
                            {{ ($topFxTicker['source'] ?? '') === 'LIVE_API' ? 'REAL-TIME' : 'SYNC' }}
                        </span>
                    </div>

                    <div class="fx-ticker-wrapper flex-1 overflow-hidden relative">
                        <div id="fxTickerTrack" class="fx-ticker-track items-center gap-5 text-xs">
                            @php $fxItems = $topFxTicker['items'] ?? []; @endphp
                            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                                @foreach($fxItems as $fx)
                                <div class="inline-flex items-center gap-2 shrink-0 px-3 py-1 rounded-lg bg-white/90 border border-rose-200/70 shadow-sm">
                                    <img src="https://flagcdn.com/w20/{{ $fx['flag'] }}.png" alt="{{ $fx['code'] }}" class="w-4 h-3 rounded-[2px] object-cover">
                                    <span class="font-extrabold text-slate-900">{{ $fx['code'] }}</span>
                                    <span class="text-slate-500 hidden md:inline">{{ $fx['country'] }}</span>
                                    <span class="font-mono text-emerald-700 font-bold">
                                        @if($fx['code'] === 'USD')
                                            $1 = Rp {{ number_format($fx['idr_value'], 0, ',', '.') }}
                                        @elseif($fx['code'] === 'IDR')
                                            Rp {{ number_format($fx['idr_value'], 0, ',', '.') }}/USD
                                        @else
                                            {{ number_format($fx['usd_rate'], $fx['usd_rate'] >= 100 ? 2 : 3) }}/$ (Rp {{ number_format($fx['idr_value'], 0, ',', '.') }})
                                        @endif
                                    </span>
                                </div>
                                @endforeach
                            @endfor
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="px-4 sm:px-6 lg:px-8 mt-4">
                @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between mb-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i>
                        <span class="text-sm font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
                @endif
                @if(session('error') || $errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 mb-4 shadow-sm">
                    <div class="flex items-center gap-2 font-semibold mb-1">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-600"></i>
                        <span>Perhatian:</span>
                    </div>
                    @if(session('error'))
                        <p class="text-sm ml-7">{{ session('error') }}</p>
                    @endif
                    @if($errors->any())
                        <ul class="list-disc list-inside text-sm ml-7 space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                @endif
            </div>

            <!-- Main Content -->
            <main class="flex-1 pb-12">
                @if(request()->routeIs('dashboard') || request()->routeIs('home'))
                    @yield('content')
                @else
                    <div class="mx-4 sm:mx-6 lg:mx-8 mt-2 bg-white/90 backdrop-blur-xl text-slate-900 rounded-3xl shadow-xl border border-rose-200/70 pb-10">
                        @yield('content')
                    </div>
                @endif
            </main>

            <footer class="border-t border-rose-200/60 bg-white/70 backdrop-blur-md py-4 px-6 text-center text-xs text-slate-600">
                <span class="font-bold text-rose-600">BioTrace Global</span> — Sistem Pelacakan Cold-Chain Spesimen Medis &amp; Uji Klinis
            </footer>
        </div>
    </div>
@else
    <main class="min-h-screen">
        @yield('content')
    </main>
@endif

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('appSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if (!sidebar || !overlay) return;
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
    }

    function updateLiveClocks() {
        const now = new Date();
        const wibEl = document.getElementById('liveClockTime');
        const dateEl = document.getElementById('liveClockDate');
        if (wibEl) {
            wibEl.textContent = now.toLocaleTimeString('id-ID', { timeZone: 'Asia/Jakarta', hour12: false });
        }
        if (dateEl) {
            dateEl.textContent = now.toLocaleDateString('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
        }
        const sinEl = document.getElementById('clockSin');
        const fraEl = document.getElementById('clockFra');
        const tyoEl = document.getElementById('clockTyo');
        if (sinEl) sinEl.textContent = now.toLocaleTimeString('en-GB', { timeZone: 'Asia/Singapore', hour: '2-digit', minute: '2-digit' });
        if (fraEl) fraEl.textContent = now.toLocaleTimeString('en-GB', { timeZone: 'Europe/Berlin', hour: '2-digit', minute: '2-digit' });
        if (tyoEl) tyoEl.textContent = now.toLocaleTimeString('en-GB', { timeZone: 'Asia/Tokyo', hour: '2-digit', minute: '2-digit' });
    }
    updateLiveClocks();
    setInterval(updateLiveClocks, 1000);

    async function refreshTopTelemetry() {
        try {
            const res = await fetch('{{ url("api/telemetry/live?fresh=1") }}', { cache: 'no-store' });
            if (!res.ok) return;
            const data = await res.json();

            if (data.weather && data.weather.Jakarta) {
                const jkt = data.weather.Jakarta;
                const tEl = document.getElementById('topWeatherTemp');
                const lEl = document.getElementById('topWeatherLabel');
                const hEl = document.getElementById('topWeatherHum');
                const wEl = document.getElementById('topWeatherWind');
                if (tEl && jkt.temperature_celsius !== null) tEl.textContent = `${jkt.temperature_celsius}°C`;
                if (lEl && jkt.condition_label) lEl.textContent = `• ${jkt.condition_label}`;
                if (hEl && jkt.humidity_pct !== null) hEl.textContent = jkt.humidity_pct;
                if (wEl && jkt.wind_speed_kmh !== null) wEl.textContent = jkt.wind_speed_kmh;
            }

            if (data.fx && Array.isArray(data.fx.items) && data.fx.items.length > 0) {
                const badge = document.getElementById('fxSourceBadge');
                if (badge) badge.textContent = data.fx.source === 'LIVE_API' ? 'REAL-TIME' : 'SYNC';

                const track = document.getElementById('fxTickerTrack');
                if (track) {
                    const fmtIdr = (v) => new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(v);
                    const htmlOne = data.fx.items.map(fx => {
                        let rateText = `${Number(fx.usd_rate).toFixed(fx.usd_rate >= 100 ? 2 : 3)}/$ (Rp ${fmtIdr(fx.idr_value)})`;
                        if (fx.code === 'USD') rateText = `$1 = Rp ${fmtIdr(fx.idr_value)}`;
                        if (fx.code === 'IDR') rateText = `Rp ${fmtIdr(fx.idr_value)}/USD`;
                        return `
                            <div class="inline-flex items-center gap-2 shrink-0 px-3 py-1 rounded-lg bg-white/90 border border-rose-200/70 shadow-sm">
                                <img src="https://flagcdn.com/w20/${fx.flag}.png" alt="${fx.code}" class="w-4 h-3 rounded-[2px] object-cover">
                                <span class="font-extrabold text-slate-900">${fx.code}</span>
                                <span class="text-slate-500 hidden md:inline">${fx.country}</span>
                                <span class="font-mono text-emerald-700 font-bold">${rateText}</span>
                            </div>`;
                    }).join('');
                    track.innerHTML = htmlOne + htmlOne;
                }
            }
        } catch (e) {}
    }
    setInterval(refreshTopTelemetry, 30000);

    if (window.lucide) {
        lucide.createIcons();
    }
</script>
@stack('scripts')
</body>
</html>
