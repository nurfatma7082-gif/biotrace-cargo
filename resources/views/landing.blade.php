@extends('layouts.app', ['title' => 'Halaman Utama'])

@section('content')
<div class="relative min-h-screen flex flex-col">
    <!-- Aesthetic Pastel Background -->
    <img src="{{ asset('images/login-bg-aesthetic.svg') }}" alt="" class="fixed inset-0 w-full h-full object-cover -z-10 pointer-events-none">

    <!-- Top Navigation & Live Telemetry Bar -->
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-2xl border-b border-rose-200/70 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-0.5 shadow-md shadow-rose-200">
                    <div class="w-full h-full rounded-[14px] bg-white flex items-center justify-center">
                        <svg class="w-5 h-5 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z"/>
                        </svg>
                    </div>
                </div>
                <div>
                    <span class="text-xl font-extrabold text-slate-900 tracking-tight">Bio<span class="text-rose-500">Trace</span> Global</span>
                    <span class="block text-[10px] uppercase tracking-widest text-emerald-600 font-bold">Cold-Chain Medis Indonesia</span>
                </div>
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Live Clock -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-xs">
                    <i data-lucide="clock" class="w-4 h-4 text-rose-500"></i>
                    <span id="liveClockTime" class="font-mono font-bold text-slate-900">--:--:--</span>
                    <span class="text-rose-600 font-bold">WIB</span>
                </div>

                <!-- Live Weather -->
                <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs">
                    <i data-lucide="{{ $weather['icon_name'] ?? 'cloud-sun' }}" class="w-4 h-4 text-amber-500"></i>
                    <span class="font-bold text-slate-900">Jakarta {{ $weather['temperature_celsius'] ?? '--' }}°C</span>
                    <span class="text-emerald-700 font-semibold">• {{ $weather['condition_label'] ?? 'Cerah' }}</span>
                </div>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-emerald-400 to-teal-500 hover:brightness-105 shadow-md transition">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span>Buka Dashboard</span>
                    </a>
                @endauth

                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 shadow-md shadow-rose-200 hover:brightness-105 transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>{{ auth()->check() ? 'Halaman Login' : 'Masuk Portal Login' }}</span>
                </a>
            </div>
        </div>

        <!-- Live Horizontal FX Ticker -->
        <div class="bg-gradient-to-r from-rose-100/90 via-amber-50/90 to-emerald-100/90 px-4 py-1.5 flex items-center gap-3 overflow-hidden border-t border-rose-100">
            <div class="shrink-0 flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/90 border border-rose-200 text-[11px] font-extrabold text-rose-600 uppercase">
                <i data-lucide="trending-up" class="w-3.5 h-3.5 text-emerald-500"></i>
                <span>Kurs Live</span>
            </div>
            <div class="fx-ticker-wrapper flex-1 overflow-hidden">
                <div class="fx-ticker-track items-center gap-5 text-xs">
                    @php $fxItems = $fxData['items'] ?? []; @endphp
                    @for($c = 0; $c < 2; $c++)
                        @foreach($fxItems as $fx)
                        <div class="inline-flex items-center gap-2 shrink-0 px-3 py-1 rounded-lg bg-white/90 border border-rose-200/70 shadow-sm">
                            <img src="https://flagcdn.com/w20/{{ $fx['flag'] }}.png" alt="{{ $fx['code'] }}" class="w-4 h-3 rounded-[2px] object-cover">
                            <span class="font-bold text-slate-900">{{ $fx['code'] }}</span>
                            <span class="font-mono text-emerald-700 font-bold">Rp {{ number_format($fx['idr_value'], 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-8 space-y-5 sm:space-y-8">
        <section class="relative rounded-2xl sm:rounded-[32px] overflow-hidden border-2 border-white shadow-2xl shadow-rose-200/50 lg:min-h-[410px] grid grid-cols-1 lg:grid-cols-12 bg-white/85 backdrop-blur-xl">
            <div class="lg:col-span-7 p-5 sm:p-12 flex flex-col justify-center space-y-4 sm:space-y-5">
                <div class="inline-flex w-fit items-center gap-2 px-3.5 py-1.5 rounded-full bg-rose-100 border border-rose-200 text-rose-700 text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    <span>Platform Rantai Dingin Medis &amp; Bioteknologi</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 leading-tight">
                    BioTrace Global — Kontrol Suhu &amp; Pelacakan Spesimen Medis
                </h1>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    Pantau perjalanan sel punca kriogenik (-196°C), biopsi tumor dry-ice (-80°C), dan sampel uji klinis antar rumah sakit internasional dengan telemetri GPS langsung, cuaca hub udara, serta konversi valas &amp; berita kesehatan terkini.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl text-sm font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-lg shadow-rose-300/60 transition">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Masuk ke Halaman Login</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                    @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Daftar Personel Baru</span>
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                        <i data-lucide="activity" class="w-4 h-4"></i>
                        <span>Langsung ke Dashboard</span>
                    </a>
                    @endguest
                </div>
            </div>

            <div class="lg:col-span-5 relative min-h-[260px]">
                <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Pelacakan Kargo Medis Global" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-rose-950/50 via-transparent to-transparent"></div>
            </div>
        </section>

        <!-- Horizontal Medical Gallery Strip (2x2 di HP, 4 Sejajar di Desktop) -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-white shadow-lg h-32 sm:h-44 group">
                <img src="{{ asset('images/cryo-pastel.jpg') }}" alt="Biobank Kriogenik" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent p-4 flex flex-col justify-end">
                    <span class="text-[11px] font-bold font-mono text-emerald-200">-196°C LN2 VAPOR</span>
                    <h3 class="text-sm font-extrabold text-white">Penyimpanan Kriogenik</h3>
                </div>
            </div>
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-white shadow-lg h-32 sm:h-44 group">
                <img src="{{ asset('images/logistics-air-warm.jpg') }}" alt="Kargo Udara Medis" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent p-4 flex flex-col justify-end">
                    <span class="text-[11px] font-bold font-mono text-amber-200">IATA CEIV PHARMA</span>
                    <h3 class="text-sm font-extrabold text-white">Kargo Udara Prioritas</h3>
                </div>
            </div>
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-white shadow-lg h-32 sm:h-44 group">
                <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Inspeksi Lab Klinis" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent p-4 flex flex-col justify-end">
                    <span class="text-[11px] font-bold font-mono text-rose-200">BSL-2 VERIFIED</span>
                    <h3 class="text-sm font-extrabold text-white">Verifikasi Sampel Klinis</h3>
                </div>
            </div>
            <div class="relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 border-white shadow-lg h-32 sm:h-44 group">
                <img src="{{ asset('images/biotech-bright.jpg') }}" alt="Riset Biomedis" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent p-4 flex flex-col justify-end">
                    <span class="text-[11px] font-bold font-mono text-violet-200">2°C – 8°C CHILLED</span>
                    <h3 class="text-sm font-extrabold text-white">Uji Klinis &amp; Vaksin</h3>
                </div>
            </div>
        </section>

        <!-- Transport Modes & Live Global Medical News Preview -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 rounded-3xl bg-white/85 backdrop-blur-xl border border-rose-200/70 p-6 shadow-xl space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                    <i data-lucide="route" class="w-5 h-5 text-rose-500"></i>
                    <span>Moda Transportasi Cold-Chain</span>
                </h2>
                <div class="space-y-3">
                    @foreach($transport as $t)
                    <div class="p-4 rounded-2xl bg-gradient-to-r from-rose-50/80 to-amber-50/80 border border-rose-100 flex items-center gap-4">
                        <div class="w-11 h-11 rounded-xl bg-white border border-rose-200 flex items-center justify-center shrink-0 shadow-sm">
                            <i data-lucide="{{ $t['icon'] }}" class="w-5 h-5 text-rose-500"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">{{ $t['title'] }}</h3>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $t['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-7 rounded-3xl bg-white/85 backdrop-blur-xl border border-emerald-200/70 p-6 shadow-xl">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                        <i data-lucide="newspaper" class="w-5 h-5 text-rose-500"></i>
                        <span>Berita Kesehatan Global Terkini</span>
                    </h2>
                    <span class="px-2.5 py-1 rounded-full bg-rose-100 border border-rose-200 text-[11px] font-bold text-rose-700">LIVE FEED</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($globalNews as $news)
                    <a href="{{ $news['url'] }}" @if($news['is_live']) target="_blank" rel="noopener noreferrer" @endif class="rounded-2xl bg-rose-50/50 hover:bg-rose-50 border border-rose-100 overflow-hidden flex flex-col transition group">
                        <img src="{{ asset($news['image']) }}" alt="{{ $news['title'] }}" class="h-28 w-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="p-3.5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] font-mono text-emerald-700 font-bold">{{ $news['source'] }} • {{ $news['published_at'] }}</span>
                                <h3 class="text-xs font-bold text-slate-900 mt-1 line-clamp-3">{{ $news['title'] }}</h3>
                            </div>
                            <span class="text-[11px] font-bold text-rose-600 mt-2 inline-flex items-center gap-1">
                                Baca <i data-lucide="external-link" class="w-3 h-3"></i>
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-rose-200/60 bg-white/75 py-4 text-center text-xs text-slate-600">
        BioTrace Global — Platform Pelacakan Rantai Dingin Spesimen Medis &amp; Uji Klinis
    </footer>
</div>
@endsection
