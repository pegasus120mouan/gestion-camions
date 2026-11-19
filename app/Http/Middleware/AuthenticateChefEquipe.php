<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\ChefEquipeSession;
use Closure;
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

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        return redirect()->guest(route('login'));
    }

    private function utilisateurConnecteAutorise(): bool
    {
        $user = Auth::user();
        if (! $user instanceof User) {
            return false;
        }

        $role = mb_strtolower(trim((string) ($user->role ?? '')));

        return in_array($role, ['commis', 'gestionnaire', 'admin', 'agent', 'driver'], true);
    }
}
