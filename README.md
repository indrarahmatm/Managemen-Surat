# Management Surat

Aplikasi arsip surat digital untuk perusahaan: catat, cari, kelola, dan pantau surat keluar & masuk dalam satu tempat.

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-Proprietary-lightgrey)

---

## Fitur Utama

- **Surat Keluar & Masuk** — satu tabel `letters` dengan pemisahan berdasarkan `type`.
- **CRUD Lengkap** — tambah, ubah, lihat detail, hapus (soft delete) + restore.
- **Pencarian & Filter** — kata kunci (nomor, perihal, pihak, alamat, keterangan, lampiran), status, dan rentang tanggal.
- **Lampiran Ganda** — PDF/gambar (JPG, PNG, GIF, WebP), maks. 30 MB/file, hingga 5 file per unggahan, dengan pratinjau inline dan rename.
- **Status Workflow** — ubah status dengan catatan opsional yang tersimpan di keterangan.
- **Ekspor** — Excel (`.xlsx`) dan PDF (A4 landscape), mengikuti filter aktif.
- **Import CSV** — impor massal surat keluar/masuk.
- **Dashboard Analitik** — KPI, tren 6 bulan, distribusi status, aktivitas terbaru.
- **Audit Log** — riwayat perubahan data (create, update, delete, status, import, restore).
- **Manajemen Pengguna** — admin-only, role (admin/operator/viewer), reset password, pencarian & paginasi.
- **Ubah Kata Sandi** — verifikasi kata sandi saat ini.
- **Backup & Restore** — unduh/restore database (SQLite/MySQL).
- **API** — akses data surat via Bearer token (`/api/letters`).
- **PWA** — manifest & service worker untuk instalasi shell.
- **Docker Produksi** — Apache + PHP 8.3 + MySQL 8.

## Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3 |
| Frontend | Blade, Tailwind CSS 4, Vite 8 |
| Database | SQLite (dev) / MySQL 8 (prod) |
| Export | PhpSpreadsheet, DomPDF |
| Auth | Session (web) + Bearer token (API) |
| Container | Docker, Docker Compose |

## Struktur Proyek

```
.
├── AGENTS.md
├── README.md
└── management-surat/          # Aplikasi Laravel
    ├── app/
    ├── database/
    ├── resources/
    ├── routes/
    ├── tests/
    ├── Dockerfile
    ├── docker-compose.yml
    └── .env.docker
```

## Instalasi (Development)

```bash
cd management-surat
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve --host=0.0.0.0 --port=18000
```

Akses: `http://127.0.0.1:18000`

Akun demo:
- `admin@surat.test` / `password`
- `operator@surat.test` / `password`
- `viewer@surat.test` / `password`

## Docker (Produksi)

```bash
cd management-surat
cp .env.docker .env   # sesuaikan nilai produksi
docker compose build
APP_PORT=80 docker compose up -d
```

Akses: `http://<host>:80`

> Ubah `ADMIN_PASSWORD`, `DB_PASSWORD`, `DB_ROOT_PASSWORD`, dan `APP_URL` sebelum deploy.

## Pengujian

```bash
cd management-surat
php artisan test --compact
vendor/bin/pint --format agent
npm run build
```

## API

Generate token di menu **Token API**, lalu:

```bash
curl -H "Authorization: Bearer <token>" http://host/api/letters
```

## Peran Pengguna

| Role | Hak Akses |
|---|---|
| Admin | Full access (CRUD, delete, user management, backup) |
| Operator | Create/edit surat & lampiran, import |
| Viewer | Lihat & ekspor |

## Lisensi

Proprietary — internal company use.
EOF
echo "README created"