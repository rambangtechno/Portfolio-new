<?php namespace App\Controllers;
use App\Models\UserModel; // Jangan lupa buat UserModel dulu

class Auth extends BaseController {
    public function login() {
        return view('auth/login');
    }

    public function auth() {
        $session = session();
        $db = \Config\Database::connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $user = $db->table('users')->where('username', $username)->get()->getRowArray();

        if($user && password_verify($password, $user['password'])) {
            $session->set(['logged_in' => true, 'username' => $username]);
            return redirect()->to('/admin');
        } else {
            return redirect()->to('/login')->with('msg', 'Login Gagal!');
        }
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}