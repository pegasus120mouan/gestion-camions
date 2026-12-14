<?php

namespace App\Http\Controllers;

use App\Models\Commis;
use App\Models\User;
use App\Services\AccesPlateforme;
use App\Services\ChefEquipeAuthService;
use App\Services\ChefEquipeSession;
use App\Services\ParametresAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(ChefEquipeSession $chefSession)
    {
        if ($chefSession->check()) {
            return redirect()->route('dashboard');
        }

        $user = Auth::user();
        if ($user instanceof User && mb_strtolower((string) $user->role) === 'commis') {
            return redirect()->route('commis.espace');
        }

        return view('login');
    }

    public function login(
        Request $request,
        ChefEquipeAuthService $authService,
        ChefEquipeSession $chefSession,
        ParametresAccess $parametresAccess
    ) {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $acces = app(AccesPlateforme::class);

        if ($parametresAccess->attempt($credentials['login'], $credentials['password'])) {
            $this->connecterCommeChefPgf($request, $authService, $chefSession);
            $request->session()->regenerate();
            $parametresAccess->grant($request);
            $acces->memoriserProfil($request, 'superadmin');

            return redirect()->intended('/dashboard');
        }

        $gestionnaireOuAdmin = $this->attemptUserByRoles(
            $credentials['login'],
            $credentials['password'],
            ['gestionnaire', 'admin']
        );
        if ($gestionnaireOuAdmin) {
            $this->connecterCommeChefPgf($request, $authService, $chefSession);
            $request->session()->regenerate();
            Auth::login($gestionnaireOuAdmin, (bool) ($credentials['remember'] ?? false));
            $profil = mb_strtolower((string) $gestionnaireOuAdmin->role) === 'admin' ? 'admin' : 'gestionnaire';
            $acces->memoriserProfil($request, $profil);

            return redirect()->intended('/dashboard');
        }

        $commis = $this->attemptUserByRoles(
            $credentials['login'],
            $credentials['password'],
            ['commis']
        );
        if ($commis) {
            $profilCommis = Commis::query()
                ->where(function ($q) use ($commis) {
                    $q->where('user_id', $commis->id);
                    $login = mb_strtolower(trim((string) $commis->login), 'UTF-8');
                    if ($login !== '') {
                        $q->orWhereRaw('LOWER(TRIM(login)) = ?', [$login]);
                    }
                })
                ->first();

            if ($profilCommis && $profilCommis->isDesactive()) {
                return back()
                    ->withErrors(['login' => 'Compte désactivé. Contactez le gestionnaire.'])
                    ->onlyInput('login');
            }

            $request->session()->regenerate();
            Auth::login($commis, (bool) ($credentials['remember'] ?? false));
            $acces->memoriserProfil($request, 'commis');

            return redirect()->intended(route('commis.espace'));
        }

        $chef = $authService->attempt($credentials['login'], $credentials['password']);

        if (!$chef) {
            return back()
                ->withErrors(['login' => 'Identifiants invalides.'])
                ->onlyInput('login');
        }

        $chefSession->login($request, $chef);
        $request->session()->regenerate();
        $profil = $acces->estChefPgf($chef) ? 'pgf' : 'chef_equipe';
        $acces->memoriserProfil($request, $profil);

        return redirect()->intended('/dashboard');
    }

    /**
     * @param  list<string>  $roles
     */
    private function attemptUserByRoles(string $login, string $password, array $roles): ?User
    {
        $user = User::query()
            ->whereIn('role', $roles)
            ->whereRaw('LOWER(TRIM(login)) = ?', [mb_strtolower(trim($login))])
            ->first();

        if (! $user || $password === '' || ! Hash::check($password, (string) $user->password)) {
            return null;
        }

        return $user;
    }

    private function connecterCommeChefPgf(
        Request $request,
        ChefEquipeAuthService $authService,
        ChefEquipeSession $chefSession
    ): void {
        $chef = $authService->findByLogin((string) config('services.superadmin.chef_login', 'pgf'))
            ?? $authService->findByToken((string) config('services.superadmin.chef_token', ''));

        if ($chef) {
            $chefSession->login($request, $chef);
        } else {
            $chefSession->loginSansChef($request);
        }
    }

    public function logout(Request $request, ChefEquipeSession $chefSession)
    {
        app(AccesPlateforme::class)->oublierProfil($request);
        $chefSession->logout($request);
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
