<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Pemakaian: ->middleware(['auth', 'role:admin'])
     * Urutan penting: 'auth' dulu (tamu dilempar ke /login), baru 'role'.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->role !== $role) {
            abort(403, 'Halaman ini khusus untuk ' . $role . '.');
        }

        return $next($request);
    }
}
