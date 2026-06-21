<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect($this->homeRoute(Auth::user()->role))
                ->with('error', 'Akses hanya untuk admin.');
        }

        return $next($request);
    }

    private function homeRoute(string $role): string
    {
        return match ($role) {
            'pemateri' => route('pemateri.dashboard'),
            'siswa' => route('siswa.dashboard'),
            default => route('login'),
        };
    }
}
