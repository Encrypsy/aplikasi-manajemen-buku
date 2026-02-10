<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthManualController extends Controller
{
    public function index()
    {
        return view('manual-auth.login');
    }

    public function loginProses(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            return redirect()->route('buku.index');
        }

        return back();
    }

    public function logoutProses(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate(); //hapus session lama
        $request->session()->regenerateToken(); //bikin token baru

        return redirect()->route('login');
    }

}
