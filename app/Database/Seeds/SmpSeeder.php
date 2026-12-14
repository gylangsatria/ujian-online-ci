<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data dummy SMP: semua data dihapus kecuali akun Administrator.
 * Jalankan: php spark db:seed SmpSeeder
 */
class SmpSeeder extends Seeder
{
    public function run()
    {
        $db  = $this->db;
        $now = time();
        $db->query('SET FOREIGN_KEY_CHECKS = 0');

        foreach (['h_ujian', 'tb_soal', 'm_ujian', 'kelas_dosen', 'jurusan_matkul', 'mahasiswa', 'dosen', 'kelas', 'matkul', 'jurusan', 'login_attempts'] as $table) {
            $db->table($table)->truncate();
        }

        $db->table('users_groups')->where('user_id !=', 1)->delete();
        $db->table('users')->where('id !=', 1)->delete();
        $db->table('users')->where('id', 1)->update([
            'active'               => 1,
            'must_change_password' => 1,
        ]);
        $db->table('users_groups')->where('user_id', 1)->delete();
        $db->table('users_groups')->insert(['user_id' => 1, 'group_id' => 1]);

        if ($db->tableExists('app_settings')) {
            $db->table('app_settings')->replace(['key' => 'jenjang', 'value' => 'SMP']);
        }

        $db->table('groups')->truncate();
        $db->table('groups')->insertBatch([
            ['id' => 1, 'name' => 'admin',     'description' => 'Administrator'],
            ['id' => 2, 'name' => 'dosen',     'description' => 'Pembuat Soal dan ujian'],
            ['id' => 3, 'name' => 'mahasiswa', 'description' => 'Peserta Ujian'],
        ]);

        // SMP tidak memakai jurusan; satu wadah "Reguler" agar struktur tetap terpakai
        $db->table('jurusan')->insert(['id_jurusan' => 1, 'nama_jurusan' => 'Reguler']);

        $matkul = [
            1 => 'Matematika',
            2 => 'Bahasa Indonesia',
            3 => 'Bahasa Inggris',
            4 => 'IPA Terpadu',
            5 => 'IPS Terpadu',
            6 => 'PPKn',
            7 => 'PAI dan Budi Pekerti',
            8 => 'Seni Budaya',
            9 => 'PJOK',
            10 => 'Informatika',
        ];
        foreach ($matkul as $id => $nama) {
            $db->table('matkul')->insert(['id_matkul' => $id, 'nama_matkul' => $nama]);
            $db->table('jurusan_matkul')->insert(['matkul_id' => $id, 'jurusan_id' => 1]);
        }

        $kelas = [
            ['id_kelas' => 1, 'nama_kelas' => 'VII A', 'jurusan_id' => 1],
            ['id_kelas' => 2, 'nama_kelas' => 'VII B', 'jurusan_id' => 1],
            ['id_kelas' => 3, 'nama_kelas' => 'VIII A', 'jurusan_id' => 1],
            ['id_kelas' => 4, 'nama_kelas' => 'VIII B', 'jurusan_id' => 1],
            ['id_kelas' => 5, 'nama_kelas' => 'IX A', 'jurusan_id' => 1],
            ['id_kelas' => 6, 'nama_kelas' => 'IX B', 'jurusan_id' => 1],
        ];
        $db->table('kelas')->insertBatch($kelas);

        $hash = password_hash('password', PASSWORD_BCRYPT);

        // 10 guru, satu mapel utama per guru
        $guru = [
            ['nip' => '1980010101', 'nama' => 'Budi Santoso, S.Pd.',    'email' => 'budi.santoso@smpn1.sch.id',    'matkul_id' => 1],
            ['nip' => '1982031502', 'nama' => 'Siti Aminah, S.Pd.',     'email' => 'siti.aminah@smpn1.sch.id',     'matkul_id' => 2],
            ['nip' => '1985112003', 'nama' => 'Ahmad Fauzi, S.Pd.',     'email' => 'ahmad.fauzi@smpn1.sch.id',     'matkul_id' => 4],
            ['nip' => '1988070404', 'nama' => 'Dewi Lestari, S.Pd.',    'email' => 'dewi.lestari@smpn1.sch.id',    'matkul_id' => 3],
            ['nip' => '1983051705', 'nama' => 'Rudi Hartono, S.Pd.',    'email' => 'rudi.hartono@smpn1.sch.id',    'matkul_id' => 5],
            ['nip' => '1990011206', 'nama' => 'Nur Hidayah, S.Pd.I.',   'email' => 'nur.hidayah@smpn1.sch.id',     'matkul_id' => 7],
            ['nip' => '1986113007', 'nama' => 'Hendra Gunawan, S.Pd.',  'email' => 'hendra.gunawan@smpn1.sch.id',  'matkul_id' => 9],
            ['nip' => '1992051808', 'nama' => 'Maya Puspita, S.Kom.',   'email' => 'maya.puspita@smpn1.sch.id',    'matkul_id' => 10],
            ['nip' => '1987122509', 'nama' => 'Agus Salim, S.Pd.',      'email' => 'agus.salim@smpn1.sch.id',      'matkul_id' => 6],
            ['nip' => '1993072110', 'nama' => 'Rina Kartika, S.Pd.',    'email' => 'rina.kartika@smpn1.sch.id',    'matkul_id' => 8],
        ];

        $dosenRows = $userRows = $groupRows = [];
        foreach ($guru as $i => $g) {
            $dosenId = $i + 1;
            $userId  = 100 + $dosenId;
            $dosenRows[] = ['id_dosen' => $dosenId, 'nip' => $g['nip'], 'nama_dosen' => $g['nama'], 'email' => $g['email'], 'matkul_id' => $g['matkul_id']];
            $userRows[] = [
                'id' => $userId, 'ip_address' => '127.0.0.1', 'username' => $g['nip'],
                'password' => $hash, 'email' => $g['email'], 'created_on' => $now,
                'active' => 1, 'first_name' => $g['nama'], 'must_change_password' => 1,
            ];
            $groupRows[] = ['user_id' => $userId, 'group_id' => 2];
        }
        $db->table('dosen')->insertBatch($dosenRows);

        // Wali kelas + beberapa guru pengampu
        $db->table('kelas_dosen')->insertBatch([
            ['kelas_id' => 1, 'dosen_id' => 1], ['kelas_id' => 1, 'dosen_id' => 3],
            ['kelas_id' => 2, 'dosen_id' => 2], ['kelas_id' => 2, 'dosen_id' => 4],
            ['kelas_id' => 3, 'dosen_id' => 3], ['kelas_id' => 3, 'dosen_id' => 1],
            ['kelas_id' => 4, 'dosen_id' => 4], ['kelas_id' => 4, 'dosen_id' => 5],
            ['kelas_id' => 5, 'dosen_id' => 5], ['kelas_id' => 5, 'dosen_id' => 2],
            ['kelas_id' => 6, 'dosen_id' => 6], ['kelas_id' => 6, 'dosen_id' => 8],
        ]);
        // 18 siswa, 3 per kelas
        $siswa = [
            ['nis' => '2024001', 'nama' => 'Aditya Pratama',          'jk' => 'L', 'kelas_id' => 1],
            ['nis' => '2024002', 'nama' => 'Bunga Ayu Safitri',       'jk' => 'P', 'kelas_id' => 1],
            ['nis' => '2024003', 'nama' => 'Dimas Aryo Nugroho',      'jk' => 'L', 'kelas_id' => 1],
            ['nis' => '2024004', 'nama' => 'Eka Putri Rahmawati',     'jk' => 'P', 'kelas_id' => 2],
            ['nis' => '2024005', 'nama' => 'Fajar Ramadhan',          'jk' => 'L', 'kelas_id' => 2],
            ['nis' => '2024006', 'nama' => 'Gita Nirmala Sari',       'jk' => 'P', 'kelas_id' => 2],
            ['nis' => '2024007', 'nama' => 'Hendra Wijaya',           'jk' => 'L', 'kelas_id' => 3],
            ['nis' => '2024008', 'nama' => 'Indah Permata Sari',      'jk' => 'P', 'kelas_id' => 3],
            ['nis' => '2024009', 'nama' => 'Joko Susilo',             'jk' => 'L', 'kelas_id' => 3],
            ['nis' => '2024010', 'nama' => 'Kartika Dewi Anggraini',  'jk' => 'P', 'kelas_id' => 4],
            ['nis' => '2024011', 'nama' => 'Lukman Hakim',            'jk' => 'L', 'kelas_id' => 4],
            ['nis' => '2024012', 'nama' => 'Mega Wulandari',          'jk' => 'P', 'kelas_id' => 4],
            ['nis' => '2024013', 'nama' => 'Naufal Rizky Pratama',    'jk' => 'L', 'kelas_id' => 5],
            ['nis' => '2024014', 'nama' => 'Oktavia Nur Aini',        'jk' => 'P', 'kelas_id' => 5],
            ['nis' => '2024015', 'nama' => 'Putra Bagas Saputra',     'jk' => 'L', 'kelas_id' => 5],
            ['nis' => '2024016', 'nama' => 'Rani Fitriani',           'jk' => 'P', 'kelas_id' => 6],
            ['nis' => '2024017', 'nama' => 'Satrio Wibowo',           'jk' => 'L', 'kelas_id' => 6],
            ['nis' => '2024018', 'nama' => 'Tiara Kusuma Wardani',    'jk' => 'P', 'kelas_id' => 6],
        ];

        $mhsRows = [];
        foreach ($siswa as $i => $s) {
            $mhsId  = $i + 1;
            $userId = 200 + $mhsId;
            $email  = strtolower(str_replace(' ', '.', $s['nama'])) . '@siswa.smpn1.sch.id';
            $mhsRows[] = ['id_mahasiswa' => $mhsId, 'nama' => $s['nama'], 'nim' => $s['nis'], 'email' => $email, 'jenis_kelamin' => $s['jk'], 'kelas_id' => $s['kelas_id']];
            $userRows[] = [
                'id' => $userId, 'ip_address' => '127.0.0.1', 'username' => $s['nis'],
                'password' => $hash, 'email' => $email, 'created_on' => $now,
                'active' => 1, 'first_name' => $s['nama'], 'must_change_password' => 1,
            ];
            $groupRows[] = ['user_id' => $userId, 'group_id' => 3];
        }
        $db->table('mahasiswa')->insertBatch($mhsRows);
        $db->table('users')->insertBatch($userRows);
        $db->table('users_groups')->insertBatch($groupRows);




        // 15 soal: 5 Matematika, 5 IPA, 5 Bahasa Indonesia
        $soal = [
            [1, 1, 1, 'Hasil dari -8 + 15 - (-3) adalah ...', '4', '10', '16', '20', '26', 'B'],
            [2, 1, 1, 'Nilai x yang memenuhi 3x - 7 = 14 adalah ...', '5', '6', '7', '8', '9', 'C'],
            [3, 1, 1, 'Himpunan bilangan prima antara 10 dan 20 adalah ...', '11, 13, 15, 17', '11, 13, 17, 19', '12, 14, 16, 18', '13, 15, 17, 19', '11, 12, 13, 14', 'B'],
            [4, 1, 1, 'Keliling persegi panjang dengan panjang 12 cm dan lebar 8 cm adalah ...', '20 cm', '24 cm', '40 cm', '48 cm', '96 cm', 'C'],
            [5, 1, 1, 'Sebuah buku harga Rp250.000 mendapat diskon 20%. Harga yang dibayar adalah ...', 'Rp180.000', 'Rp200.000', 'Rp210.000', 'Rp225.000', 'Rp230.000', 'B'],
            [6, 3, 4, 'Organel sel yang berperan sebagai penghasil energi adalah ...', 'ribosom', 'mitokondria', 'lisosom', 'vakuola', 'nukleus', 'B'],
            [7, 3, 4, 'Satuan gaya dalam SI adalah ...', 'joule', 'watt', 'newton', 'pascal', 'ampere', 'C'],
            [8, 3, 4, 'Hasil fotosintesis yang dimanfaatkan tumbuhan dan makhluk lain adalah ...', 'oksigen dan glukosa', 'karbon dioksida dan air', 'nitrogen dan protein', 'air dan mineral', 'klorofil dan oksigen', 'A'],
            [9, 3, 4, 'Perubahan wujud zat dari cair menjadi gas disebut ...', 'mengembun', 'membeku', 'menyublim', 'menguap', 'mengkristal', 'D'],
            [10, 3, 4, 'Alat yang digunakan untuk mengukur suhu adalah ...', 'barometer', 'termometer', 'higrometer', 'anemometer', 'dinamometer', 'B'],
            [11, 2, 2, 'Kalimat utama dalam sebuah paragraf memuat ...', 'ide pokok', 'kalimat penjelas', 'contoh', 'kesimpulan', 'kata penghubung', 'A'],
            [12, 2, 2, 'Teks yang berisi langkah-langkah membuat sesuatu adalah teks ...', 'narasi', 'deskripsi', 'prosedur', 'eksposisi', 'persuasi', 'C'],
            [13, 2, 2, 'Antonim dari kata "gemar" adalah ...', 'suka', 'senang', 'rajin', 'hobi', 'benci', 'E'],
            [14, 2, 2, 'Penulisan kata baku yang benar adalah ...', 'apotik', 'izin', 'jadual', 'aktifitas', 'analisa', 'B'],
            [15, 2, 2, 'Berikut yang termasuk unsur intrinsik cerita adalah ...', 'latar', 'daftar pustaka', 'indeks', 'glosarium', 'kata pengantar', 'A'],
        ];

        $soalRows = [];
        foreach ($soal as [$id, $dosenId, $matkulId, $teks, $a, $b, $c, $d, $e, $jawaban]) {
            $soalRows[] = [
                'id_soal' => $id, 'dosen_id' => $dosenId, 'matkul_id' => $matkulId, 'bobot' => 1,
                'file' => '', 'tipe_file' => '', 'soal' => $teks,
                'opsi_a' => $a, 'opsi_b' => $b, 'opsi_c' => $c, 'opsi_d' => $d, 'opsi_e' => $e,
                'file_a' => '', 'file_b' => '', 'file_c' => '', 'file_d' => '', 'file_e' => '',
                'jawaban' => $jawaban, 'created_on' => $now, 'updated_on' => $now,
            ];
        }
        $db->table('tb_soal')->insertBatch($soalRows);

        $db->table('m_ujian')->insertBatch([
            ['id_ujian' => 1, 'dosen_id' => 1, 'matkul_id' => 1, 'nama_ujian' => 'PTS Matematika Kelas VII',        'jumlah_soal' => 5, 'waktu' => 60, 'jenis' => 'acak', 'tgl_mulai' => '2026-01-12 07:30:00', 'terlambat' => '2026-01-12 09:00:00', 'token' => 'MTK71'],
            ['id_ujian' => 2, 'dosen_id' => 3, 'matkul_id' => 4, 'nama_ujian' => 'Ulangan Harian IPA Kelas VIII',  'jumlah_soal' => 5, 'waktu' => 45, 'jenis' => 'urut', 'tgl_mulai' => '2026-01-14 09:00:00', 'terlambat' => '2026-01-14 10:00:00', 'token' => 'IPA82'],
            ['id_ujian' => 3, 'dosen_id' => 2, 'matkul_id' => 2, 'nama_ujian' => 'PAS Bahasa Indonesia Kelas IX', 'jumlah_soal' => 5, 'waktu' => 90, 'jenis' => 'acak', 'tgl_mulai' => '2026-01-19 07:30:00', 'terlambat' => '2026-01-19 09:30:00', 'token' => 'BIN93'],
        ]);

        // Hasil ujian siswa yang sudah selesai (status N)
        $db->table('h_ujian')->insertBatch([
            ['id' => 1, 'ujian_id' => 1, 'mahasiswa_id' => 1,  'list_soal' => '2,4,1,5,3', 'list_jawaban' => '2::C,4::C,1::B,5::B,3::B', 'jml_benar' => 5, 'nilai' => '100.00', 'nilai_bobot' => '5.00', 'tgl_mulai' => '2026-01-12 07:35:00', 'tgl_selesai' => '2026-01-12 08:20:00', 'status' => 'N'],
            ['id' => 2, 'ujian_id' => 1, 'mahasiswa_id' => 4,  'list_soal' => '1,3,2,4,5', 'list_jawaban' => '1::B,3::E,2::C,4::A,5::B', 'jml_benar' => 3, 'nilai' => '60.00',  'nilai_bobot' => '3.00', 'tgl_mulai' => '2026-01-12 07:40:00', 'tgl_selesai' => '2026-01-12 08:32:00', 'status' => 'N'],
            ['id' => 3, 'ujian_id' => 2, 'mahasiswa_id' => 7,  'list_soal' => '6,7,8,9,10', 'list_jawaban' => '6::B,7::C,8::A,9::D,10::A', 'jml_benar' => 4, 'nilai' => '80.00', 'nilai_bobot' => '4.00', 'tgl_mulai' => '2026-01-14 09:05:00', 'tgl_selesai' => '2026-01-14 09:40:00', 'status' => 'N'],
            ['id' => 4, 'ujian_id' => 2, 'mahasiswa_id' => 10, 'list_soal' => '10,9,8,7,6', 'list_jawaban' => '10::E,9::D,8::C,7::B,6::A', 'jml_benar' => 1, 'nilai' => '20.00', 'nilai_bobot' => '1.00', 'tgl_mulai' => '2026-01-14 09:10:00', 'tgl_selesai' => '2026-01-14 09:45:00', 'status' => 'N'],
            ['id' => 5, 'ujian_id' => 3, 'mahasiswa_id' => 13, 'list_soal' => '11,12,13,14,15', 'list_jawaban' => '11::A,12::C,13::E,14::B,15::A', 'jml_benar' => 5, 'nilai' => '100.00', 'nilai_bobot' => '5.00', 'tgl_mulai' => '2026-01-19 07:35:00', 'tgl_selesai' => '2026-01-19 09:00:00', 'status' => 'N'],
        ]);

        $db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}

