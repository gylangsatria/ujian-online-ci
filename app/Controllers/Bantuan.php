<?php

namespace App\Controllers;

class Bantuan extends BaseController
{
    private const ROLES = ['admin', 'dosen', 'mahasiswa'];

    public function index()
    {
        $viewer = $this->auth->getGroupName();
        $role   = (string) $this->request->getGet('role');

        if (! in_array($role, self::ROLES, true)) {
            $role = in_array($viewer, self::ROLES, true) ? $viewer : 'mahasiswa';
        }

        $data = [
            'title'       => 'Bantuan',
            'group_name'  => $viewer,
            'user_name'   => trim(session()->get('first_name') . ' ' . session()->get('last_name')),
            'active_menu' => 'bantuan',
            'active_role' => $role,
        ];

        return view('bantuan/index', $data);
    }
}
