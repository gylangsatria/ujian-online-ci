<?php

namespace App\Controllers;

class Settings extends BaseController
{
    private const TABLES = [
        'groups', 'jurusan', 'matkul', 'kelas', 'users', 'users_groups',
        'dosen', 'mahasiswa', 'jurusan_matkul', 'kelas_dosen',
        'tb_soal', 'm_ujian', 'h_ujian', 'app_settings', 'login_attempts',
    ];

    private const MAX_BACKUP_BYTES = 10 * 1024 * 1024;

    public function index()
    {
        $data = [
            'title'         => 'Settings',
            'user'          => $this->auth->user(),
            'group_name'    => $this->auth->getGroupName(),
            'profiles'      => config(\Config\Jenjang::class)->profiles,
            'jenjang_aktif' => jenjang_aktif(),
        ];

        return view('settings', $data);
    }

    public function backup()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $tables = [];
        foreach (self::TABLES as $table) {
            $tables[$table] = $this->db->table($table)->get()->getResultArray();
        }

        $json = json_encode([
            'format'     => 'ujian-online-backup',
            'version'    => 1,
            'created_at' => date(DATE_ATOM),
            'tables'     => $tables,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);

        if ($json === false) {
            return redirect()->to('settings')->with('error', 'Backup gagal dibuat.');
        }

        return $this->response
            ->download('backup-ujian-' . date('Ymd-His') . '.json', $json)
            ->setHeader('Cache-Control', 'no-store');
    }

    public function restore()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        if (! $this->passwordCocok()) {
            return redirect()->to('settings')->with('error', 'Password salah; restore dibatalkan.');
        }

        if (strtoupper(trim((string) $this->request->getPost('konfirmasi'))) !== 'PULIHKAN') {
            return redirect()->to('settings')->with('error', 'Ketik PULIHKAN untuk konfirmasi restore.');
        }

        $file = $this->request->getFile('backup');
        if (! $file || ! $file->isValid() || $file->getSize() > self::MAX_BACKUP_BYTES) {
            return redirect()->to('settings')->with('error', 'File backup tidak valid atau melebihi 10 MB.');
        }

        $payload = json_decode((string) file_get_contents($file->getTempName()), true);
        if (! is_array($payload) || ($payload['format'] ?? '') !== 'ujian-online-backup' || ! is_array($payload['tables'] ?? null)) {
            return redirect()->to('settings')->with('error', 'File bukan backup aplikasi ini.');
        }

        $data = [];
        foreach (self::TABLES as $table) {
            $rows = $payload['tables'][$table] ?? [];
            if (! is_array($rows)) {
                return redirect()->to('settings')->with('error', 'Struktur backup tidak valid.');
            }

            $columns = array_flip($this->db->getFieldNames($table));
            $clean   = [];
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    return redirect()->to('settings')->with('error', 'Struktur backup tidak valid.');
                }
                $clean[] = array_intersect_key($row, $columns);
            }
            $data[$table] = $clean;
        }

        if (! $this->backupPunyaAdmin($data)) {
            return redirect()->to('settings')->with('error', 'Backup tidak berisi akun admin; restore dibatalkan.');
        }

        $this->db->transBegin();
        try {
            $this->db->query('SET FOREIGN_KEY_CHECKS=0');
            foreach (array_reverse(self::TABLES) as $table) {
                if ($this->db->query('DELETE FROM `' . $table . '`') === false) {
                    throw new \RuntimeException('Gagal mengosongkan tabel ' . $table);
                }
            }

            foreach (self::TABLES as $table) {
                foreach (array_chunk($data[$table], 100) as $chunk) {
                    if ($chunk !== [] && $this->db->table($table)->insertBatch($chunk) === false) {
                        throw new \RuntimeException('Gagal mengisi tabel ' . $table);
                    }
                }
            }

            $this->db->query('SET FOREIGN_KEY_CHECKS=1');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->query('SET FOREIGN_KEY_CHECKS=1');
            $this->db->transRollback();
            log_message('error', 'Restore backup gagal: ' . $e->getMessage());

            return redirect()->to('settings')->with('error', 'Restore gagal; data lama dipertahankan.');
        }

        session()->destroy();
        $this->hapusSesiLain();

        return redirect()->to('login?restored=1');
    }

    public function delete_all()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        if (! $this->passwordCocok()) {
            return redirect()->to('settings')->with('error', 'Password salah; hapus semua data dibatalkan.');
        }

        if (strtoupper(trim((string) $this->request->getPost('konfirmasi'))) !== 'HAPUS SEMUA') {
            return redirect()->to('settings')->with('error', 'Ketik HAPUS SEMUA untuk konfirmasi.');
        }

        $adminIds = array_map(
            static fn ($row) => (int) $row->user_id,
            $this->db->table('users_groups')
                ->select('users_groups.user_id')
                ->join('groups', 'groups.id = users_groups.group_id')
                ->where('groups.name', 'admin')
                ->get()
                ->getResult()
        );
        $adminIds = array_values(array_unique(array_filter($adminIds)));

        if ($adminIds === []) {
            return redirect()->to('settings')->with('error', 'Akun admin tidak ditemukan; penghapusan dibatalkan.');
        }

        $this->db->transBegin();
        try {
            $this->db->query('SET FOREIGN_KEY_CHECKS=0');
            foreach (array_diff(self::TABLES, ['groups', 'users', 'users_groups', 'app_settings']) as $table) {
                if ($this->db->query('DELETE FROM `' . $table . '`') === false) {
                    throw new \RuntimeException('Gagal menghapus tabel ' . $table);
                }
            }
            if ($this->db->table('users')->whereNotIn('id', $adminIds)->delete() === false) {
                throw new \RuntimeException('Gagal menghapus akun non-admin');
            }
            $this->db->query('SET FOREIGN_KEY_CHECKS=1');
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->query('SET FOREIGN_KEY_CHECKS=1');
            $this->db->transRollback();
            log_message('error', 'Hapus semua data gagal: ' . $e->getMessage());

            return redirect()->to('settings')->with('error', 'Gagal menghapus data; tidak ada perubahan.');
        }

        foreach (glob(FCPATH . 'uploads/soal/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        $this->hapusSesiLain();

        return redirect()->to('settings')->with('message', 'Data ujian, data master, dan akun non-admin dihapus.');
    }

    public function update_jenjang()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $kode = (string) $this->request->getPost('jenjang');
        if (! array_key_exists($kode, config(\Config\Jenjang::class)->profiles)) {
            return redirect()->to('settings')->with('error', 'Jenis pendidikan tidak valid.');
        }

        $this->db->table('app_settings')->replace(['key' => 'jenjang', 'value' => $kode]);

        return redirect()->to('settings')->with('message', 'Jenis pendidikan diperbarui menjadi ' . $kode . '.');
    }

    public function update_password()
    {
        $id = $this->auth->user()->id;
        
        $rules = [
            'old_password'     => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = $this->db->table('users')->where('id', $id)->get()->getRow();

        if (!password_verify($this->request->getPost('old_password'), $user->password)) {
            return redirect()->back()->with('error', 'Old password incorrect');
        }

        $this->db->table('users')->where('id', $id)->update([
            'password'             => password_hash($this->request->getPost('new_password'), PASSWORD_BCRYPT),
            'must_change_password' => 0,
        ]);
        session()->set('must_change_password', false);

        return redirect()->to('settings')->with('message', 'Password updated successfully');
    }

    private function passwordCocok(): bool
    {
        $user = $this->auth->user();

        return $user !== null
            && password_verify((string) $this->request->getPost('confirm_password'), $user->password);
    }

    private function hapusSesiLain(): void
    {
        $current = 'ci_session' . session_id();

        foreach (glob(WRITEPATH . 'session/ci_session*') ?: [] as $file) {
            if (is_file($file) && basename($file) !== $current) {
                @unlink($file);
            }
        }
    }

    private function backupPunyaAdmin(array $data): bool
    {
        $adminGroups = [];
        foreach ($data['groups'] as $group) {
            if (($group['name'] ?? '') === 'admin' && isset($group['id'])) {
                $adminGroups[(int) $group['id']] = true;
            }
        }

        foreach ($data['users_groups'] as $link) {
            if (isset($link['group_id']) && isset($adminGroups[(int) $link['group_id']])) {
                return true;
            }
        }

        return false;
    }
}
