<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Session::get('login')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $username = trim($request->input('usrname', ''));
        $password = trim($request->input('pass', ''));

        if ($username === '' || $password === '') {
            return back()->with(['pesan' => 'Username dan password wajib diisi.', 'pesan_type' => 'error', 'active_form' => 'login']);
        }

        $user = User::where('username', $username)->first();

        if ($user && (Hash::check($password, $user->password) || $password === $user->password)) {
            Session::put('login', true);
            Session::put('user_id', $user->id);
            Session::put('username', $user->username);
            return redirect()->route('dashboard');
        }

        return back()->with(['pesan' => 'Login gagal! Username atau password salah.', 'pesan_type' => 'error', 'active_form' => 'login']);
    }

    public function register(Request $request)
    {
        $username = trim($request->input('usrname', ''));
        $password = trim($request->input('pass', ''));

        if ($username === '' || $password === '') {
            return back()->with(['pesan' => 'Username dan password wajib diisi.', 'pesan_type' => 'error', 'active_form' => 'register']);
        }

        if (User::where('username', $username)->exists()) {
            return back()->with(['pesan' => 'Username sudah digunakan, pilih yang lain.', 'pesan_type' => 'error', 'active_form' => 'register']);
        }

        User::create([
            'username' => $username,
            'password' => Hash::make($password),
        ]);

        return back()->with(['pesan' => 'Akun berhasil dibuat! Silakan login.', 'pesan_type' => 'success', 'active_form' => 'login']);
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
