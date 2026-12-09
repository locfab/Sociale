<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSuperUtilsateur
{
    /**
     * Seuls les super utilisateurs (users.type = 1) passent, les autres retournent a l'accueil.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isSuper()) {
            return redirect('/');
        }

        return $next($request);
    }
}
