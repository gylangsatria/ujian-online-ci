<?php

namespace App\Controllers;

class Settings extends BaseController
{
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
}