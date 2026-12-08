@extends('layouts.app', ['title' => 'Dashboard Operasional'])

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-4 sm:pt-6 space-y-4 sm:space-y-6">

    <!-- 1. TOP HERO BANNER: Disesuaikan per Peran (Customer / Operator / Admin) -->
    <section class="relative overflow-hidden rounded-2xl sm:rounded-[28px] border-2 border-white shadow-xl shadow-rose-200/50 bg-white/85 backdrop-blur-xl">
        <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Operasi Rantai Dingin Medis" class="absolute inset-0 w-full h-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-rose-50/95 via-amber-50/85 to-emerald-50/85"></div>

        <div class="relative p-4 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-6">
            <div class="max-w-2xl">
                @if(Auth::user()->isAdmin())
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-100 border border-rose-200 text-rose-700 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider mb-2 sm:mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Pusat Kontrol Eksekutif &amp; Audit Manajemen</span>
                    </div>
                    <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Dashboard Eksekutif BioTrace
                    </h1>
                    <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Kendali penuh rantai dingin global, performa ketepatan carrier, laporan manajemen eksekutif &amp; audit GxP, serta pemantauan suhu lintas benua.
                    </p>
                @elseif(Auth::user()->isOperator())
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 border border-amber-200 text-amber-800 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider mb-2 sm:mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Meja Operasi Lapangan &amp; Kurir Cold-Chain</span>
                    </div>
                    <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Operasional Lapangan &amp; Pemantauan Transit
                    </h1>
                    <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Kelola pergerakan armada aktif, catat scan titik kontrol suhu di transit hub, dan tangani keterlambatan atau pengecualian secara cepat.
                    </p>
                @else
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 border border-emerald-200 text-emerald-800 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider mb-2 sm:mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span>Portal Pemantauan Spesimen • {{ Auth::user()->organization ?? Auth::user()->name }}</span>
                    </div>
                    <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Pelacakan Spesimen Klinis Anda
                    </h1>
                    <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Pantau posisi GPS, kepatuhan suhu kriogenik, riwayat transit, dan notifikasi kedatangan kiriman milik instansi Anda secara real-time.
                    </p>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5 sm:gap-3">
                @if(Auth::user()->isCustomer())
                    <form action="{{ route('shipments.index') }}" method="GET" class="flex items-center gap-2 bg-white/95 border border-rose-200 rounded-xl px-3 py-1.5 shadow-sm">
                        <i data-lucide="search" class="w-4 h-4 text-rose-500 shrink-0"></i>
                        <input type="text" name="q" placeholder="Cari No. Resi (BIO-...)" class="w-36 sm:w-44 text-xs font-semibold text-slate-800 bg-transparent border-0 focus:ring-0 p-0 placeholder-slate-400">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-500 text-white text-[11px] font-bold hover:bg-rose-600 transition">Lacak</button>
                    </form>
                    <a href="{{ route('shipments.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-800 bg-white/90 hover:bg-white border border-rose-200 shadow-sm transition">
                        <i data-lucide="list-checks" class="w-4 h-4 text-rose-500"></i>
                        <span>Kiriman Saya</span>
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-amber-800 bg-amber-50/90 hover:bg-amber-100 border border-amber-200 shadow-sm transition">
                        <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                        <span>Insiden Suhu</span>
                    </a>
                @elseif(Auth::user()->isOperator())
                    <a href="{{ route('shipments.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-800 bg-white/90 hover:bg-white border border-rose-200 shadow-sm transition">
                        <i data-lucide="list-checks" class="w-4 h-4 text-rose-500"></i>
                        <span>Daftar Manifes</span>
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-amber-800 bg-amber-50/90 hover:bg-amber-100 border border-amber-200 shadow-sm transition">
                        <i data-lucide="shield-alert" class="w-4 h-4 text-amber-600"></i>
                        <span>Pengecualian Suhu</span>
                    </a>
                    <a href="{{ route('shipments.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-lg shadow-rose-300/50 transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Kirim Baru</span>
                    </a>
                @else
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-violet-800 bg-violet-50/95 hover:bg-violet-100 border border-violet-200 shadow-sm transition">
                        <i data-lucide="file-bar-chart-2" class="w-4 h-4 text-violet-600"></i>
                        <span>Laporan Manajemen</span>
                    </a>
                    <a href="{{ route('shipments.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-800 bg-white/90 hover:bg-white border border-rose-200 shadow-sm transition">
                        <i data-lucide="list-checks" class="w-4 h-4 text-rose-500"></i>
                        <span>Daftar Manifes</span>
                    </a>
                    <a href="{{ route('shipments.create') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-lg shadow-rose-300/50 transition">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Kirim Baru</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- 2. 5 KPI CARDS ROW (Tanpa Terpotong Elipsis, Rapi di HP & Desktop) -->
    <section class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-2.5 sm:gap-4">
        <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-rose-400 to-pink-500 text-white shadow-lg shadow-rose-200/70 border border-rose-200 flex items-center justify-between gap-1.5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide text-rose-50 leading-tight">Total Pengiriman</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1 font-mono">{{ $totalShipments }}</p>
                <p class="text-[10px] sm:text-[11px] text-rose-50/90 mt-0.5 leading-tight">{{ Auth::user()->isCustomer() ? 'Milik instansi' : 'Koridor klinis' }}</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-white/25 backdrop-blur flex items-center justify-center">
                <i data-lucide="boxes" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
            </div>
        </div>

        <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-sky-400 to-blue-500 text-white shadow-lg shadow-sky-200/70 border border-sky-200 flex items-center justify-between gap-1.5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide text-sky-50 leading-tight">Dalam Perjalanan</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1 font-mono">{{ $inTransitCount }}</p>
                <p class="text-[10px] sm:text-[11px] text-sky-50/90 mt-0.5 leading-tight">Telemetry live</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-white/25 backdrop-blur flex items-center justify-center">
                <i data-lucide="plane-takeoff" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
            </div>
        </div>

        <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-lg shadow-emerald-200/70 border border-emerald-200 flex items-center justify-between gap-1.5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide text-emerald-50 leading-tight">Terkirim</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1 font-mono">{{ $deliveredCount }}</p>
                <p class="text-[10px] sm:text-[11px] text-emerald-50/90 mt-0.5 leading-tight">Selesai aman</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-white/25 backdrop-blur flex items-center justify-center">
                <i data-lucide="package-check" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
            </div>
        </div>

        <div class="rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-amber-400 to-orange-400 text-white shadow-lg shadow-amber-200/70 border border-amber-200 flex items-center justify-between gap-1.5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide text-amber-50 leading-tight">Tertunda</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1 font-mono">{{ $delayedCount }}</p>
                <p class="text-[10px] sm:text-[11px] text-amber-50/95 mt-0.5 leading-tight">{{ $totalShipments > 0 ? round(($delayedCount / $totalShipments) * 100, 1) : 0 }}% volume</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-white/25 backdrop-blur flex items-center justify-center">
                <i data-lucide="clock-alert" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
            </div>
        </div>

        <div class="col-span-2 sm:col-span-1 rounded-2xl p-3.5 sm:p-4 bg-gradient-to-br from-violet-400 to-purple-500 text-white shadow-lg shadow-violet-200/70 border border-violet-200 flex items-center justify-between gap-1.5">
            <div class="min-w-0">
                <p class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wide text-violet-50 leading-tight">Pengecualian</p>
                <p class="text-2xl sm:text-3xl font-extrabold mt-1 font-mono">{{ $openExceptionsCount }}</p>
                <p class="text-[10px] sm:text-[11px] text-violet-50/90 mt-0.5 leading-tight">Butuh mitigasi</p>
            </div>
            <div class="w-8 h-8 sm:w-10 sm:h-10 shrink-0 rounded-xl bg-white/25 backdrop-blur flex items-center justify-center">
                <i data-lucide="shield-alert" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
            </div>
        </div>
    </section>

    <!-- 2B. ANALYTICS CHARTS & ROLE-SPECIFIC WORKSPACE -->
    @if(Auth::user()->isOperator())
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
        <!-- Operator Operational Dispatch Queue (7 cols) -->
        <div class="lg:col-span-7 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 sm:p-6 shadow-xl shadow-amber-100/70 flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-900">Meja Tugas Kurir &amp; Transit Aktif</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-extrabold font-mono border border-amber-200">{{ $operatorQueue->count() }} Prioritas</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5">Fokus operasional lapangan: perbarui status transit, catat suhu titik kontrol, dan tangani keterlambatan.</p>
                </div>
                <a href="{{ route('exceptions.index', ['status' => 'OPEN']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition">
                    <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                    <span>{{ $openExceptionsCount }} Pengecualian Terbuka</span>
                </a>
            </div>

            <div class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                @forelse($operatorQueue as $op)
                    <div class="p-3 rounded-2xl border {{ $op->is_delayed || $op->openExceptions->count() > 0 ? 'bg-amber-50/85 border-amber-200' : 'bg-slate-50/90 border-slate-100' }} flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-extrabold text-slate-900">{{ $op->shipment_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $op->is_delayed ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700' }}">
                                    {{ str_replace('_', ' ', $op->status) }}
                                </span>
                                @if($op->is_delayed)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-200 text-amber-900">TERTUNDA +{{ $op->delay_hours }}j</span>
                                @endif
                                @if($op->openExceptions->count() > 0)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-200 text-rose-900">{{ $op->openExceptions->count() }} INSIDEN</span>
                                @endif
                            </div>
                            <p class="text-xs font-semibold text-slate-700 mt-1 truncate">
                                {{ $op->origin?->city ?? $op->origin?->facility_name }} &rarr; {{ $op->destination?->city ?? $op->destination?->facility_name }} • {{ $op->carrier?->name ?? 'BioCarrier' }}
                            </p>
                        </div>
                        <a href="{{ route('shipments.show', $op) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shrink-0 transition">
                            <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i>
                            <span>Catat Scan / Update</span>
                        </a>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-500">Semua antrean transit lapangan telah selesai ditangani.</div>
                @endforelse
            </div>
        </div>

        <!-- Operator Status Bar Chart (5 cols) -->
        <div class="lg:col-span-5 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 sm:p-6 shadow-xl shadow-rose-100/70 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Pengiriman per Status</h2>
                    <p class="text-xs text-slate-600">Distribusi manifes aktif yang dipantau operator</p>
                </div>
                <div class="px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 text-right shrink-0">
                    <span class="block text-lg font-extrabold font-mono text-sky-700 leading-none">{{ $totalShipments }}</span>
                    <span class="text-[10px] font-bold text-sky-600">Total Kiriman</span>
                </div>
            </div>
            <div class="h-48 sm:h-52">
                <canvas id="statusBarChart"></canvas>
            </div>
        </div>
    </section>
    @else
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-6">
        <!-- Chart 1: Pengiriman per Status (5 cols) -->
        <div class="lg:col-span-5 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 sm:p-6 shadow-xl shadow-rose-100/70 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-3 mb-3">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Pengiriman per Status</h2>
                    <p class="text-xs text-slate-600">Ringkasan status seluruh manifes {{ Auth::user()->isCustomer() ? 'instansi Anda' : 'aktif' }}</p>
                </div>
                <div class="px-3 py-1.5 rounded-xl bg-sky-50 border border-sky-200 text-right shrink-0">
                    <span class="block text-lg font-extrabold font-mono text-sky-700 leading-none">{{ $totalShipments }}</span>
                    <span class="text-[10px] font-bold text-sky-600">Total Kiriman</span>
                </div>
            </div>
            <div class="h-48 sm:h-52">
                <canvas id="statusBarChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Tingkat Keterlambatan per Carrier (Admin) OR Kepatuhan Suhu (Customer) (4 cols) -->
        <div class="lg:col-span-4 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 sm:p-6 shadow-xl shadow-amber-100/70 flex flex-col justify-between">
            @if(Auth::user()->isAdmin())
                <div class="flex items-start justify-between gap-2 mb-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Keterlambatan per Carrier</h2>
                        <p class="text-xs text-slate-600">Distribusi delay rate antar mitra logistik</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-extrabold font-mono border border-amber-200">{{ $avgDelayRate }}% Avg</span>
                </div>
                <div class="grid grid-cols-12 items-center gap-3">
                    <div class="col-span-6 h-44 relative flex items-center justify-center">
                        <canvas id="carrierDelayChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-lg font-extrabold font-mono text-slate-900">{{ $avgDelayRate }}%</span>
                            <span class="text-[9px] font-bold uppercase text-slate-500">Avg Delay</span>
                        </div>
                    </div>
                    <div class="col-span-6 space-y-2 max-h-44 overflow-y-auto pr-1">
                        @foreach($carrierDelayStats as $idx => $cd)
                            <div class="flex items-center justify-between gap-2 text-xs p-2 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="font-bold text-slate-800 truncate">{{ $cd['name'] }}</span>
                                <span class="font-mono font-extrabold {{ $cd['delay_rate'] > 0 ? 'text-amber-600' : 'text-emerald-600' }} shrink-0">{{ $cd['delay_rate'] }}%</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="flex items-start justify-between gap-2 mb-3">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Integritas Rantai Dingin Anda</h2>
                        <p class="text-xs text-slate-600">Kepatuhan suhu &amp; ketepatan waktu instansi</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-extrabold font-mono border border-emerald-200">
                        {{ $totalShipments > 0 ? round((($totalShipments - $delayedCount) / $totalShipments) * 100, 1) : 100 }}% Tepat Waktu
                    </span>
                </div>
                <div class="space-y-2.5">
                    <div class="p-3 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">Cryo LN2 (-196°C)</span>
                        <span class="font-mono font-extrabold text-rose-600">{{ $tempBreakdown['CRYO_LN2'] ?? 0 }} kiriman</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-violet-50 border border-violet-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">Dry Ice (-80°C)</span>
                        <span class="font-mono font-extrabold text-violet-600">{{ $tempBreakdown['DRY_ICE'] ?? 0 }} kiriman</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">Chilled (2°C – 8°C)</span>
                        <span class="font-mono font-extrabold text-emerald-600">{{ $tempBreakdown['CHILLED'] ?? 0 }} kiriman</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Panel 3: Role-Specific Action Center (3 cols) -->
        <div class="lg:col-span-3 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 shadow-xl shadow-violet-100/70 flex flex-col justify-between">
            @if(Auth::user()->isAdmin())
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-extrabold text-slate-900">Kendali Eksekutif</h2>
                        <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-extrabold uppercase">Admin Only</span>
                    </div>
                    <div class="space-y-1.5">
                        <a href="{{ route('reports.index') }}" class="flex items-center justify-between p-2 rounded-xl bg-gradient-to-r from-rose-50 to-amber-50 hover:from-rose-100 hover:to-amber-100 border border-rose-200 transition text-xs font-bold text-slate-800">
                            <span class="flex items-center gap-2"><i data-lucide="file-bar-chart-2" class="w-4 h-4 text-rose-500"></i> Laporan Manajemen</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between p-2 rounded-xl bg-sky-50/70 hover:bg-sky-100/80 border border-sky-200 transition text-xs font-bold text-slate-800">
                            <span class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-sky-600"></i> Pengguna &amp; Peran</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                        </a>
                        <a href="{{ route('admin.audit-logs.index') }}" class="flex items-center justify-between p-2 rounded-xl bg-amber-50/70 hover:bg-amber-100/80 border border-amber-200 transition text-xs font-bold text-slate-800">
                            <span class="flex items-center gap-2"><i data-lucide="history" class="w-4 h-4 text-amber-600"></i> Audit Log Sistem</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                        </a>
                        <a href="{{ route('carriers.index') }}" class="flex items-center justify-between p-2 rounded-xl bg-emerald-50/70 hover:bg-emerald-100/80 border border-emerald-200 transition text-xs font-bold text-slate-800">
                            <span class="flex items-center gap-2"><i data-lucide="plane" class="w-4 h-4 text-emerald-600"></i> Carrier Bersertifikat</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                        </a>
                        <a href="{{ route('locations.index') }}" class="flex items-center justify-between p-2 rounded-xl bg-violet-50/70 hover:bg-violet-100/80 border border-violet-200 transition text-xs font-bold text-slate-800">
                            <span class="flex items-center gap-2"><i data-lucide="building-2" class="w-4 h-4 text-violet-600"></i> Fasilitas &amp; Hub</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400"></i>
                        </a>
                    </div>
                </div>
                <a href="{{ route('reports.export') }}" class="mt-3 w-full inline-flex items-center justify-center gap-2 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Unduh Audit CSV</span>
                </a>
            @else
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-extrabold text-slate-900">Notifikasi Instansi</h2>
                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-extrabold font-mono">{{ $customerNotifications->count() }} Info</span>
                    </div>
                    <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                        @forelse($customerNotifications as $notif)
                            <div class="p-2.5 rounded-xl bg-rose-50/70 border border-rose-100 text-xs">
                                <p class="font-extrabold text-slate-900 truncate">{{ $notif->title ?? 'Pembaruan Pengiriman' }}</p>
                                <p class="text-[11px] text-slate-600 line-clamp-2 mt-0.5">{{ $notif->message }}</p>
                                <span class="text-[10px] text-slate-400 block mt-1">{{ $notif->created_at?->diffForHumans() }}</span>
                            </div>
                        @empty
                            <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-100 text-center">
                                <i data-lucide="shield-check" class="w-6 h-6 text-emerald-600 mx-auto mb-1"></i>
                                <p class="text-xs font-bold text-emerald-800">Semua spesimen aman</p>
                                <p class="text-[11px] text-emerald-700/80 mt-0.5">Tidak ada peringatan suhu aktif pada akun Anda.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </section>
    @endif

    <!-- 3. LIVE TRACKING MAP + ACTIVE SHIPMENT TELEMETRY PANEL -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Map (8 cols) -->
        <div class="lg:col-span-8 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white shadow-xl shadow-rose-100/70 overflow-hidden flex flex-col">
            <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-b border-rose-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-rose-50 via-amber-50 to-emerald-50">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 border border-rose-200 flex items-center justify-center shrink-0">
                        <i data-lucide="radar" class="w-5 h-5 text-rose-500"></i>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900 flex flex-wrap items-center gap-2">
                            <span>Peta Live Tracking Koridor Global</span>
                            <span id="mapApiStatus" class="px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-emerald-100 text-emerald-700 border border-emerald-200">
                                Menghubungkan API...
                            </span>
                        </h2>
                        <p class="text-[11px] sm:text-xs text-slate-600 truncate">Rute aktual spesimen, titik fasilitas, dan posisi armada real-time</p>
                    </div>
                </div>
                <div class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-2">
                    <select id="mapQuickZoom" onchange="handleQuickZoom(this.value)" class="col-span-3 sm:w-auto px-2.5 py-1.5 rounded-xl text-xs font-bold bg-white text-slate-700 border border-rose-200 outline-none shadow-sm">
                        <option value="all">Zoom: Semua Rute</option>
                        <option value="java">Koridor Jawa (Darat &amp; Laut)</option>
                        <option value="-6.1970,106.8480,15">Titik: RSCM Jakarta (15x)</option>
                        <option value="-6.8998,107.6033,15">Titik: Bio Farma Bandung (15x)</option>
                        <option value="-6.1045,106.8805,14">Titik: Tj. Priok Jakarta (14x)</option>
                        <option value="-7.2025,112.7330,14">Titik: Tj. Perak Surabaya (14x)</option>
                        <option value="-6.1275,106.6537,14">Titik: Bandara CGK (14x)</option>
                        <option value="1.3644,103.9915,14">Titik: Singapura Changi (14x)</option>
                        <option value="50.0379,8.5622,14">Titik: Frankfurt FRA (14x)</option>
                        <option value="52.5256,13.3780,15">Titik: Charite Berlin (15x)</option>
                    </select>
                    <button onclick="loadLiveTracking(true)" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] sm:text-xs font-bold bg-rose-100 text-rose-700 border border-rose-200 hover:bg-rose-200 transition whitespace-nowrap">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                        <span>Sync</span>
                    </button>
                    <button id="toggleLiveAnimBtn" onclick="toggleLiveSimulation()" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] sm:text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200 hover:bg-emerald-200 transition whitespace-nowrap">
                        <i data-lucide="radio" class="w-3.5 h-3.5 animate-pulse"></i>
                        <span id="liveAnimLabel">Live: ON</span>
                    </button>
                    <button onclick="fitAllRoutes()" class="inline-flex items-center justify-center gap-1 px-2.5 py-1.5 rounded-xl text-[11px] sm:text-xs font-bold bg-white text-slate-700 border border-slate-200 hover:bg-slate-50 transition whitespace-nowrap">
                        <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </button>
                </div>
            </div>

            <div class="relative flex-1 min-h-[290px] sm:min-h-[410px]">
                <div id="map" class="w-full h-[290px] sm:h-[420px] z-10 bg-rose-50"></div>

                <!-- Map Legend & Live Coord Overlay -->
                <div class="absolute bottom-3 left-3 right-3 z-[400] flex flex-wrap items-center justify-between gap-2 pointer-events-none">
                    <div class="pointer-events-auto px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-md border border-rose-200 text-[11px] flex flex-wrap items-center gap-3 text-slate-700 font-semibold shadow-md">
                        <span class="inline-flex items-center gap-1 text-amber-700 font-bold">
                            <i data-lucide="plane" class="w-3.5 h-3.5"></i> Udara
                        </span>
                        <span class="inline-flex items-center gap-1 text-emerald-700 font-bold">
                            <i data-lucide="truck" class="w-3.5 h-3.5"></i> Darat
                        </span>
                        <span class="inline-flex items-center gap-1 text-violet-700 font-bold">
                            <i data-lucide="ship" class="w-3.5 h-3.5"></i> Air / Laut
                        </span>
                        <span class="text-slate-300">|</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Transit</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Alert</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Selesai</span>
                    </div>
                    <div id="mapLiveTicker" class="pointer-events-auto px-3.5 py-2 rounded-xl bg-white/95 backdrop-blur-md border border-emerald-200 text-[11px] font-mono font-bold text-emerald-700 shadow-md">
                        Memuat koordinat GPS...
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Fleet Sidebar Panel (4 cols) -->
        <div class="lg:col-span-4 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white shadow-xl shadow-rose-100/70 flex flex-col overflow-hidden">
            <div class="px-5 py-4 border-b border-rose-100 flex items-center justify-between bg-gradient-to-r from-violet-50 via-rose-50 to-amber-50">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="navigation" class="w-4 h-4 text-rose-500"></i>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Armada &amp; Beacon Aktif</h2>
                </div>
                <span class="text-[11px] font-mono font-bold text-rose-600 bg-rose-100 px-2 py-0.5 rounded-lg">{{ $activeShipments->count() }} Unit</span>
            </div>

            <div class="p-3.5 sm:p-4 flex lg:block gap-3 overflow-x-auto lg:overflow-y-auto lg:space-y-3 lg:max-h-[420px] snap-x">
                @forelse($activeShipments as $ship)
                @php
                    $latestEv = $ship->latestTrackingEvent;
                    $isAlert = $ship->is_delayed || $ship->openExceptions->count() > 0 || $ship->status === 'CUSTOMS_HOLD';
                    $mode = $ship->transport_mode ?? 'air';
                    $modeLabel = $mode === 'land' ? 'Darat' : ($mode === 'sea' ? 'Air / Laut' : 'Udara');
                    $modeIcon = $mode === 'land' ? 'truck' : ($mode === 'sea' ? 'ship' : 'plane');
                @endphp
                <div class="min-w-[260px] sm:min-w-[280px] lg:min-w-0 shrink-0 snap-start p-3.5 rounded-2xl {{ $isAlert ? 'bg-rose-50/90 border-rose-200' : 'bg-emerald-50/70 border-emerald-200/80' }} hover:shadow-md border transition">
                    <div class="flex items-center justify-between gap-2">
                        <button onclick="focusShipmentOnMap('{{ $ship->shipment_number }}')" class="text-sm font-extrabold text-slate-900 hover:text-rose-600 font-mono flex items-center gap-1.5">
                            <span class="w-6 h-6 rounded-lg bg-white border border-rose-200 flex items-center justify-center text-rose-500">
                                <i data-lucide="{{ $modeIcon }}" class="w-3.5 h-3.5"></i>
                            </span>
                            <span>{{ $ship->shipment_number }}</span>
                        </button>
                        <div class="flex items-center gap-1">
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-white/90 text-slate-700 border border-slate-200">{{ $modeLabel }}</span>
                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase {{ $ship->status === 'DELIVERED' ? 'bg-emerald-100 text-emerald-700' : ($isAlert ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ str_replace('_', ' ', $ship->status) }}
                            </span>
                        </div>
                    </div>

                    <p class="text-xs font-bold text-slate-800 mt-1.5 truncate">
                        {{ $ship->items->first()?->specimen_type ?? 'Spesimen Medis' }}
                    </p>

                    <div class="mt-2 flex items-center justify-between text-[11px] text-slate-600">
                        <span class="truncate">{{ $ship->origin?->city }} → {{ $ship->destination?->city }}</span>
                        <span class="font-mono font-extrabold {{ ($latestEv?->recorded_temp_celsius ?? -80) > -65 && $ship->storage_temp === 'DRY_ICE' ? 'text-rose-600' : 'text-emerald-700' }}">
                            {{ $latestEv?->recorded_temp_celsius !== null ? $latestEv->recorded_temp_celsius . '°C' : $ship->storage_temp }}
                        </span>
                    </div>

                    <div class="mt-2.5 pt-2 border-t border-slate-200/70 flex items-center justify-between text-[11px]">
                        <button onclick="focusShipmentOnMap('{{ $ship->shipment_number }}')" class="text-rose-600 hover:text-rose-800 font-bold inline-flex items-center gap-1">
                            <i data-lucide="crosshair" class="w-3 h-3"></i> Lacak di Peta
                        </button>
                        <a href="{{ route('shipments.show', $ship) }}" class="text-slate-600 hover:text-slate-900 font-bold inline-flex items-center gap-1">
                            <span>Detail</span> <i data-lucide="arrow-up-right" class="w-3 h-3"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-sm">Belum ada pengiriman aktif.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 3B. TABEL PENGIRIMAN TERBARU (Recent Shipments Table) -->
    <section class="rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-5 sm:p-6 shadow-xl shadow-rose-100/70">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ Auth::user()->isOperator() ? 'Prioritas Pengiriman Lapangan' : 'Pengiriman Terbaru' }}
                </h2>
                <p class="text-xs text-slate-600">
                    {{ Auth::user()->isCustomer() ? 'Manifes pengiriman terbaru milik instansi Anda' : (Auth::user()->isOperator() ? 'Diurutkan dari kiriman aktif & tertunda yang membutuhkan pantauan' : 'Ikhtisar langsung seluruh pergerakan pengiriman rantai dingin') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                @if(Auth::user()->isAdmin())
                <a href="{{ route('reports.export') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition border border-slate-200">
                    <i data-lucide="download" class="w-3.5 h-3.5"></i>
                    <span>Ekspor CSV</span>
                </a>
                @endif
                <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition border border-rose-200">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto -mx-2 px-2">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead>
                    <tr class="border-b border-rose-100 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="py-2.5 pr-3">No. Pengiriman</th>
                        <th class="py-2.5 px-3">Klien / Instansi</th>
                        <th class="py-2.5 px-3">Carrier</th>
                        <th class="py-2.5 px-3">Moda</th>
                        <th class="py-2.5 px-3">Asal → Tujuan</th>
                        <th class="py-2.5 px-3">ETA</th>
                        <th class="py-2.5 pl-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-50 text-xs">
                    @forelse($recentShipments as $ship)
                        @php
                            $etaDate = $ship->estimated_arrival ?? $ship->expected_arrival;
                            $statusLabel = $ship->is_delayed ? 'DELAYED' : $ship->status;
                            $badgeClass = match($statusLabel) {
                                'DELIVERED' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'DELAYED', 'EXCEPTION' => 'bg-rose-100 text-rose-800 border-rose-200',
                                'CUSTOMS_HOLD' => 'bg-amber-100 text-amber-800 border-amber-200',
                                default => 'bg-sky-100 text-sky-800 border-sky-200',
                            };
                        @endphp
                        <tr class="hover:bg-rose-50/40 transition">
                            <td class="py-3 pr-3 font-mono font-extrabold">
                                <a href="{{ route('shipments.show', $ship) }}" class="text-rose-600 hover:underline">{{ $ship->shipment_number }}</a>
                            </td>
                            <td class="py-3 px-3 font-semibold text-slate-800">{{ $ship->customer?->organization ?? $ship->customer?->name ?? '—' }}</td>
                            <td class="py-3 px-3 text-slate-700">{{ $ship->carrier?->name ?? '—' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-bold text-[10px]">{{ $ship->transport_mode ?? 'AIR' }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-bold text-slate-800">{{ $ship->origin?->city ?? $ship->origin?->facility_name ?? '—' }} &rarr; {{ $ship->destination?->city ?? $ship->destination?->facility_name ?? '—' }}</div>
                                @if($ship->origin?->facility_code || $ship->destination?->facility_code)
                                    <div class="text-[10px] font-mono text-slate-500">{{ $ship->origin?->facility_code }} &rarr; {{ $ship->destination?->facility_code }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-slate-600">{{ $etaDate ? $etaDate->format('d M Y, H:i') : '—' }}</td>
                            <td class="py-3 pl-3 text-right">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $statusLabel) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500">Belum ada data pengiriman terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. KONVERTER VALAS REAL-TIME (IDR <-> MATA UANG NEGARA LAIN) + CUACA HUB -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Real-Time Currency Converter (5 cols) -->
        <div class="lg:col-span-5 rounded-3xl bg-gradient-to-br from-rose-50/95 via-white/95 to-amber-50/95 backdrop-blur-xl border-2 border-white p-6 shadow-xl shadow-rose-100/70 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-rose-400 to-amber-400 flex items-center justify-center text-white shadow-md">
                            <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Konverter Valas Real-Time</h2>
                            <p class="text-xs text-slate-600">Tukar Rupiah (IDR) dengan mata uang global via API</p>
                        </div>
                    </div>
                    <button onclick="refreshLiveRatesNow()" id="btnRefreshFx" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 border border-emerald-200 text-[11px] font-bold text-emerald-800 transition">
                        <i data-lucide="refresh-cw" class="w-3 h-3"></i>
                        <span>Live Sync</span>
                    </button>
                </div>

                <!-- Amount Input + Presets -->
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-rose-600 mb-1">Nominal Uang</label>
                        <input id="fxAmountInput" type="number" min="0" step="any" value="1000000"
                            oninput="calculateCurrencyConversion()"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-rose-200 text-slate-900 font-mono text-base font-extrabold focus:border-rose-400 outline-none shadow-sm">
                        <div class="grid grid-cols-4 gap-1.5 mt-2">
                            <button type="button" onclick="setFxAmount(100000)" class="px-2 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-[11px] font-mono font-bold text-rose-700">100 Rb</button>
                            <button type="button" onclick="setFxAmount(1000000)" class="px-2 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-[11px] font-mono font-bold text-amber-800">1 Jt</button>
                            <button type="button" onclick="setFxAmount(10000000)" class="px-2 py-1.5 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-[11px] font-mono font-bold text-emerald-700">10 Jt</button>
                            <button type="button" onclick="setFxAmount(100)" class="px-2 py-1.5 rounded-lg bg-violet-100 hover:bg-violet-200 text-[11px] font-mono font-bold text-violet-700">100</button>
                        </div>
                    </div>

                    <!-- From / Swap / To (Side-by-side even on HP) -->
                    <div class="grid grid-cols-[1fr_auto_1fr] gap-2 items-end">
                        <div class="min-w-0">
                            <label class="block text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Dari</label>
                            <select id="fxFromSelect" onchange="calculateCurrencyConversion()"
                                class="w-full px-2.5 sm:px-3 py-2.5 rounded-xl bg-white border border-rose-200 text-slate-900 text-xs font-bold focus:border-rose-400 outline-none shadow-sm">
                                @foreach($fxData['items'] ?? [] as $fx)
                                    <option value="{{ $fx['code'] }}" {{ $fx['code'] === 'IDR' ? 'selected' : '' }}>
                                        {{ $fx['code'] }} — {{ $fx['name'] }} ({{ $fx['country'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-center">
                            <button type="button" onclick="swapFxCurrencies()" title="Tukar Mata Uang"
                                class="w-9 h-9 rounded-xl bg-gradient-to-br from-rose-400 to-amber-400 hover:brightness-105 text-white flex items-center justify-center shadow transition">
                                <i data-lucide="repeat" class="w-4 h-4"></i>
                            </button>
                        </div>

                        <div class="min-w-0">
                            <label class="block text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Ke</label>
                            <select id="fxToSelect" onchange="calculateCurrencyConversion()"
                                class="w-full px-2.5 sm:px-3 py-2.5 rounded-xl bg-white border border-rose-200 text-slate-900 text-xs font-bold focus:border-rose-400 outline-none shadow-sm">
                                @foreach($fxData['items'] ?? [] as $fx)
                                    <option value="{{ $fx['code'] }}" {{ $fx['code'] === 'USD' ? 'selected' : '' }}>
                                        {{ $fx['code'] }} — {{ $fx['name'] }} ({{ $fx['country'] }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Result Box -->
            <div class="mt-5 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 space-y-1.5">
                <div class="flex items-center justify-between text-[11px] text-slate-600 font-semibold">
                    <span>Hasil Konversi Real-Time</span>
                    <span id="fxConverterMeta" class="font-mono text-emerald-700 font-bold">
                        {{ ($fxData['source'] ?? '') === 'LIVE_API' ? 'LIVE API' : 'SYNC' }} • {{ $fxData['updated_at'] ?? '--:--' }} WIB
                    </span>
                </div>
                <div class="flex items-baseline justify-between gap-2">
                    <span id="fxResultValue" class="text-2xl font-extrabold text-emerald-700 font-mono">--</span>
                    <span id="fxResultCode" class="text-sm font-extrabold text-slate-800">USD</span>
                </div>
                <p id="fxUnitRateText" class="text-[11px] font-mono text-slate-600">Memuat kurs per unit...</p>
            </div>
        </div>

        <!-- Weather Hubs (7 cols) -->
        <div class="lg:col-span-7 space-y-5">
            <div class="rounded-3xl bg-gradient-to-br from-emerald-50/95 via-white/95 to-violet-50/95 backdrop-blur-xl border-2 border-white p-6 shadow-xl shadow-emerald-100/70">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 border border-amber-200 flex items-center justify-center">
                            <i data-lucide="cloud-sun" class="w-5 h-5 text-amber-500"></i>
                        </div>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">Cuaca Hub Transit Udara Utama</h2>
                            <p class="text-xs text-slate-600">Sinkronisasi real-time Open-Meteo untuk keamanan rute kargo medis</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-[11px] font-mono font-bold text-emerald-700 border border-emerald-200">Open-Meteo Live</span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 sm:gap-3.5">
                    @foreach($weatherHubs as $city => $w)
                    <div class="p-3 sm:p-4 rounded-2xl bg-white/90 hover:bg-white border border-emerald-200/70 flex items-center justify-between gap-2 shadow-sm transition">
                        <div class="min-w-0">
                            <span class="text-[10px] sm:text-xs font-extrabold uppercase tracking-wider text-rose-500 block truncate">{{ $city }} Hub</span>
                            <div class="flex flex-wrap items-baseline gap-1 sm:gap-2 mt-0.5 sm:mt-1">
                                <span class="text-lg sm:text-2xl font-extrabold text-slate-900 font-mono">{{ $w['temperature_celsius'] ?? '--' }}°C</span>
                                <span class="text-[10px] sm:text-xs text-emerald-700 font-bold truncate">{{ $w['condition_label'] ?? 'Stabil' }}</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-500 mt-1 font-mono">
                                Kelembaban {{ $w['humidity_pct'] ?? '--' }}% • Angin {{ $w['wind_speed_kmh'] ?? '--' }} km/j
                            </p>
                        </div>
                        <div class="w-9 h-9 sm:w-11 sm:h-11 shrink-0 rounded-xl sm:rounded-2xl bg-gradient-to-br from-amber-100 to-rose-100 border border-amber-200 flex items-center justify-center">
                            <i data-lucide="{{ $w['icon_name'] ?? 'cloud-sun' }}" class="w-5 h-5 sm:w-6 sm:h-6 text-amber-500"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Medical Cold-Chain Photographic Showcase (3 Sejajar di HP) -->
            <div class="grid grid-cols-3 gap-2 sm:gap-4">
                <div class="relative rounded-2xl overflow-hidden border-2 border-white shadow-lg h-24 sm:h-32 group">
                    <img src="{{ asset('images/cryo-pastel.jpg') }}" alt="Cryogenic LN2" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent p-2 sm:p-3.5 flex flex-col justify-end">
                        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-emerald-200 font-mono">-196°C</span>
                        <p class="text-[10px] sm:text-xs font-extrabold text-white leading-tight">Kriogenik</p>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden border-2 border-white shadow-lg h-24 sm:h-32 group">
                    <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Dry Ice Biopsy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent p-2 sm:p-3.5 flex flex-col justify-end">
                        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-rose-200 font-mono">-80°C</span>
                        <p class="text-[10px] sm:text-xs font-extrabold text-white leading-tight">Dry Ice</p>
                    </div>
                </div>
                <div class="relative rounded-2xl overflow-hidden border-2 border-white shadow-lg h-24 sm:h-32 group">
                    <img src="{{ asset('images/logistics-air-warm.jpg') }}" alt="Air Cargo Warm" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent p-2 sm:p-3.5 flex flex-col justify-end">
                        <span class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-200 font-mono">2–8°C</span>
                        <p class="text-[10px] sm:text-xs font-extrabold text-white leading-tight">Kargo Udara</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CHART SUHU & LOG TELEMETRI TERBARU -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-6 shadow-xl shadow-violet-100/70">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Distribusi Suhu Penyimpanan</h2>
                    <p class="text-xs text-slate-600">Proporsi kelas termal pengiriman aktif</p>
                </div>
                <i data-lucide="thermometer-snowflake" class="w-5 h-5 text-violet-500"></i>
            </div>
            <div class="h-52 flex items-center justify-center">
                <canvas id="tempChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-6 shadow-xl shadow-rose-100/70">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Log Sensor &amp; Telemetri Terbaru</h2>
                    <p class="text-xs text-slate-600">Rekaman suhu dan perpindahan titik kontrol terakhir</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-[11px] font-mono font-bold text-emerald-700 border border-emerald-200">Audit Chain</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-56 overflow-y-auto pr-1">
                @foreach($recentEvents as $ev)
                <div class="p-3 rounded-2xl bg-gradient-to-r from-rose-50/80 to-amber-50/70 border border-rose-100 flex items-center justify-between gap-3 text-xs">
                    <div class="min-w-0">
                        <p class="font-extrabold text-slate-900 truncate">
                            {{ $ev->shipment?->shipment_number }} • {{ str_replace('_', ' ', $ev->event_type) }}
                        </p>
                        <p class="text-[11px] text-slate-600 truncate">{{ $ev->location?->facility_name ?? 'Transit Hub' }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="font-mono font-extrabold text-rose-600">{{ $ev->recorded_temp_celsius !== null ? $ev->recorded_temp_celsius . '°C' : '--' }}</span>
                        <span class="block text-[10px] text-slate-500">{{ $ev->event_time?->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. BERITA GLOBAL MEDIS & INTELIJEN COLD-CHAIN (LIVE RSS + REFRESH) -->
    <section class="rounded-3xl bg-white/85 backdrop-blur-xl border-2 border-white p-6 sm:p-7 shadow-xl shadow-rose-100/70">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-rose-400 to-amber-400 flex items-center justify-center shadow-md">
                    <i data-lucide="newspaper" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Berita Kesehatan Global &amp; Medis Terkini</h2>
                    <p class="text-xs text-slate-600">Feed RSS real-time BBC Health &amp; Berita Medis Indonesia — diperbarui otomatis setiap kali dibuka</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span id="newsSyncBadge" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Live Feed Aktif</span>
                </span>
                <button onclick="refreshLiveNews(true)" id="btnRefreshNews" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-200 border border-emerald-200 text-xs font-bold text-emerald-800 transition">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span>Perbarui Berita</span>
                </button>
            </div>
        </div>

        <div id="globalNewsContainer" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @php
                $featuredNews = $globalNews[0] ?? null;
                $secondaryNews = array_slice($globalNews, 1, 4);
            @endphp

            @if($featuredNews)
            <article class="lg:col-span-6 relative rounded-2xl overflow-hidden border border-rose-200 shadow-lg group min-h-[320px] flex flex-col justify-end">
                <img src="{{ asset($featuredNews['image']) }}" alt="{{ $featuredNews['title'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/45 to-transparent"></div>
                <div class="relative p-6 space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-400 text-white">{{ $featuredNews['category'] }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/20 text-white">{{ $featuredNews['source'] }}</span>
                        <span class="text-[11px] text-amber-200 font-mono">{{ $featuredNews['published_at'] }}</span>
                    </div>
                    <h3 class="text-xl font-extrabold text-white leading-snug">{{ $featuredNews['title'] }}</h3>
                    <p class="text-xs text-slate-100 leading-relaxed">{{ $featuredNews['summary'] }}</p>
                    <div class="pt-1">
                        <a href="{{ $featuredNews['url'] }}" @if($featuredNews['is_live']) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 hover:text-white transition">
                            <span>Baca Laporan Lengkap</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </div>
                </div>
            </article>
            @endif

            <div class="lg:col-span-6 grid grid-cols-2 gap-2.5 sm:gap-4">
                @foreach($secondaryNews as $news)
                <article class="rounded-2xl bg-gradient-to-br from-rose-50/70 to-amber-50/60 hover:from-rose-50 hover:to-amber-50 border border-rose-200/70 overflow-hidden flex flex-col transition group shadow-sm">
                    <div class="relative h-24 sm:h-32 overflow-hidden">
                        <img src="{{ asset($news['image']) }}" alt="{{ $news['title'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-2 left-2">
                            <span class="px-1.5 sm:px-2 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold bg-white/90 text-rose-600 border border-rose-200">
                                {{ $news['category'] }}
                            </span>
                        </div>
                    </div>
                    <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between gap-1.5 sm:gap-2">
                        <div>
                            <div class="flex items-center justify-between text-[9px] sm:text-[10px] text-slate-500 font-mono mb-1 gap-1">
                                <span class="font-bold text-emerald-700 truncate">{{ $news['source'] }}</span>
                                <span class="shrink-0 hidden sm:inline">{{ $news['published_at'] }}</span>
                            </div>
                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 leading-snug line-clamp-2">{{ $news['title'] }}</h4>
                            <p class="hidden sm:line-clamp-2 text-xs text-slate-600 mt-1.5">{{ $news['summary'] }}</p>
                        </div>
                        <a href="{{ $news['url'] }}" @if($news['is_live']) target="_blank" rel="noopener noreferrer" @endif class="inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-rose-600 hover:text-rose-800 mt-1">
                            <span>Buka Berita</span>
                            <i data-lucide="external-link" class="w-3 h-3"></i>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

</div>

@push('scripts')
<script>
    const map = L.map('map', { zoomControl: true }).setView([15, 65], 3);
    const osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    });
    const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: 'Tiles &copy; Esri',
        maxZoom: 18,
    });
    osmLayer.addTo(map);
    L.control.layers({ 'Peta Standar (OSM)': osmLayer, 'Satelit Global': satLayer }).addTo(map);
    L.control.scale({ imperial: false, metric: true }).addTo(map);

    setTimeout(() => map.invalidateSize(), 350);
    window.addEventListener('resize', () => map.invalidateSize());

    const routeLayers = L.layerGroup().addTo(map);
    const liveVehicles = {};
    const shipmentBounds = [];
    let liveSimEnabled = true;

    function statusColor(item) {
        if (item.status === 'DELIVERED') return '#10b981';
        if (item.is_delayed || item.open_exceptions > 0 || item.status === 'CUSTOMS_HOLD') return '#f43f5e';
        return '#f59e0b';
    }

    function modeMeta(mode) {
        if (mode === 'land') {
            return {
                label: 'Darat (Truk Medis)',
                dash: null,
                svg: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 17h4V5H2v12h3"/><path d="M20 17h2v-3.34a4 4 0 0 0-1.17-2.83L19 9h-5v8h1"/><circle cx="7.5" cy="17.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/></svg>'
            };
        }
        if (mode === 'sea') {
            return {
                label: 'Air / Laut (Kapal Reefer)',
                dash: '3, 7',
                svg: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 21c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1 .6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M19.38 20A11.6 11.6 0 0 0 21 14l-9-4-9 4c0 2.9.94 5.34 2.81 7.76"/><path d="M19 13V7a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v6"/><path d="M12 10v4"/><path d="M12 2v3"/></svg>'
            };
        }
        return {
            label: 'Udara (Pesawat Kargo)',
            dash: '7, 6',
            svg: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>'
        };
    }

    function createBeaconIcon(mode, color) {
        const meta = modeMeta(mode);
        return L.divIcon({
            className: 'custom-beacon-marker',
            html: `
                <div style="position:relative;width:36px;height:36px;display:flex;align-items:center;justify-content:center;">
                    <span class="beacon-ring" style="position:absolute;inset:0;border-radius:9999px;background:${color};opacity:0.4;"></span>
                    <span style="position:relative;width:30px;height:30px;border-radius:9999px;background:${color};border:2.5px solid #fff;box-shadow:0 3px 10px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;">
                        ${meta.svg}
                    </span>
                </div>
            `,
            iconSize: [36, 36],
            iconAnchor: [18, 18],
        });
    }

    function buildPopupHtml(item) {
        const tempDisplay = item.recorded_temp !== null ? `${item.recorded_temp}°C` : item.storage_temp;
        const meta = modeMeta(item.transport_mode);
        return `
            <div style="min-width:240px;font-family:'Plus Jakarta Sans',sans-serif;">
                <div style="font-weight:800;font-size:13px;color:#0f172a;margin-bottom:2px;">${item.shipment_number}</div>
                <div style="font-size:11px;color:#e11d48;font-weight:700;margin-bottom:6px;">${meta.label} • ${tempDisplay}</div>
                <div style="font-size:11px;color:#334155;margin-bottom:4px;"><strong>Status:</strong> ${item.status.replace(/_/g, ' ')}</div>
                <div style="font-size:11px;color:#334155;margin-bottom:4px;"><strong>Spesimen:</strong> ${item.specimen}</div>
                <div style="font-size:11px;color:#475569;margin-bottom:4px;"><strong>Rute:</strong> ${item.origin_city} → ${item.destination_city}</div>
                <div style="font-size:11px;color:#64748b;margin-bottom:8px;">${item.location_name} (${item.event_time})</div>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                    <button onclick="zoomToPoint(${item.lat}, ${item.lng}, 15)" style="padding:4px 10px;background:#10b981;color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">Zoom Titik (15x)</button>
                    <a href="${item.detail_url}" style="display:inline-block;padding:4px 10px;background:#f43f5e;color:#fff;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;">Lihat Detail</a>
                </div>
            </div>
        `;
    }

    function zoomToPoint(lat, lng, zoom = 15) {
        map.flyTo([lat, lng], zoom, { duration: 1.0 });
    }

    function handleQuickZoom(val) {
        if (val === 'all') {
            fitAllRoutes();
            return;
        }
        if (val === 'java') {
            map.flyToBounds([[-7.35, 106.45], [-5.95, 113.05]], { padding: [30, 30], duration: 1.0 });
            return;
        }
        const parts = val.split(',').map(Number);
        if (parts.length === 3 && !parts.some(isNaN)) {
            map.flyTo([parts[0], parts[1]], parts[2], { duration: 1.1 });
        }
    }

    async function loadLiveTracking(manual = false) {
        const statusEl = document.getElementById('mapApiStatus');
        const tickerEl = document.getElementById('mapLiveTicker');
        if (manual && statusEl) statusEl.textContent = 'Menyinkronkan API...';

        try {
            const res = await fetch('{{ route("dashboard.tracking.latest") }}', { cache: 'no-store' });
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const data = await res.json();

            routeLayers.clearLayers();
            shipmentBounds.length = 0;

            data.forEach(item => {
                const color = statusColor(item);
                const meta = modeMeta(item.transport_mode);

                if (Array.isArray(item.waypoints) && item.waypoints.length >= 2) {
                    L.polyline(item.waypoints, {
                        color: color,
                        weight: 3.5,
                        opacity: 0.85,
                        dashArray: item.status === 'DELIVERED' ? null : meta.dash,
                    }).addTo(routeLayers);

                    item.waypoints.forEach(pt => shipmentBounds.push(pt));
                } else {
                    shipmentBounds.push([item.lat, item.lng]);
                }

                // Plot detailed clickable facility / hub / port nodes
                if (Array.isArray(item.nodes)) {
                    item.nodes.forEach(node => {
                        const nodeColor = node.role === 'Asal' ? '#f59e0b' : (node.role === 'Tujuan' ? '#10b981' : '#8b5cf6');
                        const pin = L.circleMarker([node.lat, node.lng], {
                            radius: 6,
                            color: '#ffffff',
                            fillColor: nodeColor,
                            fillOpacity: 0.95,
                            weight: 2,
                        }).addTo(routeLayers);

                        pin.bindTooltip(`${node.role}: ${node.city}`, { direction: 'top', offset: [0, -6] });
                        pin.bindPopup(`
                            <div style="min-width:190px;font-family:'Plus Jakarta Sans',sans-serif;">
                                <div style="font-size:10px;font-weight:800;color:${nodeColor};text-transform:uppercase;">Titik ${node.role}</div>
                                <div style="font-size:12px;font-weight:800;color:#0f172a;margin:2px 0;">${node.name}</div>
                                <div style="font-size:11px;color:#475569;margin-bottom:6px;">${node.city} (${node.lat.toFixed(4)}, ${node.lng.toFixed(4)})</div>
                                <button onclick="zoomToPoint(${node.lat}, ${node.lng}, 15)" style="padding:4px 9px;background:#0f172a;color:#fff;border:none;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;">Zoom Titik Lokasi (15x)</button>
                            </div>
                        `);
                    });
                }

                const marker = L.marker([item.lat, item.lng], {
                    icon: createBeaconIcon(item.transport_mode, color)
                }).addTo(routeLayers);

                marker.bindPopup(buildPopupHtml(item));

                liveVehicles[item.shipment_number] = {
                    marker,
                    item,
                    progress: 0.45,
                };
            });

            if (statusEl) {
                const nowTime = new Date().toLocaleTimeString('id-ID', { hour12: false });
                statusEl.textContent = `API Live • ${data.length} Rute (${nowTime})`;
            }
            if (tickerEl && data.length > 0) {
                const first = data[0];
                tickerEl.textContent = `GPS ${first.shipment_number}: ${Number(first.lat).toFixed(4)}, ${Number(first.lng).toFixed(4)} (${first.origin_city}→${first.destination_city})`;
            }

            if (shipmentBounds.length > 0 && !window._mapFittedOnce) {
                map.fitBounds(shipmentBounds, { padding: [35, 35], maxZoom: 6 });
                window._mapFittedOnce = true;
            }
        } catch (err) {
            if (statusEl) statusEl.textContent = 'API Gangguan';
            console.error('Tracking API error:', err);
        }
    }

    setInterval(() => {
        if (!liveSimEnabled) return;
        const keys = Object.keys(liveVehicles);
        keys.forEach((k, i) => {
            const v = liveVehicles[k];
            const pts = v.item.waypoints;
            if (!pts || pts.length < 2 || v.item.status === 'DELIVERED' || v.item.status === 'CUSTOMS_HOLD') return;

            v.progress += 0.015;
            if (v.progress > 1) v.progress = 0.05;

            const segCount = pts.length - 1;
            const scaled = v.progress * segCount;
            const idx = Math.min(Math.floor(scaled), segCount - 1);
            const t = scaled - idx;

            const lat = pts[idx][0] + (pts[idx + 1][0] - pts[idx][0]) * t;
            const lng = pts[idx][1] + (pts[idx + 1][1] - pts[idx][1]) * t;
            v.marker.setLatLng([lat, lng]);

            if (i === 0) {
                const tickerEl = document.getElementById('mapLiveTicker');
                if (tickerEl) {
                    tickerEl.textContent = `GPS ${v.item.shipment_number}: ${lat.toFixed(4)}, ${lng.toFixed(4)} • ${v.item.recorded_temp ?? v.item.storage_temp}°C`;
                }
            }
        });
    }, 1000);

    function toggleLiveSimulation() {
        liveSimEnabled = !liveSimEnabled;
        const label = document.getElementById('liveAnimLabel');
        if (label) label.textContent = liveSimEnabled ? 'Live: ON' : 'Live: PAUSED';
    }

    function focusShipmentOnMap(shipmentNumber) {
        const entry = liveVehicles[shipmentNumber];
        if (!entry) return;
        const pos = entry.marker.getLatLng();
        if (Array.isArray(entry.item.waypoints) && entry.item.waypoints.length >= 2) {
            map.flyToBounds(entry.item.waypoints, { padding: [55, 55], maxZoom: 12, duration: 1.0 });
        } else {
            map.flyTo([pos.lat, pos.lng], 13, { duration: 1.0 });
        }
        setTimeout(() => entry.marker.openPopup(), 500);
    }

    function fitAllRoutes() {
        if (shipmentBounds.length > 0) {
            map.fitBounds(shipmentBounds, { padding: [35, 35], maxZoom: 6 });
        }
    }

    loadLiveTracking();
    setInterval(() => loadLiveTracking(false), 30000);

    // Currency Converter
    let fxRatesMap = @json(collect($fxData['items'] ?? [])->keyBy('code'));

    function setFxAmount(val) {
        const input = document.getElementById('fxAmountInput');
        if (input) {
            input.value = val;
            calculateCurrencyConversion();
        }
    }

    function swapFxCurrencies() {
        const fromSel = document.getElementById('fxFromSelect');
        const toSel = document.getElementById('fxToSelect');
        if (!fromSel || !toSel) return;
        const tmp = fromSel.value;
        fromSel.value = toSel.value;
        toSel.value = tmp;
        calculateCurrencyConversion();
    }

    function calculateCurrencyConversion() {
        const amount = parseFloat(document.getElementById('fxAmountInput')?.value || '0') || 0;
        const fromCode = document.getElementById('fxFromSelect')?.value || 'IDR';
        const toCode = document.getElementById('fxToSelect')?.value || 'USD';

        const fromItem = fxRatesMap[fromCode];
        const toItem = fxRatesMap[toCode];
        if (!fromItem || !toItem) return;

        const fromUsdRate = Number(fromItem.usd_rate);
        const toUsdRate = Number(toItem.usd_rate);
        if (fromUsdRate <= 0 || toUsdRate <= 0) return;

        const converted = (amount / fromUsdRate) * toUsdRate;
        const unitRate = toUsdRate / fromUsdRate;

        const resEl = document.getElementById('fxResultValue');
        const codeEl = document.getElementById('fxResultCode');
        const unitEl = document.getElementById('fxUnitRateText');

        const isIdrOrBig = toCode === 'IDR' || toCode === 'KRW' || toCode === 'JPY';
        const formattedResult = new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: isIdrOrBig ? 0 : 2,
            maximumFractionDigits: isIdrOrBig ? 2 : 4,
        }).format(converted);

        const formattedUnit = new Intl.NumberFormat('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 6,
        }).format(unitRate);

        if (resEl) resEl.textContent = (toCode === 'IDR' ? 'Rp ' : '') + formattedResult;
        if (codeEl) codeEl.textContent = toCode;
        if (unitEl) unitEl.textContent = `1 ${fromCode} = ${formattedUnit} ${toCode} (Kurs Real-Time)`;
    }

    async function refreshLiveRatesNow() {
        const btn = document.getElementById('btnRefreshFx');
        const meta = document.getElementById('fxConverterMeta');
        if (btn) btn.disabled = true;
        if (meta) meta.textContent = 'Menarik API live...';

        try {
            const res = await fetch('{{ url("api/telemetry/live?fresh=1") }}', { cache: 'no-store' });
            if (!res.ok) throw new Error('Telemetry HTTP error');
            const data = await res.json();
            if (data.fx && Array.isArray(data.fx.items)) {
                const updatedMap = {};
                data.fx.items.forEach(item => { updatedMap[item.code] = item; });
                fxRatesMap = updatedMap;
                calculateCurrencyConversion();
                if (meta) meta.textContent = `${data.fx.source === 'LIVE_API' ? 'LIVE API' : 'SYNC'} • ${data.fx.updated_at} WIB`;
            }
        } catch (e) {
            if (meta) meta.textContent = 'Gagal sync (pakai kurs terakhir)';
        } finally {
            if (btn) btn.disabled = false;
        }
    }

    calculateCurrencyConversion();
    setInterval(refreshLiveRatesNow, 30000);

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }

    async function refreshLiveNews(fresh = false) {
        const container = document.getElementById('globalNewsContainer');
        const badge = document.getElementById('newsSyncBadge');
        if (!container) return;
        if (fresh && badge) badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span><span>Memperbarui Feed...</span>';

        try {
            const res = await fetch(`{{ url("api/news/live") }}${fresh ? '?fresh=1' : ''}`, { cache: 'no-store' });
            if (!res.ok) return;
            const data = await res.json();
            if (!Array.isArray(data.items) || data.items.length === 0) return;

            const feat = data.items[0];
            const rest = data.items.slice(1, 5);
            const assetBase = '{{ asset("") }}';

            const featHtml = `
                <article class="lg:col-span-6 relative rounded-2xl overflow-hidden border border-rose-200 shadow-lg group min-h-[320px] flex flex-col justify-end">
                    <img src="${assetBase}${escapeHtml(feat.image)}" alt="${escapeHtml(feat.title)}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/45 to-transparent"></div>
                    <div class="relative p-6 space-y-2.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-400 text-white">${escapeHtml(feat.category)}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/20 text-white">${escapeHtml(feat.source)}</span>
                            <span class="text-[11px] text-amber-200 font-mono">${escapeHtml(feat.published_at)}</span>
                        </div>
                        <h3 class="text-xl font-extrabold text-white leading-snug">${escapeHtml(feat.title)}</h3>
                        <p class="text-xs text-slate-100 leading-relaxed">${escapeHtml(feat.summary)}</p>
                        <div class="pt-1">
                            <a href="${escapeHtml(feat.url)}" ${feat.is_live ? 'target="_blank" rel="noopener noreferrer"' : ''} class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 hover:text-white transition">
                                <span>Baca Laporan Lengkap</span>
                            </a>
                        </div>
                    </div>
                </article>`;

            const cardsHtml = rest.map(n => `
                <article class="rounded-2xl bg-gradient-to-br from-rose-50/70 to-amber-50/60 hover:from-rose-50 hover:to-amber-50 border border-rose-200/70 overflow-hidden flex flex-col transition group shadow-sm">
                    <div class="relative h-32 overflow-hidden">
                        <img src="${assetBase}${escapeHtml(n.image)}" alt="${escapeHtml(n.title)}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-2.5 left-2.5">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/90 text-rose-600 border border-rose-200">${escapeHtml(n.category)}</span>
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                        <div>
                            <div class="flex items-center justify-between text-[10px] text-slate-500 font-mono mb-1">
                                <span class="font-bold text-emerald-700">${escapeHtml(n.source)}</span>
                                <span>${escapeHtml(n.published_at)}</span>
                            </div>
                            <h4 class="text-sm font-extrabold text-slate-900 leading-snug line-clamp-2">${escapeHtml(n.title)}</h4>
                            <p class="text-xs text-slate-600 mt-1.5 line-clamp-2">${escapeHtml(n.summary)}</p>
                        </div>
                        <a href="${escapeHtml(n.url)}" ${n.is_live ? 'target="_blank" rel="noopener noreferrer"' : ''} class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-800 mt-1">
                            <span>Buka Berita</span>
                        </a>
                    </div>
                </article>`).join('');

            container.innerHTML = `${featHtml}<div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">${cardsHtml}</div>`;
            if (badge) badge.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span><span>Live Sync (${escapeHtml(data.updated_at)})</span>`;
        } catch (e) {
            if (badge) badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-rose-500"></span><span>Live Feed Aktif</span>';
        }
    }

    const statusBarEl = document.getElementById('statusBarChart');
    if (statusBarEl) {
        new Chart(statusBarEl.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Dalam Perjalanan', 'Terkirim', 'Tertunda', 'Pengecualian'],
                datasets: [{
                    label: 'Jumlah Kiriman',
                    data: [
                        {{ $inTransitCount }},
                        {{ $deliveredCount }},
                        {{ $delayedCount }},
                        {{ $openExceptionsCount }}
                    ],
                    backgroundColor: ['#38bdf8', '#34d399', '#fb923c', '#f43f5e'],
                    borderRadius: 10,
                    borderSkipped: false,
                    barPercentage: 0.62,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#64748b', font: { size: 11, weight: '600' } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { color: '#334155', font: { size: 11, weight: '700' } },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    @if(!Auth::user()->isCustomer())
    const carrierDelayEl = document.getElementById('carrierDelayChart');
    if (carrierDelayEl) {
        const carrierLabels = @json($carrierDelayStats->pluck('name')->values());
        const carrierRates = @json($carrierDelayStats->pluck('delay_rate')->map(fn($r) => max((float) $r, 0.1))->values());
        new Chart(carrierDelayEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: carrierLabels,
                datasets: [{
                    data: carrierRates,
                    backgroundColor: ['#fb7185', '#fbbf24', '#38bdf8', '#a78bfa', '#34d399'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
    @endif

    const tempChartEl = document.getElementById('tempChart');
    if (tempChartEl) {
        new Chart(tempChartEl.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Cryo LN2 (-196°C)', 'Dry Ice (-80°C)', 'Chilled (2–8°C)'],
                datasets: [{
                    data: [
                        {{ $tempBreakdown['CRYO_LN2'] ?? 0 }},
                        {{ $tempBreakdown['DRY_ICE'] ?? 0 }},
                        {{ $tempBreakdown['CHILLED'] ?? 0 }}
                    ],
                    backgroundColor: ['#fb7185', '#a78bfa', '#34d399'],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#334155',
                            padding: 14,
                            font: { size: 12, weight: '700' }
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
@endsection
