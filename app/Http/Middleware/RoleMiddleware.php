<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        // Assuming $user->role is loaded and has a name property
        $userRole = strtolower($user->role->name ?? '');

        // If 'admin' is one of the allowed roles, allow it. Or if the user is admin, they usually have access to everything.
        // Let's strictly check if the user's role is in the allowed roles array
        $allowedRoles = array_map('strtolower', $roles);

        if (in_array($userRole, $allowedRoles) || $userRole === 'admin') {
            return $next($request);
        }

        // If not authorized
        abort(403, 'Akses Ditolak: Anda tidak memiliki izin (role) yang diperlukan untuk mengakses halaman ini.');
    }
}
