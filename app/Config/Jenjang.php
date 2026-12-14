<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Label per jenis pendidikan. Kode dipakai sebagai nilai pengaturan `jenjang`.
 */
class Jenjang extends BaseConfig
{
    public array $profiles = [
        'SD' => [
            'nama' => 'Sekolah Dasar', 'siswa' => 'Siswa', 'guru' => 'Guru',
            'mapel' => 'Mata Pelajaran', 'jurusan' => 'Rombel', 'kelas' => 'Kelas',
            'id_siswa' => 'NIS', 'id_guru' => 'NIP',
        ],
        'SMP' => [
            'nama' => 'Sekolah Menengah Pertama', 'siswa' => 'Siswa', 'guru' => 'Guru',
            'mapel' => 'Mata Pelajaran', 'jurusan' => 'Rombel', 'kelas' => 'Kelas',
            'id_siswa' => 'NIS', 'id_guru' => 'NIP',
        ],
        'MTs' => [
            'nama' => 'Madrasah Tsanawiyah', 'siswa' => 'Siswa', 'guru' => 'Guru',
            'mapel' => 'Mata Pelajaran', 'jurusan' => 'Rombel', 'kelas' => 'Kelas',
            'id_siswa' => 'NISN', 'id_guru' => 'NIP',
        ],
        'SMA' => [
            'nama' => 'Sekolah Menengah Atas', 'siswa' => 'Siswa', 'guru' => 'Guru',
            'mapel' => 'Mata Pelajaran', 'jurusan' => 'Jurusan', 'kelas' => 'Kelas',
            'id_siswa' => 'NIS', 'id_guru' => 'NIP',
        ],
        'SMK' => [
            'nama' => 'Sekolah Menengah Kejuruan', 'siswa' => 'Siswa', 'guru' => 'Guru',
            'mapel' => 'Mata Pelajaran', 'jurusan' => 'Jurusan', 'kelas' => 'Kelas',
            'id_siswa' => 'NIS', 'id_guru' => 'NIP',
        ],
        'Kuliah' => [
            'nama' => 'Perguruan Tinggi', 'siswa' => 'Mahasiswa', 'guru' => 'Dosen',
            'mapel' => 'Mata Kuliah', 'jurusan' => 'Jurusan', 'kelas' => 'Kelas',
            'id_siswa' => 'NIM', 'id_guru' => 'NIP',
        ],
    ];
}
