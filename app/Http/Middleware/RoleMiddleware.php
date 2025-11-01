<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // app/Http/Middleware/RoleMiddleware.php

public function handle(Request $request, Closure $next, string $role): Response {
    $user = $request->user();
    if (!$user || $user->role != $role) {
        abort(403, 'Tidak memiliki akses.');
    }
    return $next($request);
}
}
