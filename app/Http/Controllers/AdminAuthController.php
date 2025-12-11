<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke dashboard
        if (session('admin_id')) {
            return redirect()->route('plasticwear.admin.products.index');
        }
        
        return view('plasticwear.admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Hardcoded admin credentials (untuk sementara)
        $adminUsername = 'reva';
        $adminPassword = 'adminrv'; 
        
        if ($credentials['username'] === $adminUsername && 
            $credentials['password'] === $adminPassword) {
            
            session(['admin_id' => 1, 'admin_name' => 'Administrator']);
            
            return redirect()->route('plasticwear.admin.products.index')
                ->with('success', 'Login berhasil!');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name']);
        $request->session()->regenerateToken();
        
        return redirect()->route('plasticwear.admin.login')
            ->with('success', 'Logout berhasil!');
    }
}