<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;

class Authenticate extends Middleware
{
    /**
     * Redirige si l'utilisateur n'est pas authentifié.
     */
    protected function redirectTo($request)
    {
        // Pour les requêtes API, on ne redirige pas, on renvoie 401
        if ($request->expectsJson()) {
            return null;
        }

        // Sinon, redirection classique pour les routes web
        return route('login');
    }
}
