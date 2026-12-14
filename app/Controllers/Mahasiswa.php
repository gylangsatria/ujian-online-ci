<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use App\Models\KelasModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $data['title']       = jenjang('siswa');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'mahasiswa';

        $model = model('App\Models\MahasiswaModel');
        $data['mahasiswa'] = $model->select('mahasiswa.*, kelas.nama_kelas, jurusan.nama_jurusan')
            ->join('kelas', 'kelas.id_kelas = mahasiswa.kelas_id')
            ->join('jurusan', 'jurusan.id_jurusan = kelas.jurusan_id')
            ->findAll();

        return view('master/mahasiswa', $data);
    }

    public function create()
    {
        $data['title']       = 'Tambah ' . jenjang('siswa');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'mahasiswa';
        $data['action']      = '/mahasiswa/create';
        $data['kelas_list']  = model('App\Models\KelasModel')
            ->select('kelas.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.id_jurusan = kelas.jurusan_id')
            ->findAll();

        if ($this->request->getMethod() === 'POST') {
            $nim   = trim((string) $this->request->getPost('nim'));
            $nama  = trim((string) $this->request->getPost('nama'));
            $email = trim((string) $this->request->getPost('email'));

            if (! $this->validate([
                'nim'   => 'required|is_unique[mahasiswa.nim]',
                'nama'  => 'required',
                'email' => 'required|valid_email',
            ])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // username & email dipakai login, jadi tidak boleh menimpa akun lain
            $bentrok = $this->db->table('users')
                ->groupStart()->where('username', $nim)->orWhere('email', $email)->groupEnd()
                ->countAllResults() > 0;
            if ($bentrok) {
                return redirect()->back()->withInput()->with('errors', ['nim' => 'NIM atau email sudah dipakai akun login lain.']);
            }

            $groupId  = $this->db->table('groups')->where('name', 'mahasiswa')->get()->getRow()->id ?? null;
            $password = bin2hex(random_bytes(4));

            $this->db->transStart();
            model('App\Models\MahasiswaModel')->insert([
                'nama'          => $nama,
                'nim'           => $nim,
                'email'         => $email,
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'kelas_id'      => $this->request->getPost('kelas_id'),
            ]);
            $userId = model('App\Models\UsersModel')->insert([
                'ip_address' => $this->request->getIPAddress(),
                'username'   => $nim,
                'password'   => password_hash($password, PASSWORD_BCRYPT),
                'email'      => $email,
                'created_on' => time(),
                'active'     => 1,
                'first_name' => $nama,
                'must_change_password' => 1,
            ], true);
            $this->db->table('users_groups')->insert(['user_id' => $userId, 'group_id' => $groupId]);
            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan mahasiswa atau akun login.');
            }

            session()->setFlashdata('success', "Mahasiswa ditambahkan. Akun login: {$nim}, password awal: {$password}");
            return redirect()->to('/mahasiswa');
        }

        return view('master/mahasiswa_form', $data);
    }

    public function import()
    {
        $data['title']       = 'Import ' . jenjang('siswa');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'mahasiswa';
        $data['action']      = '/mahasiswa/import';
        $data['template']    = '/mahasiswa/template';
        $data['kolom']       = 'nim,nama,email,jenis_kelamin,kelas_id,password';
        $data['petunjuk']    = [
            'Header kolom boleh disertakan atau dihilangkan.',
            'jenis_kelamin: L atau P. kelas_id lihat menu Kelas.',
            'password minimal 8 karakter dan dipakai untuk login bersama NIM.',
            'NIM/email yang sudah terdaftar akan dilewati.',
        ];

        if ($this->request->getMethod() !== 'POST') {
            return view('master/import_csv', $data);
        }

        $file = $this->request->getFile('csv');
        if (! $file || ! $file->isValid() || strtolower((string) $file->getClientExtension()) !== 'csv') {
            return redirect()->back()->with('errors', ['File CSV tidak valid.']);
        }

        $groupId = $this->db->table('groups')->where('name', 'mahasiswa')->get()->getRow()->id ?? null;
        $handle  = fopen($file->getTempName(), 'r');
        $baris   = 0;
        $sukses  = 0;
        $errors  = [];

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;
            $row = array_map('trim', array_pad($row, 6, ''));
            if ($baris === 1) {
                $row[0] = ltrim($row[0], "\xEF\xBB\xBF");
            }
            if (implode('', $row) === '' || strtolower($row[0]) === 'nim') {
                continue;
            }

            [$nim, $nama, $email, $jk, $kelasId, $password] = $row;
            $jk = strtoupper($jk);

            if ($nim === '' || $nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$baris}: NIM/nama/email tidak valid.";
                continue;
            }
            if (! in_array($jk, ['L', 'P'], true)) {
                $errors[] = "Baris {$baris}: jenis_kelamin harus L atau P.";
                continue;
            }
            if (strlen($password) < 8) {
                $errors[] = "Baris {$baris}: password minimal 8 karakter.";
                continue;
            }
            if (! ctype_digit($kelasId) || ! $this->db->table('kelas')->where('id_kelas', $kelasId)->countAllResults()) {
                $errors[] = "Baris {$baris}: kelas_id '{$kelasId}' tidak ditemukan.";
                continue;
            }
            $bentrok = $this->db->table('mahasiswa')->where('nim', $nim)->countAllResults()
                || $this->db->table('users')->groupStart()->where('username', $nim)->orWhere('email', $email)->groupEnd()->countAllResults();
            if ($bentrok) {
                $errors[] = "Baris {$baris}: NIM atau email sudah terdaftar.";
                continue;
            }

            $this->db->transBegin();
            try {
                model('App\Models\MahasiswaModel')->insert([
                    'nama'          => $nama,
                    'nim'           => $nim,
                    'email'         => $email,
                    'jenis_kelamin' => $jk,
                    'kelas_id'      => $kelasId,
                ]);
                $userId = model('App\Models\UsersModel')->insert([
                    'ip_address'           => $this->request->getIPAddress(),
                    'username'             => $nim,
                    'password'             => password_hash($password, PASSWORD_BCRYPT),
                    'email'                => $email,
                    'created_on'           => time(),
                    'active'               => 1,
                    'first_name'           => $nama,
                    'must_change_password' => 1,
                ], true);
                $this->db->table('users_groups')->insert(['user_id' => $userId, 'group_id' => $groupId]);
                $this->db->transCommit();
                $sukses++;
            } catch (\Throwable $e) {
                $this->db->transRollback();
                log_message('error', 'Import mahasiswa baris ' . $baris . ': ' . $e->getMessage());
                $errors[] = "Baris {$baris}: gagal disimpan.";
            }
        }
        fclose($handle);

        session()->setFlashdata('success', "{$sukses} mahasiswa diimpor.");
        if ($errors) {
            session()->setFlashdata('errors', $errors);
            return redirect()->to('/mahasiswa/import');
        }

        return redirect()->to('/mahasiswa');
    }

    public function template()
    {
        $csv = "nim,nama,email,jenis_kelamin,kelas_id,password\n"
             . "12183020,Budi Santoso,budi@example.com,L,1,GantiSaya123\n";

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template_mahasiswa.csv"')
            ->setBody($csv);
    }

    public function update($id)
    {
        $model = model('App\Models\MahasiswaModel');
        $data['title']       = 'Edit ' . jenjang('siswa');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'mahasiswa';
        $data['action']      = '/mahasiswa/update/' . $id;
        $data['kelas_list']  = model('App\Models\KelasModel')
            ->select('kelas.*, jurusan.nama_jurusan')
            ->join('jurusan', 'jurusan.id_jurusan = kelas.jurusan_id')
            ->findAll();

        if ($this->request->getMethod() === 'POST') {
            $model->update($id, [
                'nama'          => $this->request->getPost('nama'),
                'nim'           => $this->request->getPost('nim'),
                'email'         => $this->request->getPost('email'),
                'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
                'kelas_id'      => $this->request->getPost('kelas_id'),
            ]);
            session()->setFlashdata('success', 'Mahasiswa berhasil diupdate.');
            return redirect()->to('/mahasiswa');
        }

        $data['row'] = $model->find($id);
        return view('master/mahasiswa_form', $data);
    }

    public function delete($id)
    {
        $model = model('App\Models\MahasiswaModel');
        return $this->hapus(static fn () => $model->delete($id), '/mahasiswa', 'Mahasiswa');
    }

    public function bulk_delete()
    {
        $model = model('App\Models\MahasiswaModel');
        return $this->bulkHapus(static fn ($id) => $model->delete($id), '/mahasiswa', 'Mahasiswa');
    }
}