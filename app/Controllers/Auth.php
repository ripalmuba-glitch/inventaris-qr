<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, lempar langsung ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    public function loginProses()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Panggil Database
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        
        // Cari user berdasarkan username
        $user = $builder->getWhere(['username' => $username])->getRowArray();

        if ($user) {
            // Cek Password Hash
            if (password_verify($password, $user['password'])) {
                // Password Benar, Buat Session
                $sessData = [
                    'id_user'   => $user['id'],
                    'nama'      => $user['nama_lengkap'],
                    'role'      => $user['role'],
                    'logged_in' => true
                ];
                session()->set($sessData);

                return redirect()->to('/');
            } else {
                // Password Salah
                session()->setFlashdata('error', 'Password salah.');
                return redirect()->to('/login');
            }
        } else {
            // Username tidak ditemukan
            session()->setFlashdata('error', 'Username tidak ditemukan.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}