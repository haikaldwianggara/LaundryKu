<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $r)
    {
        \DB::connection('mongodb')->table('users')->insert([
            'name' => $r->name,
            'email' => $r->email,
            'phone' => $r->phone,
            'address' => $r->address,
            'password' => bcrypt($r->password),
            'role' => $r->role,
            'created_at' => now(),
        ]);

        return redirect('/login');
    }

    public function login(Request $r)
    {
        $user = \DB::connection('mongodb')
            ->table('users')
            ->where('email', $r->email)
            ->first();

        if (! $user) {
            return back()->with('error', 'Email tidak ditemukan');
        }

        if (! password_verify($r->password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        session([
            'user_id' => $user->id,
            'role' => $user->role,
            'name' => $user->name,
            'phone' => $user->phone ?? null,
        ]);

        if ($user->role == 'admin') {
            return redirect('/admin');
        }
        if ($user->role == 'kurir') {
            return redirect('/kurir');
        }

        return redirect('/pelanggan');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
