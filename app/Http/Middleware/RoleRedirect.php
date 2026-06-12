<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleRedirect
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $role = Auth::user()->role;
            $path = $request->path();

            // Jika user sudah di dashboard yang sesuai, lanjutkan
            if (
                ($role === 'superadmin' && str_starts_with($path, 'dashboard/superadmin')) ||
                ($role === 'admin' && str_starts_with($path, 'dashboard/admin')) ||
                ($role === 'pimpinan' && str_starts_with($path, 'dashboard/pimpinan')) ||
                ($role === 'user' && str_starts_with($path, 'dashboard/user'))
            ) {
                return $next($request);
            }

            // Redirect berdasarkan role
            switch ($role) {
                case 'superadmin':
                    return redirect()->route('dashboard.superadmin');
                case 'admin':
                    return redirect()->route('dashboard.admin');
                case 'pimpinan':
                    return redirect()->route('dashboard.pimpinan');
                case 'user':
                    return redirect()->route('dashboard.user');
            }
        }

        return $next($request);
    }
}
