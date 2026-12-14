<?php

namespace App\Controllers;

use App\Models\UsersModel;

class Users extends BaseController
{
    protected $usersModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
    }

    public function index()
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $data = [
            'title' => 'Users Management',
            'user'  => $this->auth->user(),
            'users' => $this->usersModel->select('users.*, groups.name as group_name')
                ->join('users_groups', 'users_groups.user_id = users.id')
                ->join('groups', 'groups.id = users_groups.group_id')
                ->findAll()
        ];

        return view('users/index', $data);
    }

    public function edit($id)
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $user = $this->usersModel->find($id);
        if (!$user) {
            return redirect()->to('users')->with('error', 'User not found');
        }

        $data = [
            'title' => 'Edit User',
            'user'  => $this->auth->user(),
            'data'  => $user,
            'groups' => $this->db->table('groups')->get()->getResult()
        ];

        return view('users/edit', $data);
    }

    public function create()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        return view('users/create', [
            'title' => 'Tambah Admin',
            'user'  => $this->auth->user(),
        ]);
    }

    public function store()
    {
        if (! $this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $rules = [
            'first_name' => 'required|max_length[50]',
            'last_name'  => 'permit_empty|max_length[50]',
            'username'   => 'required|alpha_dash|min_length[3]|max_length[100]|is_unique[users.username]',
            'email'      => 'required|valid_email|is_unique[users.email]',
            'phone'      => 'permit_empty|max_length[20]',
            'password'   => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $adminGroup = $this->db->table('groups')->where('name', 'admin')->get()->getRow();
        if (! $adminGroup) {
            return redirect()->back()->withInput()->with('errors', ['Group admin tidak ditemukan.']);
        }

        $this->db->transBegin();

        $userId = $this->usersModel->insert([
            'ip_address'           => $this->request->getIPAddress(),
            'username'             => $this->request->getPost('username'),
            'password'             => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email'                => $this->request->getPost('email'),
            'first_name'           => $this->request->getPost('first_name'),
            'last_name'            => $this->request->getPost('last_name'),
            'phone'                => $this->request->getPost('phone'),
            'created_on'           => time(),
            'active'               => 1,
            'must_change_password' => 1,
        ], true);

        if ($userId) {
            $this->db->table('users_groups')->insert([
                'user_id'  => $userId,
                'group_id' => $adminGroup->id,
            ]);
        }

        if (! $userId || $this->db->transStatus() === false) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan admin baru.']);
        }

        $this->db->transCommit();

        return redirect()->to('users')->with('message', 'Admin account created');
    }

    public function update()
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $id = $this->request->getPost('id');
        $rules = [
            'first_name' => 'required',
            'email'      => "required|valid_email|is_unique[users.email,id,{$id}]",
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[8]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
            'phone'      => $this->request->getPost('phone'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        $this->usersModel->update($id, $data);

        return redirect()->to('users')->with('message', 'User updated successfully');
    }

    public function delete($id)
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        if ($this->auth->user()->id == $id) {
            return redirect()->to('users')->with('error', 'Cannot delete your own account');
        }

        $this->usersModel->delete($id);
        return redirect()->to('users')->with('message', 'User deleted successfully');
    }

    public function bulk_delete()
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $self = (int) $this->auth->user()->id;
        return $this->bulkHapus(
            fn ($id) => $id !== $self && $this->usersModel->delete($id),
            'users',
            'User'
        );
    }

    public function activate($id)
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        $this->usersModel->update($id, ['active' => 1]);
        return redirect()->to('users')->with('message', 'User activated');
    }

    public function deactivate($id)
    {
        if (!$this->auth->isAdmin()) {
            return redirect()->to('dashboard');
        }

        if ($this->auth->user()->id == $id) {
            return redirect()->to('users')->with('error', 'Cannot deactivate your own account');
        }

        $this->usersModel->update($id, ['active' => 0]);
        return redirect()->to('users')->with('message', 'User deactivated');
    }
}