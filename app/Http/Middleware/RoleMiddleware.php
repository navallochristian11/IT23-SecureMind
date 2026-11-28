<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Role-based access control.
 * Usage in routes: ->middleware('role:admin') or ->middleware('role:admin,trainer')
 * Every blocked attempt is written to the security log so admins can spot privilege probing.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            if ($user) {
                ActivityLog::record(
                    'security',
                    'access.denied',
                    "Blocked {$user->roleLabel()} from opening /".ltrim($request->path(), '/'),
                    $user,
                    'warning',
                    ['required_roles' => $roles, 'method' => $request->method()],
                );
            }

            abort(403, 'You do not have permission to open this page.');
        }

        return $next($request);
    }
}
