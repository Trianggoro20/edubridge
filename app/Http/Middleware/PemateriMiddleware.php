<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemateriMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'pemateri') {
            return redirect($this->homeRoute(Auth::user()->role))
                ->with('error', 'Akses hanya untuk pemateri.');
        }

        return $next($request);
    }

    private function homeRoute(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'siswa' => route('siswa.dashboard'),
            default => route('login'),
        };
    }
}
