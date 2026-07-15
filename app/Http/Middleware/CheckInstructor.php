<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckInstructor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifie si l'utilisateur est authentifié et s'il est instructeur ou administrateur
        if (Auth::check() && in_array(Auth::user()->Type, ['instructor', 'admin'], true)) {
            return $next($request);
        }

        // Rediriger les utilisateurs non autorisés
        if (!Auth::check()) {
            return redirect()->route('connexion')->with('error', 'Veuillez vous connecter.');
        }

        return redirect()->intended(auth()->user()->getRedirectRoute())->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
    }
}
