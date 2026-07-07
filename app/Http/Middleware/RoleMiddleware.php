<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        $roles = array_map(fn($role) => strtolower(trim($role)), $roles);

        if (auth()->check() && in_array($userRole, $roles)) {
            return $next($request);
        }
        abort(403, 'Akses ditolak.');
    }
}