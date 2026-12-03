<?php

namespace App\Http\Middleware;

use App\Models\UserRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = session('user_role');

        if (!$role) {
            $ur   = UserRole::with('role')->where('user_id', Auth::id())->first();
            $role = $ur?->role?->nama_role;
            session([
                'user_role_id' => $ur?->role_id,
                'user_role'    => $role,
            ]);
        }

        if ($role && in_array($role, $roles, true)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak. Role Anda tidak memiliki izin untuk halaman ini.');
    }
}
