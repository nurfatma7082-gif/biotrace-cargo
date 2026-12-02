@extends('layouts.app', ['title' => 'Registrasi Pengiriman'])

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

    <div class="pb-5 border-b border-rose-200/70">
        <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-800">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Daftar Pengiriman</span>
        </a>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-2">
            Registrasi Manifes Spesimen Medis Baru
        </h1>
        <p class="text-sm text-slate-600 mt-1">
            Tentukan jalur asal/tujuan, moda transportasi (Darat, Udara, atau Air/Laut), serta batas suhu penyimpanan.
        </p>
    </div>

    <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Bagian 1: Rute & Moda Transportasi -->
        <div class="bg-rose-50/60 p-6 rounded-2xl border border-rose-200/70 space-y-5">
            <h2 class="text-base font-extrabold text-slate-900 border-b border-rose-200/60 pb-3">
                1. Koridor Transit, Moda Transportasi &amp; Carrier
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Fasilitas Asal</label>
                    <select name="origin_id" required class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                        <option value="">Pilih Fasilitas Asal...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->facility_name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Lab / Rumah Sakit Tujuan</label>
                    <select name="destination_id" required class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                        <option value="">Pilih Fasilitas Tujuan...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->facility_name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Moda Transportasi</label>
                    <select name="transport_mode" required class="w-full text-sm font-bold rounded-xl border border-rose-200 bg-white p-2.5">
                        <option value="air" {{ old('transport_mode') === 'air' ? 'selected' : '' }}>Udara (Pesawat Kargo)</option>
                        <option value="land" {{ old('transport_mode') === 'land' ? 'selected' : '' }}>Darat (Truk / Ambulans Termal)</option>
                        <option value="sea" {{ old('transport_mode') === 'sea' ? 'selected' : '' }}>Air / Laut (Kapal Reefer)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Carrier Medis Khusus</label>
                    <select name="carrier_id" required class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                        <option value="">Pilih Carrier...</option>
                        @foreach($carriers as $car)
                            <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                                {{ $car->name }} ({{ $car->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Berat Total (kg)</label>
                    <input type="number" step="0.1" name="total_weight_kg" required value="{{ old('total_weight_kg', 12.0) }}" class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Estimasi Berangkat</label>
                    <input type="datetime-local" name="expected_departure" required value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}" class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Estimasi Tiba (Batas SLA)</label>
                    <input type="datetime-local" name="expected_arrival" required value="{{ old('expected_arrival', now()->addHours(24)->format('Y-m-d\TH:i')) }}" class="w-full text-sm rounded-xl border border-rose-200 bg-white p-2.5">
                </div>
            </div>
        </div>

        <!-- Bagian 2: Spesifikasi Spesimen -->
        <div class="bg-emerald-50/50 p-6 rounded-2xl border border-emerald-200/70 space-y-5">
            <h2 class="text-base font-extrabold text-slate-900 border-b border-emerald-200/60 pb-3">
                2. Spesifikasi Spesimen Biologis &amp; Pengamanan Termal
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jenis / Klasifikasi Spesimen</label>
                    <input type="text" name="specimen_type" required placeholder="Contoh: Sel Punca Hematopoietik (HSC) atau Biopsi RNA" value="{{ old('specimen_type') }}" class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">ID Tabung / Batch</label>
                    <input type="text" name="specimen_identifier" placeholder="Contoh: VIAL-994" value="{{ old('specimen_identifier') }}" class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5 font-mono">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kelas Suhu Penyimpanan</label>
                    <select name="storage_temp" required class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5">
                        <option value="CRYO_LN2" {{ old('storage_temp') === 'CRYO_LN2' ? 'selected' : '' }}>Cryo LN2 (-196°C s/d -150°C)</option>
                        <option value="DRY_ICE" {{ old('storage_temp', 'DRY_ICE') === 'DRY_ICE' ? 'selected' : '' }}>Dry Ice (-80°C s/d -20°C)</option>
                        <option value="CHILLED" {{ old('storage_temp') === 'CHILLED' ? 'selected' : '' }}>Chilled (2°C s/d 8°C)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jumlah Vial</label>
                    <input type="number" name="quantity_vials" required min="1" value="{{ old('quantity_vials', 4) }}" class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Level Biohazard</label>
                    <select name="biohazard_level" required class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5 font-mono">
                        <option value="BSL_1">BSL-1 (Risiko Minimal)</option>
                        <option value="BSL_2" selected>BSL-2 (Klinis Standar)</option>
                        <option value="BSL_3">BSL-3 (Kontainmen Ketat)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Target Suhu Terjaga (°C)</label>
                <input type="number" step="0.1" name="required_temp_celsius" required value="{{ old('required_temp_celsius', -80.0) }}" class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5 font-mono">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Protokol Penanganan &amp; Darurat</label>
                <textarea name="storage_instructions" rows="3" placeholder="Contoh: Jaga posisi tegak. Jika tertunda >12 jam, isi ulang 5 kg dry ice di hub transit." class="w-full text-sm rounded-xl border border-emerald-200 bg-white p-2.5">{{ old('storage_instructions') }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl border border-rose-200 bg-white text-slate-700 text-sm font-bold hover:bg-rose-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-rose-500 via-pink-500 to-amber-400 hover:brightness-105 text-white text-sm font-extrabold shadow-md shadow-rose-200 transition">
                Simpan &amp; Mulai Pelacakan
            </button>
        </div>
    </form>

</div>
@endsection
