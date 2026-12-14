<?php

namespace App\Controllers;

class Settings extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Settings',
            'user'  => $this->auth->user(),
        ];

        return view('settings', $data);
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