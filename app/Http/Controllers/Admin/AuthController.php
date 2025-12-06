<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (request()->session()->get('is_admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $validEmail = env('ADMIN_EMAIL');
        $validPassword = env('ADMIN_PASSWORD');
        $validHash = env('ADMIN_PASSWORD_HASH');

        $passwordValid = $validHash
            ? Hash::check($data['password'], $validHash)
            : hash_equals($validPassword ?? '', $data['password']);

        if ($data['email'] === $validEmail && $passwordValid) {
            $request->session()->put('is_admin', true);
            $request->session()->put('admin_email', $data['email']);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
