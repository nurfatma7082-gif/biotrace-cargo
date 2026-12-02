@extends('layouts.app', ['title' => 'Laporan Manajemen'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-rose-200/70">
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-extrabold uppercase tracking-wider mb-2">
                <i data-lucide="file-bar-chart-2" class="w-3.5 h-3.5"></i>
                <span>Ringkasan Eksekutif &amp; Kepatuhan SLA</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Laporan Manajemen Cold-Chain
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Evaluasi ketepatan waktu pengiriman, kepatuhan suhu spesimen, performa carrier, serta rekap insiden operasional.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 print:hidden">
            <a href="{{ route('reports.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-emerald-800 bg-emerald-100 hover:bg-emerald-200 border border-emerald-200 transition">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Unduh CSV (Excel)</span>
            </a>
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-md shadow-rose-200 transition">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 p-4 rounded-2xl bg-rose-50/70 border border-rose-200/70 print:hidden">
        <div>
            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Moda Transportasi</label>
            <select name="transport_mode" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2">
                <option value="">Semua Moda</option>
                <option value="air" {{ request('transport_mode') === 'air' ? 'selected' : '' }}>Udara (Pesawat)</option>
                <option value="land" {{ request('transport_mode') === 'land' ? 'selected' : '' }}>Darat (Truk Medis)</option>
                <option value="sea" {{ request('transport_mode') === 'sea' ? 'selected' : '' }}>Air / Laut (Kapal)</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Kelas Suhu</label>
            <select name="storage_temp" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2">
                <option value="">Semua Suhu</option>
                <option value="CRYO_LN2" {{ request('storage_temp') === 'CRYO_LN2' ? 'selected' : '' }}>Cryo LN2 (-196°C)</option>
                <option value="DRY_ICE" {{ request('storage_temp') === 'DRY_ICE' ? 'selected' : '' }}>Dry Ice (-80°C)</option>
                <option value="CHILLED" {{ request('storage_temp') === 'CHILLED' ? 'selected' : '' }}>Chilled (2–8°C)</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Status</label>
            <select name="status" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2">
                <option value="">Semua Status</option>
                @foreach(['REGISTERED','CRYOPACKED','PICKED_UP','IN_TRANSIT','CUSTOMS_HOLD','OUT_FOR_DELIVERY','DELIVERED','CANCELLED'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ str_replace('_', ' ', $st) }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2">
        </div>

        <div>
            <label class="block text-[11px] font-extrabold uppercase text-slate-600 mb-1">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2">
        </div>

        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Terapkan</button>
            <a href="{{ route('reports.index') }}" class="py-2 px-3 rounded-xl bg-white border border-rose-200 text-slate-700 text-xs font-bold hover:bg-rose-50 transition">Reset</a>
        </div>
    </form>

    <!-- 4 Executive KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-gradient-to-br from-rose-400 to-pink-500 text-white shadow-md">
            <p class="text-[11px] font-bold uppercase tracking-wider text-rose-50">Total Pengiriman</p>
            <p class="text-3xl font-extrabold font-mono mt-1">{{ $totalShipments }}</p>
            <p class="text-xs text-rose-50/90 mt-1">{{ $deliveredCount }} selesai • {{ $activeCount }} aktif</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white shadow-md">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-50">SLA Ketepatan Waktu</p>
            <p class="text-3xl font-extrabold font-mono mt-1">{{ $slaOnTimePct }}%</p>
            <p class="text-xs text-emerald-50/90 mt-1">{{ $delayedCount }} pengiriman terlambat</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-400 text-white shadow-md">
            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-50">Kepatuhan Suhu</p>
            <p class="text-3xl font-extrabold font-mono mt-1">{{ $coldChainCompliancePct }}%</p>
            <p class="text-xs text-amber-50/95 mt-1">Stabilitas termal spesimen</p>
        </div>

        <div class="p-5 rounded-2xl bg-gradient-to-br from-violet-400 to-purple-500 text-white shadow-md">
            <p class="text-[11px] font-bold uppercase tracking-wider text-violet-50">Pengecualian &amp; Insiden</p>
            <p class="text-3xl font-extrabold font-mono mt-1">{{ $exceptions->count() }}</p>
            <p class="text-xs text-violet-50/90 mt-1">{{ $openExceptionsCount }} terbuka • {{ $resolvedExceptionsCount }} selesai</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 p-6 rounded-2xl bg-rose-50/50 border border-rose-200/70">
            <h2 class="text-sm font-extrabold text-slate-900 mb-3">Distribusi Moda Transportasi</h2>
            <div class="h-56">
                <canvas id="reportModeChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-6 p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/70">
            <h2 class="text-sm font-extrabold text-slate-900 mb-3">Kinerja SLA Carrier Medis</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="text-[11px] uppercase text-slate-500 border-b border-emerald-200">
                        <tr>
                            <th class="py-2 pr-3">Carrier</th>
                            <th class="py-2 px-3">Total</th>
                            <th class="py-2 px-3">Terlambat</th>
                            <th class="py-2 pl-3 text-right">SLA On-Time</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-100">
                        @foreach($carrierStats as $cs)
                        <tr>
                            <td class="py-3 pr-3 font-bold text-slate-900">
                                {{ $cs['name'] }} <span class="font-mono text-slate-500">({{ $cs['code'] }})</span>
                            </td>
                            <td class="py-3 px-3 font-mono font-bold">{{ $cs['total'] }}</td>
                            <td class="py-3 px-3 font-mono {{ $cs['delayed'] > 0 ? 'text-rose-600 font-bold' : 'text-slate-600' }}">{{ $cs['delayed'] }}</td>
                            <td class="py-3 pl-3 text-right">
                                <span class="px-2 py-0.5 rounded-lg font-mono font-bold {{ $cs['on_time_pct'] >= 80 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $cs['on_time_pct'] }}%
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Detail Table -->
    <div class="rounded-2xl border border-rose-200/70 overflow-hidden bg-white">
        <div class="px-5 py-3.5 bg-gradient-to-r from-rose-50 to-amber-50 border-b border-rose-100 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-slate-900">Rekapitulasi Pengiriman Spesimen</h2>
            <span class="text-xs font-mono font-bold text-rose-600">{{ $totalShipments }} Baris</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-[11px] uppercase text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">No. Pengiriman</th>
                        <th class="px-4 py-3">Spesimen</th>
                        <th class="px-4 py-3">Moda</th>
                        <th class="px-4 py-3">Rute</th>
                        <th class="px-4 py-3">Suhu Terakhir</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">ETA / Keterlambatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $s)
                    @php
                        $m = $s->transport_mode ?? 'air';
                        $mText = $m === 'land' ? 'Darat' : ($m === 'sea' ? 'Air / Laut' : 'Udara');
                    @endphp
                    <tr class="hover:bg-rose-50/40">
                        <td class="px-4 py-3 font-mono font-bold text-rose-600">
                            <a href="{{ route('shipments.show', $s) }}" class="hover:underline">{{ $s->shipment_number }}</a>
                        </td>
                        <td class="px-4 py-3 font-semibold text-slate-800">{{ $s->items->first()?->specimen_type ?? '-' }}</td>
                        <td class="px-4 py-3 font-bold text-slate-700">{{ $mText }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $s->origin?->city }} → {{ $s->destination?->city }}</td>
                        <td class="px-4 py-3 font-mono font-bold text-emerald-700">
                            {{ $s->latestTrackingEvent?->recorded_temp_celsius !== null ? $s->latestTrackingEvent->recorded_temp_celsius . '°C' : $s->storage_temp }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s->status === 'DELIVERED' ? 'bg-emerald-100 text-emerald-700' : ($s->is_delayed ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ str_replace('_', ' ', $s->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-mono">
                            {{ $s->estimated_arrival?->format('d M Y H:i') }}
                            @if($s->is_delayed)
                                <span class="block text-rose-600 font-bold">+{{ $s->delay_hours }}j ({{ $s->delay_severity }})</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada data pengiriman sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Audit Trail -->
    <div class="rounded-2xl border border-violet-200/70 bg-violet-50/40 p-5">
        <h2 class="text-sm font-extrabold text-slate-900 mb-3">Log Audit Sistem Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 text-xs">
            @foreach($auditLogs as $log)
            <div class="p-3 rounded-xl bg-white border border-violet-100 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <span class="font-mono font-bold text-violet-700">{{ $log->action }}</span>
                    <span class="block text-[11px] text-slate-500 truncate">{{ $log->user?->name ?? 'System' }} • {{ class_basename($log->entity_type) }} #{{ $log->entity_id }}</span>
                </div>
                <span class="text-[10px] font-mono text-slate-400 shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>

</div>

@push('scripts')
<script>
    const modeCtx = document.getElementById('reportModeChart')?.getContext('2d');
    if (modeCtx) {
        new Chart(modeCtx, {
            type: 'bar',
            data: {
                labels: ['Udara (Pesawat)', 'Darat (Truk Medis)', 'Air / Laut (Kapal)'],
                datasets: [{
                    label: 'Jumlah Pengiriman',
                    data: [{{ $modeBreakdown['air'] ?? 0 }}, {{ $modeBreakdown['land'] ?? 0 }}, {{ $modeBreakdown['sea'] ?? 0 }}],
                    backgroundColor: ['#f59e0b', '#10b981', '#8b5cf6'],
                    borderRadius: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
            }
        });
    }
</script>
@endpush
@endsection
