@extends('layouts.app', ['title' => 'Pengguna & Peran'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-rose-200/70">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                Manajemen Pengguna &amp; Peran
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Kelola akun Administrator, Operator Logistik, dan Klien Instansi Medis beserta hak aksesnya.
            </p>
        </div>
        <button onclick="document.getElementById('modal-user').classList.remove('hidden')" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 shadow-md shadow-rose-200 transition">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pengguna Baru</span>
        </button>
    </div>

    <!-- Ringkasan Peran -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl p-4 bg-rose-50/90 border border-rose-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-rose-600">Administrator</p>
                <p class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ $roleCounts['ADMIN'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                <i data-lucide="shield-check" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="rounded-2xl p-4 bg-amber-50/90 border border-amber-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-amber-700">Operator Logistik</p>
                <p class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ $roleCounts['OPERATOR'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i data-lucide="truck" class="w-5 h-5"></i>
            </div>
        </div>
        <div class="rounded-2xl p-4 bg-emerald-50/90 border border-emerald-200 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700">Klien / Rumah Sakit</p>
                <p class="text-2xl font-extrabold font-mono text-slate-900 mt-1">{{ $roleCounts['CUSTOMER'] }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                <i data-lucide="hospital" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="bg-white/90 p-4 rounded-2xl border border-rose-200/70 shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Cari Nama / Email / Instansi</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna..." class="w-full text-xs font-semibold rounded-xl border border-rose-200 px-3.5 py-2.5">
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Peran</label>
                <select name="role" class="text-xs font-semibold rounded-xl border border-rose-200 px-3 py-2.5">
                    <option value="">Semua Peran</option>
                    <option value="ADMIN" {{ request('role') === 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                    <option value="OPERATOR" {{ request('role') === 'OPERATOR' ? 'selected' : '' }}>OPERATOR</option>
                    <option value="CUSTOMER" {{ request('role') === 'CUSTOMER' ? 'selected' : '' }}>CUSTOMER</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition">Reset</a>
        </form>
    </div>

    <!-- Tabel Pengguna -->
    <div class="bg-white rounded-2xl border border-rose-200/70 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-gradient-to-r from-rose-50 to-amber-50 text-[11px] uppercase tracking-wider text-slate-600 font-bold border-b border-rose-100">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Organisasi / Instansi</th>
                        <th class="px-5 py-3.5">Peran Saat Ini</th>
                        <th class="px-5 py-3.5">Total Kiriman</th>
                        <th class="px-5 py-3.5 text-right">Ubah Peran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rose-100/70">
                    @foreach($users as $u)
                    <tr class="hover:bg-rose-50/30 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-extrabold text-slate-900">{{ $u->name }}</div>
                            <div class="text-[11px] text-slate-500 font-mono">{{ $u->email }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $u->organization ?? '—' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border {{ $u->role === 'ADMIN' ? 'bg-rose-100 text-rose-800 border-rose-200' : ($u->role === 'OPERATOR' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-emerald-100 text-emerald-800 border-emerald-200') }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 font-mono font-bold text-slate-900">{{ $u->shipments_count }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.users.role', $u) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="text-xs font-bold rounded-xl border border-slate-300 px-2.5 py-1.5 bg-white">
                                    <option value="ADMIN" {{ $u->role === 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                                    <option value="OPERATOR" {{ $u->role === 'OPERATOR' ? 'selected' : '' }}>OPERATOR</option>
                                    <option value="CUSTOMER" {{ $u->role === 'CUSTOMER' ? 'selected' : '' }}>CUSTOMER</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-5 py-4 border-t border-rose-100">{{ $users->links() }}</div>
        @endif
    </div>
</div>

<!-- Modal Tambah Pengguna -->
<div id="modal-user" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-rose-100">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-base font-extrabold text-slate-900">Tambah Pengguna Baru</h3>
            <button onclick="document.getElementById('modal-user').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 font-bold">&times;</button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full text-sm rounded-xl border border-slate-300 p-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email</label>
                <input type="email" name="email" required class="w-full text-sm rounded-xl border border-slate-300 p-2.5">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Organisasi / Rumah Sakit</label>
                <input type="text" name="organization" required class="w-full text-sm rounded-xl border border-slate-300 p-2.5">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Peran</label>
                    <select name="role" required class="w-full text-sm rounded-xl border border-slate-300 p-2.5 font-bold">
                        <option value="OPERATOR">OPERATOR</option>
                        <option value="CUSTOMER">CUSTOMER</option>
                        <option value="ADMIN">ADMIN</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Telepon</label>
                    <input type="text" name="phone" class="w-full text-sm rounded-xl border border-slate-300 p-2.5">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Kata Sandi Awal</label>
                <input type="password" name="password" required minlength="8" class="w-full text-sm rounded-xl border border-slate-300 p-2.5">
            </div>
            <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-sm font-bold shadow">Simpan Pengguna</button>
        </form>
    </div>
</div>
@endsection
