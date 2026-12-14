# Changelog

Semua perubahan penting proyek ini dicatat di file ini.

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/).

## [0.8] - 2026-12-13

### Added

- Docker development environment: `php:8.2-fpm`, nginx 1.25, MySQL 8.0, phpMyAdmin.
- Entrypoint container yang menyiapkan direktori `writable/` dan `public/uploads/` beserta permission-nya setiap start.
- CRUD master: jurusan, matkul, kelas, dosen, mahasiswa, jurusan-matkul, kelas-dosen.
- Bank soal: CRUD, upload file soal, import/export Excel (PhpSpreadsheet).
- Ujian: jadwal, token, pelaksanaan; Tes mahasiswa: token, kerjakan, simpan jawaban, selesai.
- Hasil ujian: daftar, detail, cetak PDF (Dompdf).
- Manajemen user oleh admin: edit, reset password, aktivasi/nonaktivasi, dan tambah admin baru dari halaman Users (password awal wajib diganti saat login pertama).
- Akun login otomatis saat dosen/mahasiswa ditambahkan (username = NIP/NIM, password awal acak).
- Footer versi aplikasi.
- Smoke test end-to-end `tests/smoke.sh` (auth semua role, CRUD master, bank soal + import/export/upload, alur ujian & tes, hasil ujian + PDF, users & settings).
- Bulk import CSV untuk dosen dan mahasiswa lengkap dengan template unduhan; akun login langsung dibuat dari NIP/NIM + password.
- Banner peringatan password default setelah login, diarahkan ke halaman ganti password.
- Seeder data dummy SMP (`SmpSeeder`): 10 guru, 18 siswa, 6 kelas, 10 mapel, 15 soal, 3 ujian, 5 hasil ujian; menghapus semua data kecuali akun Administrator.
- Pengaturan jenis pendidikan oleh admin (SD, SMP, MTs, SMA, SMK, Kuliah) yang mengubah label menu dan istilah aplikasi (Siswa/Mahasiswa, Guru/Dosen, Mata Pelajaran/Mata Kuliah, Rombel/Jurusan, NIS/NIM).

### Changed

- Migrasi dari CodeIgniter 3 ke CodeIgniter 4.7 + MySQL 8.
- Autentikasi memakai `App\Libraries\Auth` (role admin/dosen/mahasiswa) menggantikan Ion Auth.
- UI dipindah ke Tailwind CSS + Alpine.js dengan layout sidebar/navbar responsif.
- Seed user memakai password `password`, dokumentasi login di README disesuaikan.
- Kolom `users.must_change_password` menandai akun yang masih memakai password default; Settings bisa diakses semua role untuk ganti password sendiri.

### Fixed

- Cache/log/session gagal tulis di container karena bind mount menutupi permission hasil build.
- Login 500 akibat `database.default.password` di `.env` berbeda dari `MYSQL_PASSWORD`.
- `$this->db` tidak tersedia di controller (Users, Settings, Mahasiswa), kini disediakan di `BaseController`.
- Password seed dosen/mahasiswa tidak cocok dengan yang tertulis di README.
- Pesan error validasi tidak tampil pada form mahasiswa.
- Cetak hasil ujian gagal karena `dompdf/dompdf` belum ada di dependency.
- Hasil ujian tidak bisa dibuka mahasiswa dan error di sisi dosen (route dobel + kolom `nama_matkul` tidak di-join).
- Delete data yang masih direferensikan (ujian/dosen/matkul/jurusan/kelas/mahasiswa) menghasilkan 500; sekarang ditolak dengan pesan error.
- Hasil ujian di sisi dosen error `Undefined property: nama_mahasiswa` saat sudah ada nilai; query dosen kini memakai alias yang sama dengan view.
- Last name pada form edit user kini opsional (sebelumnya wajib diisi).
