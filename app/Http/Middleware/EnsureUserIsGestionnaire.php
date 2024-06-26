<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsGestionnaire
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->user()->role, [User::ROLE_ADMIN, User::ROLE_GESTIONNAIRE])) {
            return response('Unauthorized', 403);
        }

        return $next($request);
    }
}
