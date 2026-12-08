# BioTrace Cargo — Medical Cold-Chain Logistics & Telemetry Platform

Platform pelacakan dan pemantauan rantai dingin medis (*biomedical cold-chain logistics*) berbasis **Laravel 10**, **Tailwind CSS**, **Leaflet.js**, dan **Chart.js** untuk memantau pengiriman spesimen klinis (`CRYO_LN2 -196°C`, `DRY_ICE -80°C`, `CHILLED 2–8°C`) lintas moda udara, darat, dan laut.

- **Live Hosting URL:** https://biotrace-web-production.up.railway.app
- **Repository GitHub:** https://github.com/nurfatma7082-gif/biotrace-cargo
- **Postman Collection:** [BioTrace_Cargo_Postman_Collection.json](BioTrace_Cargo_Postman_Collection.json)
- **Riwayat Pengerjaan:** [CHANGELOG.md](CHANGELOG.md)

---

## Akun Demo (Seeded Accounts)

| Peran (`Role`) | Email | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **ADMIN** | `admin@biotrace.io` | `password` | Dashboard eksekutif, Laporan Manajemen & ekspor CSV (`/reports`), Manajemen Pengguna & Peran (`/admin/users`), Audit Log (`/admin/audit-logs`), Carrier, Fasilitas |
| **OPERATOR** | `operator@biotrace.io` | `password` | Meja Tugas Kurir, registrasi pengiriman, catat checkpoint & suhu, update status/ETA, tindak lanjut pengecualian suhu |
| **CUSTOMER** | `rscm.lab@biotrace.io` | `password` | Portal instansi sendiri (RSUPN Cipto Mangunkusumo), pencarian resi, peta & tabel terfilter khusus milik klien |

*(Quick Login juga tersedia langsung pada halaman `/login`.)*

---

## Arsitektur Sistem & Alur Peran (RBAC)

- **Backend:** Laravel 10 (PHP 8.1), Eloquent ORM, Laravel Sanctum (API token), Middleware `EnsureUserRole` (`role:ADMIN`, `role:ADMIN,OPERATOR`).
- **Frontend:** Blade Templates, Tailwind CSS, Lucide Icons, Chart.js (`statusBarChart`, `carrierDelayChart`, `tempChart`), Leaflet.js + OpenStreetMap / Esri.
- **Layanan Eksternal:**
  - **Open-Meteo API:** Cuaca hub transit (Jakarta, Singapura, Tokyo, Frankfurt).
  - **FloatRates API:** Kurs valas *real-time* (IDR ↔ mata uang global).
  - **Google News RSS:** Berita kesehatan global terkini.
- **Database:** 9 tabel relasional (`users`, `carriers`, `locations`, `shipments`, `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`, `audit_logs`).

### Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ shipments : "customer_id"
    carriers ||--o{ shipments : "carrier_id"
    locations ||--o{ shipments : "origin_id / destination_id"
    shipments ||--o{ shipment_items : "shipment_id"
    shipments ||--o{ tracking_events : "shipment_id"
    users ||--o{ tracking_events : "recorded_by_user_id"
    locations ||--o{ tracking_events : "location_id"
    shipments ||--o{ shipment_exceptions : "shipment_id"
    users ||--o{ notifications : "user_id"
    shipments ||--o{ notifications : "shipment_id"
    users ||--o{ audit_logs : "user_id"
```

---

## Dokumentasi REST API (`/api/*`)

| Method | Endpoint | Auth | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Registrasi akun baru + token Sanctum |
| `POST` | `/api/login` | Public | Login + menghasilkan Bearer Token |
| `GET` | `/api/shipments/tracking/latest` | Public | Koordinat & status rute terbaru untuk peta |
| `GET` | `/api/telemetry/live` | Public | Feed telemetri & cuaca hub |
| `GET` | `/api/news/live` | Public | Feed berita medis global |
| `GET` | `/api/user` | Sanctum | Profil user terautentikasi |
| `GET` / `POST` | `/api/shipments` | Sanctum | Daftar & buat pengiriman baru (validasi JSON) |
| `GET` / `PATCH` / `DELETE` | `/api/shipments/{id}` | Sanctum | Detail, update, dan hapus pengiriman |
| `GET` / `POST` | `/api/shipments/{id}/tracking` | Sanctum | Riwayat & pencatatan checkpoint suhu |
| `GET` / `POST` | `/api/shipments/{id}/exceptions` | Sanctum | Daftar & pelaporan insiden/exception |
| `PATCH` | `/api/exceptions/{id}` | Sanctum | Pembaruan status penanganan exception |
| `GET` / `POST` | `/api/carriers` | Sanctum | Daftar & tambah carrier |
| `GET` / `POST` | `/api/locations` | Sanctum | Daftar & tambah lokasi fasilitas/hub |

---

## Menjalankan Secara Lokal & Pengujian Otomatis

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Jalankan automated test suite:

```bash
php artisan test
```
