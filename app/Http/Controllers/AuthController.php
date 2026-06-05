<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $defaultUser = 'mahisa';
    protected $defaultPass = 'mahisa*123#';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($data['username'] === $this->defaultUser && $data['password'] === $this->defaultPass) {
            $request->session()->put('user', $this->defaultUser);
            return redirect()->route('tamu.index');
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget('user');
        return redirect()->route('login');
    }
}
