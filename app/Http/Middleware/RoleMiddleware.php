<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        $roles = array_map(fn($role) => strtolower(trim($role)), $roles);

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Akses ditolak. Anda tidak memiliki role yang sesuai.',
            ], 403);
        }

        abort(403, 'Akses ditolak.');
    }
}