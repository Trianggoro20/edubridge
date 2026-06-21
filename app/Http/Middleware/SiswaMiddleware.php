<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'siswa') {
            return redirect($this->homeRoute(Auth::user()->role))
                ->with('error', 'Akses hanya untuk siswa.');
        }

        return $next($request);
    }

    private function homeRoute(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'pemateri' => route('pemateri.dashboard'),
            default => route('login'),
        };
    }
}
