@extends('layouts.app', ['title' => 'Pengiriman Spesimen'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-rose-200/70">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                Manifes Pengiriman Spesimen Klinis
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Pantau, saring, dan periksa pengiriman spesimen medis berdasarkan jalur darat, udara, maupun air/laut.
            </p>
        </div>
        @if(!Auth::user()->isCustomer())
        <div class="flex items-center gap-2.5">
            @if(Auth::user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                <i data-lucide="file-bar-chart-2" class="w-4 h-4 text-rose-500"></i>
                <span>Laporan Manajemen</span>
            </a>
            @endif
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-md shadow-rose-200 transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Registrasi Pengiriman Baru</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-rose-50/70 p-4 rounded-2xl border border-rose-200/70">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Cari Nomor / Spesimen</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: BIO-2026 atau Stem Cells..."
                    class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3.5 py-2.5 focus:border-rose-400 outline-none">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Moda Transportasi</label>
                <select name="transport_mode" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2.5">
                    <option value="">Semua Moda</option>
                    <option value="air" {{ request('transport_mode') === 'air' ? 'selected' : '' }}>Udara (Pesawat)</option>
                    <option value="land" {{ request('transport_mode') === 'land' ? 'selected' : '' }}>Darat (Truk Medis)</option>
                    <option value="sea" {{ request('transport_mode') === 'sea' ? 'selected' : '' }}>Air / Laut (Kapal)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Status Transit</label>
                <select name="status" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2.5">
                    <option value="">Semua Status</option>
                    @foreach(['REGISTERED', 'CRYOPACKED', 'PICKED_UP', 'IN_TRANSIT', 'CUSTOMS_HOLD', 'OUT_FOR_DELIVERY', 'DELIVERED', 'CANCELLED'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ str_replace('_', ' ', $st) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Kelas Suhu</label>
                <select name="storage_temp" class="w-full text-xs font-semibold rounded-xl border border-rose-200 bg-white px-3 py-2.5">
                    <option value="">Semua Suhu</option>
                    <option value="CRYO_LN2" {{ request('storage_temp') === 'CRYO_LN2' ? 'selected' : '' }}>Cryo LN2 (-196°C)</option>
                    <option value="DRY_ICE" {{ request('storage_temp') === 'DRY_ICE' ? 'selected' : '' }}>Dry Ice (-80°C)</option>
                    <option value="CHILLED" {{ request('storage_temp') === 'CHILLED' ? 'selected' : '' }}>Chilled (2–8°C)</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2.5 px-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Filter
                </button>
                <a href="{{ route('shipments.index') }}" class="py-2.5 px-3 rounded-xl bg-white border border-rose-200 hover:bg-rose-50 text-slate-700 text-xs font-bold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl border border-rose-200/70 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-gradient-to-r from-rose-50 to-amber-50 text-[11px] uppercase tracking-wider text-slate-600 font-bold border-b border-rose-100">
                    <tr>
                        <th class="px-5 py-3.5">No. Pengiriman</th>
                        <th class="px-5 py-3.5">Moda</th>
                        <th class="px-5 py-3.5">Asal &rarr; Tujuan</th>
                        <th class="px-5 py-3.5">Kelas Suhu</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">ETA &amp; Keterlambatan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100/70">
                    @forelse($shipments as $shipment)
                    @php
                        $mode = $shipment->transport_mode ?? 'air';
                        $modeLabel = $mode === 'land' ? 'Darat' : ($mode === 'sea' ? 'Air / Laut' : 'Udara');
                        $modeIcon = $mode === 'land' ? 'truck' : ($mode === 'sea' ? 'ship' : 'plane');
                        $modeBadge = $mode === 'land' ? 'bg-emerald-100 text-emerald-700' : ($mode === 'sea' ? 'bg-violet-100 text-violet-700' : 'bg-amber-100 text-amber-800');
                    @endphp
                    <tr class="hover:bg-rose-50/40 transition">
                        <td class="px-5 py-4 font-mono font-bold text-slate-900">
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('shipments.show', $shipment) }}" class="text-rose-600 hover:underline">
                                    {{ $shipment->shipment_number }}
                                </a>
                                @if($shipment->openExceptions->count() > 0)
                                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-500" title="Ada Pengecualian Terbuka"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold {{ $modeBadge }}">
                                <i data-lucide="{{ $modeIcon }}" class="w-3.5 h-3.5"></i>
                                <span>{{ $modeLabel }}</span>
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-slate-900">{{ $shipment->origin->city }} &rarr; {{ $shipment->destination->city }}</div>
                            <div class="text-xs text-slate-500">{{ $shipment->carrier->name ?? 'BioCarrier' }}</div>
                        </td>
                        <td class="px-5 py-4">
                            @if($shipment->storage_temp === 'CRYO_LN2')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-rose-100 text-rose-700">
                                    <i data-lucide="snowflake" class="w-3.5 h-3.5"></i> CRYO (-196°C)
                                </span>
                            @elseif($shipment->storage_temp === 'DRY_ICE')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-violet-100 text-violet-700">
                                    <i data-lucide="thermometer-snowflake" class="w-3.5 h-3.5"></i> DRY ICE (-80°C)
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-700">
                                    <i data-lucide="thermometer" class="w-3.5 h-3.5"></i> CHILLED (2–8°C)
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold
                                {{ $shipment->status === 'DELIVERED' ? 'bg-emerald-100 text-emerald-800' : ($shipment->status === 'CUSTOMS_HOLD' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ str_replace('_', ' ', $shipment->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="text-xs font-semibold text-slate-800 font-mono">
                                {{ $shipment->estimated_arrival->format('d M Y, H:i') }}
                            </div>
                            @if($shipment->is_delayed)
                                <div class="text-xs font-bold text-rose-600 mt-0.5">
                                    Terlambat +{{ $shipment->delay_hours }}j ({{ $shipment->delay_severity }})
                                </div>
                            @else
                                <div class="text-[11px] text-emerald-600 font-bold mt-0.5">Tepat Jadwal</div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('shipments.show', $shipment) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200 transition">
                                <span>Detail</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-sm">
                            Tidak ada pengiriman yang cocok dengan filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shipments->hasPages())
        <div class="px-6 py-4 border-t border-rose-100">
            {{ $shipments->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
