@extends('layouts.app', ['title' => 'Registrasi Akun'])

@section('content')
<div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10 overflow-hidden">
    <img src="{{ asset('images/login-bg-aesthetic.svg') }}" alt="Background Estetik Medis" class="fixed inset-0 w-full h-full object-cover">

    <div class="relative z-10 w-full max-w-5xl rounded-[32px] overflow-hidden bg-white/85 backdrop-blur-2xl border-2 border-white shadow-2xl shadow-rose-200/60 grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Visual Panel -->
        <div class="lg:col-span-5 relative p-8 flex flex-col justify-between min-h-[260px] overflow-hidden bg-gradient-to-br from-emerald-50/95 via-rose-50/85 to-amber-50/90 border-b lg:border-b-0 lg:border-r border-rose-100">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-100 border border-emerald-200 text-emerald-700 text-xs font-extrabold uppercase">
                    <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                    <span>Registrasi Personel</span>
                </span>
                <h1 class="mt-4 text-2xl font-extrabold text-slate-900">Gabung ke Jaringan BioTrace</h1>
                <p class="mt-2 text-xs text-slate-600 leading-relaxed">
                    Daftarkan akun rumah sakit, laboratorium klinis, atau staf operator logistik untuk memantau pengiriman rantai dingin.
                </p>
            </div>

            <div class="mt-6 rounded-2xl overflow-hidden border-2 border-white shadow-md h-36 hidden lg:block">
                <img src="{{ asset('images/hero-medical-soft.jpg') }}" alt="Pemeriksaan Spesimen Klinis" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Right Registration Form -->
        <div class="lg:col-span-7 p-7 sm:p-9 bg-white/90">
            <h2 class="text-xl font-extrabold text-slate-900 mb-5">Buat Akun Baru</h2>

            @if($errors->any())
            <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Dr. Budi Santoso"
                            class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:border-rose-400 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Surel</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@rumahsakit.id"
                            class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:border-rose-400 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Instansi / Rumah Sakit</label>
                        <input type="text" name="organization" value="{{ old('organization') }}" required placeholder="RSCM / Biolab"
                            class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:border-rose-400 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Peran Akun</label>
                        <select name="role" class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 text-sm focus:border-rose-400 outline-none">
                            <option value="CUSTOMER" {{ old('role') == 'CUSTOMER' ? 'selected' : '' }}>Customer (RS / Lab)</option>
                            <option value="OPERATOR" {{ old('role') == 'OPERATOR' ? 'selected' : '' }}>Operator (Staf Logistik)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kata Sandi</label>
                        <input type="password" name="password" required placeholder="Min. 8 karakter"
                            class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:border-rose-400 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Konfirmasi Sandi</label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi sandi"
                            class="w-full px-3.5 py-2.5 bg-rose-50/40 border border-rose-200 rounded-xl text-slate-900 placeholder-slate-400 text-sm focus:border-rose-400 outline-none">
                    </div>
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 text-white font-extrabold rounded-2xl shadow-lg shadow-rose-300/50 hover:brightness-105 transition text-sm">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Daftar &amp; Masuk</span>
                </button>
            </form>

            <p class="text-center text-slate-600 text-xs mt-5">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-rose-600 font-bold hover:text-rose-800 underline underline-offset-2">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
