<?php

namespace App\Controllers\Owner;

class Kasir extends BaseOwner
{
    public function index()
    {
        $this->needOwner();
        $db = db_connect();

        $list = $db->table('users')->where('role', 'Kasir')->orderBy('id_user')->get()->getResultArray();
        $eid  = (int) ($this->request->getGet('id') ?? ($list[0]['id_user'] ?? 0));

        $u = ['id_user' => 0, 'username' => ''];
        foreach ($list as $x) {
            if ((int) $x['id_user'] === $eid) {
                $u = $x;
            }
        }

        return $this->render('owner/kasir', [
            'title'  => 'Kelola Akun Kasir',
            'active' => 'kasir',
            'list'   => $list,
            'u'      => $u,
            'eid'    => $eid,
        ]);
    }

    public function action()
    {
        $this->needOwner();
        $db = db_connect();
        $id = (int) $this->request->getPost('id_user');

        if ($this->request->getPost('hapus')) {
            $db->table('users')->where('id_user', $id)->where('role', 'Kasir')->delete();
            return redirect()->to(base_url('owner/kasir'));
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($id) {
            $data = ['username' => $username];
            if ($password !== '') {
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $db->table('users')->where('id_user', $id)->update($data);
        } else {
            $db->table('users')->insert([
                'username' => $username,
                'password' => password_hash($password ?: 'kasir123', PASSWORD_DEFAULT),
                'role'     => 'Kasir',
            ]);
        }

        return redirect()->to(base_url('owner/kasir'));
    }
}