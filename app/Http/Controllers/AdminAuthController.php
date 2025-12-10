<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        // PERBAIKAN: Gunakan guard 'admin' secara eksplisit
        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            
            // Regenerate session setelah login berhasil (praktik keamanan yang baik)
            $request->session()->regenerate(); 

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Selamat datang, Admin!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        // PERBAIKAN: Gunakan guard 'admin' secara eksplisit saat logout
        Auth::guard('admin')->logout(); 
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Berhasil logout.');
    }
}