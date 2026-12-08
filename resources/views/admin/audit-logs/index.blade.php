@extends('layouts.app', ['title' => 'Audit Log Sistem'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-rose-200/70">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                Audit Log Sistem &amp; Kepatuhan GxP
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Rekam jejak aktivitas pengguna (aktor, aksi, waktu, entitas target, dan perubahan data) secara kronologis.
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-extrabold">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
            <span>Admin Only • Audit Trail</span>
        </span>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white/90 p-4 rounded-2xl border border-rose-200/70 shadow-sm">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Cari Aktor / Entitas</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama user atau aksi..." class="w-full text-xs font-semibold rounded-xl border border-rose-200 px-3.5 py-2.5">
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Aksi</label>
                <select name="action" class="w-full text-xs font-semibold rounded-xl border border-rose-200 px-3 py-2.5">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Entitas Target</label>
                <select name="entity_type" class="w-full text-xs font-semibold rounded-xl border border-rose-200 px-3 py-2.5">
                    <option value="">Semua Entitas</option>
                    @foreach($entityTypes as $et)
                        <option value="{{ $et }}" {{ request('entity_type') === $et ? 'selected' : '' }}>{{ $et }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Filter</button>
                <a href="{{ route('admin.audit-logs.index') }}" class="py-2.5 px-3.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tabel Audit Log -->
    <div class="bg-white rounded-2xl border border-rose-200/70 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-gradient-to-r from-rose-50 to-amber-50 text-[11px] uppercase tracking-wider text-slate-600 font-bold border-b border-rose-100">
                    <tr>
                        <th class="px-5 py-3.5">Waktu (WIB)</th>
                        <th class="px-5 py-3.5">Aktor</th>
                        <th class="px-5 py-3.5">Aksi</th>
                        <th class="px-5 py-3.5">Entitas Target</th>
                        <th class="px-5 py-3.5">Ringkasan Perubahan</th>
                        <th class="px-5 py-3.5 text-right">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100/70">
                    @forelse($logs as $log)
                    <tr class="hover:bg-rose-50/30 transition">
                        <td class="px-5 py-3.5 font-mono text-slate-600 whitespace-nowrap">
                            {{ $log->created_at?->format('d M Y, H:i:s') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-extrabold text-slate-900">{{ $log->user?->name ?? 'Sistem' }}</div>
                            @if($log->user)
                                <span class="text-[10px] font-bold text-slate-500">{{ $log->user->role }} • {{ $log->user->email }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-lg bg-violet-100 text-violet-800 font-mono font-bold text-[10px]">{{ $log->action }}</span>
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-800">
                            {{ $log->entity_type }} #{{ $log->entity_id }}
                        </td>
                        <td class="px-5 py-3.5 max-w-xs">
                            @if($log->new_payload)
                                <span class="text-[11px] font-mono text-slate-600 break-words">{{ \Illuminate\Support\Str::limit(json_encode($log->new_payload), 90) }}</span>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right font-mono text-slate-500">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-400">Belum ada catatan audit log yang cocok.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-5 py-4 border-t border-rose-100">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection
