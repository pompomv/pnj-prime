<?php

namespace App\Http\Middleware;

use App\Support\RolePermissions;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! RolePermissions::allows($user, $module)) {
            if ($request->expectsJson()) {
                abort(403, 'Hak akses modul ' . $module . ' dinonaktifkan untuk role Anda.');
            }

            return redirect()->route('dashboard')
                ->with('error', 'Akses ke modul "' . ucfirst($module) . '" tidak diizinkan untuk role Anda sesuai Pengaturan Hak Akses.');
        }

        return $next($request);
    }
}
