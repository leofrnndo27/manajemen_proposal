<?php

// File: app/Http/Middleware/CheckRole.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan admin sudah login
        if (!Auth::guard('admin')->check()) {
            // Arahkan ke halaman login jika belum login
            return redirect()->route('admin.login'); 
        }

        $userRole = Auth::guard('admin')->user()->role;

        // Logika untuk role tunggal (misal: 'Pusat')
        // Jika role pengguna tidak sama dengan role yang diminta di route, tolak.
        if ($userRole !== $role) {
            // Berikan response 403 Forbidden atau redirect ke halaman dashboard admin
            return response()->view('errors.403', [], 403); 
        }

        return $next($request);
    }
}