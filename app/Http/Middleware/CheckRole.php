<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        // Admin selalu memiliki akses ke seluruh fitur
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Cek apakah role user ada dalam daftar role yang diizinkan
        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        $roleNames = [
            'staff_gudang' => 'Staff Gudang',
            'kurir' => 'Kurir',
            'manajer' => 'Manajer Operasional',
            'admin' => 'Administrator'
        ];

        $currentRoleName = $roleNames[$userRole] ?? $userRole;

        return redirect()->route('dashboard')->with(
            'error',
            "Akses Ditolak: Akun Anda memiliki peran '{$currentRoleName}' dan tidak memiliki wewenang untuk membuka fitur tersebut."
        );
    }
}
