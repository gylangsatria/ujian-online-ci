<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\MatkulModel;

class Dosen extends BaseController
{
    public function index()
    {
        $data['title']       = jenjang('guru');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'dosen';

        $model = model('App\Models\DosenModel');
        $data['dosen'] = $model->select('dosen.*, matkul.nama_matkul')
            ->join('matkul', 'matkul.id_matkul = dosen.matkul_id')
            ->findAll();

        return view('master/dosen', $data);
    }

    public function create()
    {
        $data['title']       = 'Tambah ' . jenjang('guru');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'dosen';
        $data['action']      = '/dosen/create';
        $data['matkul_list'] = model('App\Models\MatkulModel')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $nip   = trim((string) $this->request->getPost('nip'));
            $nama  = trim((string) $this->request->getPost('nama_dosen'));
            $email = trim((string) $this->request->getPost('email'));

            if (! $this->validate([
                'nip'        => 'required|is_unique[dosen.nip]',
                'nama_dosen' => 'required',
                'email'      => 'required|valid_email',
            ])) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // username & email dipakai login, jadi tidak boleh menimpa akun lain
            $bentrok = $this->db->table('users')
                ->groupStart()->where('username', $nip)->orWhere('email', $email)->groupEnd()
                ->countAllResults() > 0;
            if ($bentrok) {
                return redirect()->back()->withInput()->with('errors', ['nip' => 'NIP atau email sudah dipakai akun login lain.']);
            }

            $groupId  = $this->db->table('groups')->where('name', 'dosen')->get()->getRow()->id ?? null;
            $password = bin2hex(random_bytes(4));

            $this->db->transStart();
            model('App\Models\DosenModel')->insert([
                'nip'        => $nip,
                'nama_dosen' => $nama,
                'email'      => $email,
                'matkul_id'  => $this->request->getPost('matkul_id'),
            ]);
            $userId = model('App\Models\UsersModel')->insert([
                'ip_address' => $this->request->getIPAddress(),
                'username'   => $nip,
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
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan dosen atau akun login.');
            }

            session()->setFlashdata('success', "Dosen ditambahkan. Akun login: {$nip}, password awal: {$password}");
            return redirect()->to('/dosen');
        }

        return view('master/dosen_form', $data);
    }

    public function import()
    {
        $data['title']       = 'Import ' . jenjang('guru');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'dosen';
        $data['action']      = '/dosen/import';
        $data['template']    = '/dosen/template';
        $data['kolom']       = 'nip,nama_dosen,email,matkul_id,password';
        $data['petunjuk']    = [
            'Header kolom boleh disertakan atau dihilangkan.',
            'matkul_id lihat menu Matkul.',
            'password minimal 8 karakter dan dipakai untuk login bersama NIP.',
            'NIP/email yang sudah terdaftar akan dilewati.',
        ];

        if ($this->request->getMethod() !== 'POST') {
            return view('master/import_csv', $data);
        }

        $file = $this->request->getFile('csv');
        if (! $file || ! $file->isValid() || strtolower((string) $file->getClientExtension()) !== 'csv') {
            return redirect()->back()->with('errors', ['File CSV tidak valid.']);
        }

        $groupId = $this->db->table('groups')->where('name', 'dosen')->get()->getRow()->id ?? null;
        $handle  = fopen($file->getTempName(), 'r');
        $baris   = 0;
        $sukses  = 0;
        $errors  = [];

        while (($row = fgetcsv($handle)) !== false) {
            $baris++;
            $row = array_map('trim', array_pad($row, 5, ''));
            if ($baris === 1) {
                $row[0] = ltrim($row[0], "\xEF\xBB\xBF");
            }
            if (implode('', $row) === '' || strtolower($row[0]) === 'nip') {
                continue;
            }

            [$nip, $nama, $email, $matkulId, $password] = $row;

            if ($nip === '' || $nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$baris}: NIP/nama/email tidak valid.";
                continue;
            }
            if (strlen($password) < 8) {
                $errors[] = "Baris {$baris}: password minimal 8 karakter.";
                continue;
            }
            if (! ctype_digit($matkulId) || ! $this->db->table('matkul')->where('id_matkul', $matkulId)->countAllResults()) {
                $errors[] = "Baris {$baris}: matkul_id '{$matkulId}' tidak ditemukan.";
                continue;
            }
            $bentrok = $this->db->table('dosen')->where('nip', $nip)->countAllResults()
                || $this->db->table('users')->groupStart()->where('username', $nip)->orWhere('email', $email)->groupEnd()->countAllResults();
            if ($bentrok) {
                $errors[] = "Baris {$baris}: NIP atau email sudah terdaftar.";
                continue;
            }

            $this->db->transBegin();
            try {
                model('App\Models\DosenModel')->insert([
                    'nip'        => $nip,
                    'nama_dosen' => $nama,
                    'email'      => $email,
                    'matkul_id'  => $matkulId,
                ]);
                $userId = model('App\Models\UsersModel')->insert([
                    'ip_address'           => $this->request->getIPAddress(),
                    'username'             => $nip,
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
                log_message('error', 'Import dosen baris ' . $baris . ': ' . $e->getMessage());
                $errors[] = "Baris {$baris}: gagal disimpan.";
            }
        }
        fclose($handle);

        session()->setFlashdata('success', "{$sukses} dosen diimpor.");
        if ($errors) {
            session()->setFlashdata('errors', $errors);
            return redirect()->to('/dosen/import');
        }

        return redirect()->to('/dosen');
    }

    public function template()
    {
        $csv = "nip,nama_dosen,email,matkul_id,password\n"
             . "12345679,Dosen Baru,dosen@example.com,1,GantiSaya123\n";

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template_dosen.csv"')
            ->setBody($csv);
    }

    public function update($id)
    {
        $model = model('App\Models\DosenModel');
        $data['title']       = 'Edit ' . jenjang('guru');
        $data['group_name']  = $this->auth->getGroupName();
        $data['user_name']   = session()->get('first_name') . ' ' . session()->get('last_name');
        $data['active_menu'] = 'dosen';
        $data['action']      = '/dosen/update/' . $id;
        $data['matkul_list'] = model('App\Models\MatkulModel')->findAll();

        if ($this->request->getMethod() === 'POST') {
            $model->update($id, [
                'nip'        => $this->request->getPost('nip'),
                'nama_dosen' => $this->request->getPost('nama_dosen'),
                'email'      => $this->request->getPost('email'),
                'matkul_id'  => $this->request->getPost('matkul_id'),
            ]);
            session()->setFlashdata('success', 'Dosen berhasil diupdate.');
            return redirect()->to('/dosen');
        }

        $data['row'] = $model->find($id);
        return view('master/dosen_form', $data);
    }

    public function delete($id)
    {
        $model = model('App\Models\DosenModel');
        return $this->hapus(static fn () => $model->delete($id), '/dosen', 'Dosen');
    }

    public function bulk_delete()
    {
        $model = model('App\Models\DosenModel');
        return $this->bulkHapus(static fn ($id) => $model->delete($id), '/dosen', 'Dosen');
    }
}