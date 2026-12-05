<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\ChefEquipeSession;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateChefEquipe
{
    public function __construct(
        private ChefEquipeSession $chefSession,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->chefSession->check($request) || $this->utilisateurConnecteAutorise()) {
            return $next($request);
        }

        // Pages web (GET /commis, /utilisateurs/...) : toujours rediriger vers login.
        // Évite le 401 brut affiché par le navigateur / Apache.
        if ($this->doitRedirigerVersLogin($request)) {
            return redirect()->guest(route('login'));
        }

        throw new AuthenticationException('Non authentifié.', [], route('login'));
    }

    private function doitRedirigerVersLogin(Request $request): bool
    {
        // Les endpoints API restent en JSON 401.
        if ($request->is('api/*')) {
            return false;
        }

        // Navigation navigateur (y compris Accept: application/json sur une URL page).
        if ($request->isMethod('GET') || $request->isMethod('HEAD')) {
            return true;
        }

        // Formulaires HTML classiques.
        if (! $request->expectsJson()) {
            return true;
        }

        return false;
    }

    private function utilisateurConnecteAutorise(): bool
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return false;
        }

        $role = mb_strtolower(trim((string) ($user->role ?? '')));

        // Tout compte User authentifié localement est accepté.
        return $role !== '';
    }
}
