@extends('layouts.app', ['title' => 'Masuk Portal'])

@section('content')
<div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 overflow-hidden">

    <!-- Cute, Soft & Aesthetic Pastel Background -->
    <img src="{{ asset('images/login-bg-aesthetic.svg') }}" alt="Background Estetik Medis" class="fixed inset-0 w-full h-full object-cover">

    <!-- Wide Horizontal Landscape Login Card (Memanjang ke Samping, Imut & Estetik) -->
    <div class="relative z-10 w-full max-w-6xl rounded-[32px] overflow-hidden bg-white/85 backdrop-blur-2xl border-2 border-white shadow-2xl shadow-rose-200/60 grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Wide Showcase Panel (7 cols): Web Title + Warm Medical Photos + Live Clock -->
        <div class="lg:col-span-7 relative p-5 sm:p-10 flex flex-col justify-between min-h-0 lg:min-h-[560px] overflow-hidden border-b lg:border-b-0 lg:border-r border-rose-100 bg-gradient-to-br from-rose-50/95 via-amber-50/85 to-emerald-50/90">

            <!-- Top Website Title & Live Status -->
            <div class="relative z-10 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-rose-400 via-pink-400 to-amber-300 p-0.5 shadow-md shadow-rose-200">
                        <div class="w-full h-full rounded-[14px] bg-white flex items-center justify-center">
                            <svg class="w-6 h-6 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 2a2 2 0 0 0-2 2v5H4a2 2 0 0 0-2 2v2c0 1.1.9 2 2 2h5v5c0 1.1.9 2 2 2h2a2 2 0 0 0 2-2v-5h5a2 2 0 0 0 2-2v-2a2 2 0 0 0-2-2h-5V4a2 2 0 0 0-2-2h-2z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <span class="text-2xl font-extrabold text-slate-900 tracking-tight">Bio<span class="text-rose-500">Trace</span> Global</span>
                        <span class="block text-[11px] uppercase tracking-widest text-emerald-600 font-bold">Sistem Pelacakan Cold-Chain Medis</span>
                    </div>
                </a>

                <div class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/90 border border-rose-200 text-xs shadow-sm">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-rose-500"></i>
                    <span id="liveClockTime" class="font-mono font-bold text-slate-900">--:--:--</span>
                    <span class="text-rose-500 font-bold">WIB</span>
                </div>
            </div>

            <!-- Middle Title & Description -->
            <div class="relative z-10 my-4 sm:my-6 max-w-xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-100 border border-rose-200 text-rose-700 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider mb-2 sm:mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>Portal Akses Terenkripsi</span>
                </span>
                <h1 class="text-xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                    Selamat Datang di Pusat Kontrol BioTrace
                </h1>
                <p class="hidden sm:block mt-3 text-sm text-slate-600 leading-relaxed">
                    Pantau suhu spesimen kriogenik (-196°C), pelacakan GPS kargo medis real-time, konversi valas transaksi global, dan peringatan dini rantai dingin dengan tampilan yang nyaman &amp; estetik.
                </p>
            </div>

            <!-- Bottom Horizontal Medical Photo Strip (Warm Bright Editions) -->
            <div class="relative z-10 space-y-2 sm:space-y-3">
                <div class="grid grid-cols-4 gap-1.5 sm:gap-2.5">
                    <div class="rounded-xl sm:rounded-2xl overflow-hidden border-2 border-white h-14 sm:h-24 shadow-md">
                        <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Lab Klinis Cerah" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-xl sm:rounded-2xl overflow-hidden border-2 border-white h-14 sm:h-24 shadow-md">
                        <img src="{{ asset('images/cryo-pastel.jpg') }}" alt="Biobank Kriogenik" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-xl sm:rounded-2xl overflow-hidden border-2 border-white h-14 sm:h-24 shadow-md">
                        <img src="{{ asset('images/logistics-air-warm.jpg') }}" alt="Kargo Udara Medis" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-xl sm:rounded-2xl overflow-hidden border-2 border-white h-14 sm:h-24 shadow-md">
                        <img src="{{ asset('images/biotech-bright.jpg') }}" alt="Riset Medis" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-mono pt-1">
                    <span>IATA CEIV Pharma • GLP &amp; HIPAA Standard</span>
                    <a href="{{ route('landing') }}" class="text-rose-600 hover:text-rose-800 font-sans font-bold inline-flex items-center gap-1">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Login Form Panel (5 cols) -->
        <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-center bg-white/90">
            @auth
            <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] text-emerald-700 font-bold uppercase">Sesi Aktif</p>
                    <p class="text-xs text-slate-800 font-semibold truncate">{{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
                </div>
                <a href="{{ route('dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-xl bg-emerald-500 text-white text-xs font-extrabold hover:bg-emerald-600 shadow-sm">
                    Ke Dashboard
                </a>
            </div>
            @endauth

            <div class="mb-5">
                <h2 class="text-2xl font-extrabold text-slate-900">Masuk Akun Pengguna</h2>
                <p class="text-xs text-slate-500 mt-1">Gunakan surel terdaftar atau akses cepat 1-klik di bawah ini</p>

                @if($errors->any())
                <div class="mt-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                    @foreach($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Akses Demo Cepat -->
            <div class="mb-5 pb-5 border-b border-rose-100">
                <span class="block text-[11px] font-extrabold text-rose-500 uppercase tracking-wider mb-2.5">
                    Akses Demo Cepat (1-Klik)
                </span>
                <div class="grid grid-cols-3 gap-2.5">
                    <a href="{{ route('quick-login', 'admin') }}" class="flex flex-col items-center justify-center p-3 rounded-2xl border border-violet-200 bg-violet-50 hover:bg-violet-100 text-violet-700 text-xs font-bold transition shadow-sm">
                        <i data-lucide="shield-check" class="w-5 h-5 mb-1 text-violet-500"></i>
                        <span>Admin</span>
                    </a>
                    <a href="{{ route('quick-login', 'operator') }}" class="flex flex-col items-center justify-center p-3 rounded-2xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold transition shadow-sm">
                        <i data-lucide="stethoscope" class="w-5 h-5 mb-1 text-emerald-500"></i>
                        <span>Operator</span>
                    </a>
                    <a href="{{ route('quick-login', 'customer') }}" class="flex flex-col items-center justify-center p-3 rounded-2xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition shadow-sm">
                        <i data-lucide="flask-conical" class="w-5 h-5 mb-1 text-rose-500"></i>
                        <span>Customer</span>
                    </a>
                </div>
            </div>

            <form class="space-y-4" action="{{ route('login') }}" method="POST">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Surel</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', 'admin@biotrace.io') }}"
                        class="block w-full rounded-xl bg-rose-50/40 border border-rose-200 px-4 py-2.5 text-slate-900 placeholder-slate-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-200 text-sm outline-none">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kata Sandi</label>
                    <input id="password" name="password" type="password" required value="password"
                        class="block w-full rounded-xl bg-rose-50/40 border border-rose-200 px-4 py-2.5 text-slate-900 placeholder-slate-400 focus:border-rose-400 focus:ring-2 focus:ring-rose-200 text-sm outline-none">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input id="remember" name="remember" type="checkbox" checked class="rounded border-rose-300 text-rose-500">
                        <span>Ingat sesi</span>
                    </label>
                    <a href="{{ route('register') }}" class="text-rose-600 hover:text-rose-800 font-bold">Daftar Akun Baru</a>
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-3 px-4 rounded-2xl shadow-lg shadow-rose-300/50 text-sm font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 transition">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk &amp; Buka Dashboard</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
