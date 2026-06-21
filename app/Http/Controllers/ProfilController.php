<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        return view('profil.index', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'username' => 'required|string|max:255|unique:users,username,' . Auth::id(),
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function buyPremium(Request $request)
    {
        $user = Auth::user();
        $user->update([
            'is_premium' => true,
            'premium_expires_at' => now()->addMonth(),
        ]);

        return back()->with('success', 'Pembayaran premium berhasil. Nikmati fitur premium selama 1 bulan.');
    }
}
