# Ujian Online CI — CodeIgniter 4 + Docker

Migrasi [Ujian Online CI](https://github.com/gylangsatria/ujian-online-ci) dari CodeIgniter 3 ke CodeIgniter 4, dengan MySQL 8 dan Docker.

## Tech Stack

| Komponen | Teknologi |
|---|---|
| Backend | PHP 8.2 + CodeIgniter 4 |
| Database | MySQL 8.0 |
| Web Server | Nginx 1.25 |
| Frontend | Tailwind CSS (CDN) + Alpine.js |
| Auth | Custom Auth Library (`App\Libraries\Auth`) |
| PDF | Dompdf |
| Excel | Future: TBD |

## Quick Start

```bash
# clone
git clone git@github.com:gylangsatria/ujian-online-ci.git
cd ujian-online-ci
git checkout migrate/codeigniter-4

# setup env
cp .env.example .env
# edit .env — isi MYSQL_DATABASE, user, password sesuai keinginan

# jalankan container (otomatis bikin DB + seed data dari sql/init.sql)
docker compose up -d

# akses (sesuai WEB_PORT/PMA_PORT di .env)
# App:       http://localhost:8080
# phpMyAdmin: http://localhost:8081
```

## Environment

Copy `.env.example` ke `.env` lalu isi nilai sesuai lingkungan:

| Variabel | Contoh | Keterangan |
|---|---|---|
| `MYSQL_DATABASE` / `database.default.database` | `ujian_online` | Nama database |
| `MYSQL_USER` / `database.default.username` | `ci4user` | User MySQL |
| `MYSQL_PASSWORD` / `database.default.password` | `ci4pass` | Password MySQL |
| `MYSQL_ROOT_PASSWORD` | `rootpass` | Root password MySQL |
| `WEB_PORT` | `8080` | Port host untuk aplikasi (container tetap port 80) |
| `PMA_PORT` | `8081` | Port host untuk phpMyAdmin |
| `DB_PORT` | `3306` | Port host untuk MySQL |

Variabel `MYSQL_*` dipakai oleh container MySQL.  
`database.default.*` dipakai oleh aplikasi.  
Keduanya harus **sama** nilainya.

- `app.baseURL` harus origin + trailing slash, tanpa path: `https://domain.com/` (bukan `https://domain.com/login`).
- `database.default.hostname` harus nama service compose (`db`), bukan `container_name`.

## Produksi di balik Cloudflare Tunnel

Redirect absolut (`redirect()->to()`, `base_url()`) memakai `app.baseURL`, bukan header Host. Set domain publik di `.env` server:

```dotenv
CI_ENVIRONMENT = production
app.baseURL = 'https://ujian.example.com/'
```

Jika memakai `docker-compose.yml` bawaan, ubah juga `CI_ENVIRONMENT=development` menjadi `production` di bagian `environment:` (variabel container menang atas `.env`). Restart `docker compose restart app`. Tanpa `app.baseURL`, aplikasi tetap memakai default `http://localhost:8080/`.

Cloudflare Tunnel diarahkan ke `http://localhost:${WEB_PORT}` (default `8080`), bukan port 80 host.

Jika `ci4-db` unhealthy saat boot pertama, cek `docker compose logs db`. Healthcheck MySQL memakai `start_period: 90s` + 12 retry karena inisialisasi `sql/init.sql` di disk lambat bisa lama. Kalau log berisi `Initialization script failed`, volume setengah jadi tidak akan menjalankan init ulang: hapus volume (`docker compose down -v`) lalu `docker compose up -d`.

## Struktur

```
ujian-online-ci/
├── app/            # Kode aplikasi (Controllers, Models, Views, Config)
├── docker/         # Docker config (nginx)
├── public/         # Entry point, assets, uploads
├── sql/            # Init database
├── writable/       # Cache, logs, session
├── .env            # Environment config
├── docker-compose.yml
└── Dockerfile
```

## Progress

| Phase | Status |
|---|---|
| Phase 0: Bootstrap | ✅ |
| Phase 1: Database | ✅ |
| Phase 2: Core Migration | ✅ |
| Phase 3: Library & Helper | ✅ |
| Phase 4: Tailwind UI | ✅ |
| Phase 5: Testing | 🚧 1-2 hari |
| Phase 6: Final | 🔲 |

Lihat [roadmap.md](roadmap.md) untuk detail tahapan migrasi.

## User Default Login

Login via **username** (NIP/NIM) — password ada di seed data.
| Role | Username | Password |
|---|---|---|
| Admin | Administrator | password |
| Dosen | 12345678 | password |
| Dosen | 01234567 | password |
| Mahasiswa | 12183018 | password |

Dosen dan mahasiswa yang ditambahkan lewat menu **Dosen**/**Mahasiswa** otomatis mendapat akun login (username = NIP/NIM, password awal acak yang ditampilkan sekali setelah disimpan). Admin dapat menonaktifkan akun atau mereset password lewat menu **Users**, dan menambah admin lain lewat tombol **Tambah Admin** (password awal wajib diganti saat login pertama).

## Bulk Import

Menu **Dosen** dan **Mahasiswa** menyediakan tombol **Import CSV** dengan template yang bisa diunduh.

Format, satu baris per akun:

```
# mahasiswa
nim,nama,email,jenis_kelamin,kelas_id,password
12183020,Budi Santoso,budi@example.com,L,1,GantiSaya123

# dosen
nip,nama_dosen,email,matkul_id,password
12345679,Dosen Baru,dosen@example.com,1,GantiSaya123
```

`kelas_id` dan `matkul_id` mengacu ke menu Kelas/Matkul. Baris yang gagal validasi dilewati dan dilaporkan; baris valid tetap masuk. Akun hasil import ditandai wajib ganti password.

Database yang dibuat sebelum fitur ini perlu satu kolom tambahan:

```sql
ALTER TABLE users ADD COLUMN must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER active;
```

## Ganti Password

Akun dengan password default (seed dan akun baru) melihat banner di atas konten setelah login, dengan tautan ke halaman Settings. Password dianggap bukan default setelah diganti lewat Settings — halaman itu sekarang bisa diakses semua role.

## Data Dummy SMP

`SmpSeeder` mengosongkan semua data kecuali akun Administrator, lalu mengisi data contoh sekolah menengah pertama:

- 1 jurusan "Reguler", 10 mata pelajaran, 6 kelas (VII A s.d. IX B)
- 10 guru + 18 siswa (3 per kelas), akun login otomatis (username = NIP/NIM)
- 15 soal (Matematika, IPA, Bahasa Indonesia), 3 ujian, 5 hasil ujian

```bash
docker exec ci4-app php spark db:seed SmpSeeder
```

Password semua akun: `password`. Contoh login: guru `1980010101`, siswa `2024001`. Semua akun ditandai wajib ganti password.

## Jenis Pendidikan (admin)

**Settings → Jenis Pendidikan** (admin saja) mengubah label aplikasi sesuai jenjang: `SD`, `SMP`, `MTs`, `SMA`, `SMK`, atau `Kuliah`.

Contoh pemetaan: siswa → `Siswa`/`Mahasiswa`, guru → `Guru`/`Dosen`, mapel → `Mata Pelajaran`/`Mata Kuliah`, jurusan → `Rombel`/`Jurusan`, ID → `NIS`/`NIM`. Label sidebar, judul halaman, tombol, dan header tabel ikut berubah. Pilihan disimpan di tabel `app_settings`.

## Backup, Restore, dan Hapus Data (admin)

Di **Settings** tersedia kartu:

- **Backup Data** — mengunduh seluruh tabel database sebagai file JSON. File upload soal tidak termasuk.
- **Restore Data** — mengganti seluruh data dengan isi file backup. Wajib memasukkan password admin dan mengetik `PULIHKAN`. Setelah restore, sesi diakhiri dan admin login ulang.
- **Hapus Semua Data** — menghapus data ujian, soal, master data, akun non-admin, dan file upload soal. Akun admin, grup, dan pengaturan jenjang dipertahankan. Wajib password admin dan mengetik `HAPUS SEMUA`.

Backup dan restore hanya untuk admin. Simpan file backup di tempat aman karena berisi hash password akun.

## Berdampingan dengan aplikasi lain

- Satu host port hanya boleh dipakai satu container. Set `WEB_PORT`, `PMA_PORT`, `DB_PORT` unik di `.env` (mis. `8090`, `8091`, `3307`); jangan pakai port 80 milik reverse proxy/Ghost.
- Cloudflare Tunnel memilih backend berdasarkan hostname, bukan port. Urutan ingress penting: hostname spesifik dulu, catch-all terakhir `http_status:404`. Jangan mengarahkan dua hostname ke service yang sama.
- Jika `cloudflared` me-resolve nama container, satukan network-nya dengan `docker network connect <network-cloudflared> ci4-web` (atau deklarasikan external network di compose) dan arahkan service ke `http://ci4-web:80`.
  Overlay siap pakai (sesuaikan nama network bila berbeda):
  ```bash
  docker compose -f docker-compose.yml -f docker-compose.tunnel.yml up -d
  ```
  Di dashboard Cloudflare, service hostname harus `http://ci4-web:80` — bukan `http://<ip-container>:<host-port>`. Port yang dipublish (`WEB_PORT`) hanya untuk akses dari host; di dalam container nginx tetap port 80.
- Jika memakai reverse proxy di host (nginx/caddy), cukup proxy `ujian.domain` ke `http://127.0.0.1:${WEB_PORT}`; Ghost tetap di port internalnya.

## Kebutuhan memori

Server minimal 2 GB RAM **plus swap**. Di VM kecil, MySQL 8 bisa dibunuh OOM killer saat Ghost/MySQL lain berjalan bersamaan (`dmesg` menampilkan `Killed process ... mysqld`). Container MySQL di compose ini dibatasi `innodb-buffer-pool-size=64M`, `performance-schema=OFF`, `max-connections=50`; batasi juga MySQL lain (mis. Ghost) dengan cara yang sama.

```bash
# swap 2 GB (sekali saja)
sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
sudo mkswap /swapfile && sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

`docker stats` untuk melihat pemakai RAM; matikan container yang tidak dipakai saat ujian.

## Testing

Smoke test end-to-end (butuh stack docker jalan):

```bash
bash tests/smoke.sh
```

## License

MIT — lihat [LICENSE](LICENSE).