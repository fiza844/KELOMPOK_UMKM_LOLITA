<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole {
    public function handle(Request $request, Closure $next, string $role): Response {
        if (!Auth::check()) {
            return redirect('/admin/login');
        }

        $user = Auth::user();

        // Cek apakah role sesuai (misal: owner atau staff)
        if ($user->role !== $role) {
            // Jika staff mencoba buka halaman laporan owner, tendang ke dashboard staff
            if ($user->role === 'staff') {
                return redirect()->route('staff.dashboard')->with('error', 'Akses ditolak. Anda tidak memiliki izin ke halaman tersebut.');
            }
            return redirect('/')->with('error', 'Akses ditolak.');
        }

        return $next($request);
    }
}