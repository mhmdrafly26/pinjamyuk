<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan import ini di atas
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Gunakan Auth::check()
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Gunakan Auth::user()
        $user = Auth::user();

        if ($user->role !== $role) {
            // Jika role tidak sesuai, abort 403 atau redirect dengan pesan error
            abort(403, 'Unauthorized action. Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}