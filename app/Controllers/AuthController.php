<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController // PERBAIKAN: Gunakan nama yang sama dengan nama file
{
    // Fungsi ini hanya untuk MENAMPILKAN halaman login
    public function login()
    {
        return view('auth/login');
    }
    
    // Fungsi ini hanya untuk MENAMPILKAN halaman registrasi
    public function register()
    {
        return view('auth/register');
    }

    // Fungsi ini untuk MEMPROSES data dari form registrasi
    public function saveRegister()
    {
        $model = new UserModel();
        $model->save([
            'nama' => $this->request->getVar('nama'),
            'email' => $this->request->getVar('email'),
            'password' => $this->request->getVar('password'),
        ]);

        return redirect()->to('/login');
    }

    // Fungsi ini untuk MEMPROSES data dari form login
    public function authLogin()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        $user = $model->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'user_id'    => $user['id'],
                    'user_nama'  => $user['nama'],
                    'user_email' => $user['email'],
                    'logged_in'  => TRUE
                ];
                $session->set($sessionData);
                return redirect()->to('/dashboard');
            }
        }
        
        $session->setFlashdata('error', 'Email atau Password salah');
        return redirect()->to('/login');
    }
    
    // Fungsi untuk logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}