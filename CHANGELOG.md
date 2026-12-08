# Riwayat Pengerjaan & Commit History — BioTrace Cargo

Dokumen ini merangkum kronologi pengembangan aplikasi **BioTrace Cargo (Sistem Pelacakan Rantai Dingin Medis)** dari tahap inisialisasi hingga deployment produksi untuk keperluan peninjauan progres pengerjaan.

🔗 **Link Commit History Langsung di GitHub:**  
[https://github.com/nurfatma7082-gif/biotrace-cargo/commits/main](https://github.com/nurfatma7082-gif/biotrace-cargo/commits/main)

---

## Kronologi Commit (Urutan Terbaru → Awal)

### 1. `6dccf42` — *2026-12-07 23:08 WIB*
**`feat: differentiate dashboards per role, restrict management reports to admin, add status bar and carrier delay charts`**
- Memisahkan tampilan dan hak akses dashboard untuk 3 peran pengguna:
  - **Admin:** Akses penuh eksekutif, Laporan Manajemen (`/reports`), ekspor CSV (`/reports/export`), Carrier Bersertifikat, dan Fasilitas & Node Hub.
  - **Operator:** Meja operasi lapangan, antrean tugas kurir aktif, manajemen pengiriman & pengecualian suhu (tanpa akses Laporan Manajemen — dikembalikan `403 Forbidden`).
  - **Customer:** Portal pemantauan spesimen khusus instansinya sendiri, pencarian resi cepat, notifikasi instansi, serta peta live tracking yang terfilter hanya untuk kiriman milik instansinya.
- Menambahkan 5 kartu KPI (`Total Pengiriman`, `Dalam Perjalanan`, `Terkirim`, `Tertunda`, `Pengecualian`), grafik batang **Pengiriman per Status**, grafik donat **Keterlambatan per Carrier**, dan tabel **Pengiriman Terbaru**.

### 2. `e68cc35` — *2026-12-07 22:38 WIB*
**`fix: increase FloatRates timeout and align FX fallback order`**
- Menyesuaikan timeout dan urutan fallback API kurs mata uang (`floatrates.com`) agar konversi valas real-time tetap konsisten di server lokal maupun produksi.

### 3. `5887ed2` — *2026-12-03 10:26 WIB*
**`fix: unify live FX rate source across devices and optimize mobile responsive layout`**
- Menyeragamkan sumber kurs mata uang antara perangkat desktop (laptop) dan mobile (HP) agar tidak terjadi selisih nilai konversi.
- Mengoptimalkan tata letak responsif di layar HP (grid KPI 2x2, cuaca hub 2x2, kartu armada swipeable, dan ukuran peta yang proporsional).

### 4. `b8ccb31` — *2026-12-02 21:58 WIB*
**`chore: add Railway Dockerfile and production HTTPS proxy config`**
- Menambahkan `Dockerfile` dan konfigurasi reverse proxy HTTPS untuk deployment aplikasi Laravel ke layanan hosting produksi Railway.

### 5. `29a7f2a` — *2026-12-02 21:38 WIB*
**`perf: parallelize weather API calls and add Windows server launcher`**
- Mempercepat pengambilan data cuaca multi-hub udara (Jakarta, Singapura, Tokyo, Frankfurt) secara paralel dan menambahkan skrip launcher server lokal.

### 6. `a2e35af` — *2026-12-02 17:33 WIB*
**`feat: add management report, transport mode tracking/filters, and street-level map zoom`**
- Menambahkan fitur **Laporan Manajemen** beserta ekspor data CSV.
- Menambahkan pelacakan dan filter berdasarkan moda transportasi (`AIR`, `LAND`, `SEA`).
- Meningkatkan peta interaktif dengan fitur zoom hingga level jalan dan titik lokasi fasilitas.

### 7. `5c0c999` — *2026-12-01 15:57 WIB*
**`feat: update Cargo BioTrace Medical controllers, services, and views`**
- Pembaruan besar pada controller, service layer (kurs valas, berita kesehatan global RSS, cuaca Open-Meteo), dan antarmuka dashboard tema terang modern dengan ikon Lucide.

### 8. `54a9143` — *2026-11-25 21:07 WIB*
**`Initial commit – BioTrace landing page, models, migrations, etc.`**
- Inisialisasi proyek Laravel BioTrace Cargo: struktur database (migrations & seeders), model (`User`, `Shipment`, `Carrier`, `Location`, `TrackingEvent`, `ShipmentException`, `Notification`), autentikasi multi-role, serta halaman landing & dashboard awal.
