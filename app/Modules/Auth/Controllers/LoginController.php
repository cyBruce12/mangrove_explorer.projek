<?php

namespace App\Modules\Auth\Controllers;

use Illuminate\Routing\Controller;

class LoginController extends Controller
{
    /**
     * Karena kita menggunakan Fortify (web session), 
     * method utama login (POST) sudah ditangani oleh Fortify.
     * Controller ini bisa digunakan untuk menampilkan view form login.
     */
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    /**
     * Redirect setelah login berhasil (dipanggil oleh Fortify).
     */
    public function redirectAfterLogin()
    {
        return redirect()->intended('/admin/dashboard');
    }
}