<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private const PEMATERI_REFERRAL_CODE = 'EDUBRIDGE2026';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
{
    $validated = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'role' => 'required|in:siswa,pemateri',
        'referral_code' => 'nullable|string|max:191',
    ]);

    $kodeReferal = null;

    if ($validated['role'] === 'pemateri') {

        if (
            empty($validated['referral_code']) ||
            $validated['referral_code'] !== self::PEMATERI_REFERRAL_CODE
        ) {
            return back()
                ->withErrors([
                    'referral_code' => 'Kode referral tidak valid'
                ])
                ->withInput();
        }

        $kodeReferal = $validated['referral_code'];
    }

    User::create([
        'nama' => $validated['nama'],
        'email' => $validated['email'],
        'password' => $validated['password'],
        'role' => $validated['role'],
        'kode_referal' => $kodeReferal,
    ]);

    return redirect()
        ->route('login')
        ->with(
            'success',
            'Registrasi berhasil. Silakan login.'
        );
}

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

       if ($user && $user->password === $request->password) {

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->intended(
        route($this->dashboardRoute($user->role))
    );
}

        return back()
            ->withErrors([
                'email' => 'Email atau password salah'
            ])
            ->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function dashboardRoute(string $role): string
    {
        return match ($role) {
            'admin' => 'admin.dashboard',
            'pemateri' => 'pemateri.dashboard',
            'siswa' => 'siswa.dashboard',
            default => 'login',
        };
    }
}