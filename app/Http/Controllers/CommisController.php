<?php

namespace App\Http\Controllers;

use App\Models\Commis;
use App\Models\User;
use App\Services\CamionsDatabaseResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class CommisController extends Controller
{
    private function fetchPonts(): array
    {
        $ponts = [];

        try {
            $mesPontsUrl = (string) config('services.external_auth.mes_ponts_url');
            $timeout = (int) config('services.external_auth.timeout', 10);
            $response = Http::acceptJson()->withoutVerifying()->timeout($timeout)->get($mesPontsUrl);

            if ($response->successful()) {
                $ponts = $response->json('ponts') ?? [];
            }
        } catch (\Throwable $e) {
            // Ignorer
        }

        return $this->enrichirGerantsDepuisUnipalm(is_array($ponts) ? $ponts : []);
    }

    /**
     * Remplace le libellé API du gérant par le nom de l'agent Unipalm (v2)
     * lié via pont_bascule.id_agent (ex. "Zongo Abdoulaye" au lieu de "PGF-DATA ZONGO ABDOULAYE").
     *
     * @param  list<array<string, mixed>>  $ponts
     * @return list<array<string, mixed>>
     */
    private function enrichirGerantsDepuisUnipalm(array $ponts): array
    {
        if ($ponts === []) {
            return $ponts;
        }

        $resolver = app(CamionsDatabaseResolver::class);
        $connection = $resolver->connection() ?? $resolver->connectionForAuth();
        if ($connection === null
            || ! Schema::connection($connection)->hasTable('pont_bascule')
            || ! Schema::connection($connection)->hasTable('agents')
        ) {
            return $ponts;
        }

        try {
            $pontRows = DB::connection($connection)
                ->table('pont_bascule')
                ->select(['id_pont', 'id_agent', 'gerant'])
                ->get()
                ->keyBy(fn ($row) => (int) ($row->id_pont ?? 0));

            $agentIds = $pontRows
                ->pluck('id_agent')
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->unique()
                ->values()
                ->all();

            $agentsById = [];
            if ($agentIds !== []) {
                $agentsById = DB::connection($connection)
                    ->table('agents')
                    ->whereIn('id_agent', $agentIds)
                    ->get(['id_agent', 'nom', 'prenom', 'numero_agent'])
                    ->keyBy(fn ($row) => (int) ($row->id_agent ?? 0))
                    ->all();
            }
        } catch (\Throwable $e) {
            return $ponts;
        }

        return array_map(function (array $pont) use ($pontRows, $agentsById) {
            $idPont = (int) ($pont['id_pont'] ?? 0);
            $row = $idPont > 0 ? $pontRows->get($idPont) : null;
            if (! $row) {
                return $pont;
            }

            $idAgent = (int) ($row->id_agent ?? 0);
            $pont['id_agent'] = $idAgent > 0 ? $idAgent : null;

            if ($idAgent > 0 && isset($agentsById[$idAgent])) {
                $agent = $agentsById[$idAgent];
                $nomComplet = trim((string) ($agent->nom ?? '') . ' ' . (string) ($agent->prenom ?? ''));
                if ($nomComplet !== '') {
                    $pont['gerant'] = $nomComplet;
                    $pont['gerant_numero'] = (string) ($agent->numero_agent ?? '');
                }
            } elseif (! empty($row->gerant)) {
                $pont['gerant'] = trim((string) $row->gerant);
            }

            return $pont;
        }, $ponts);
    }

    private function findPontById(array $ponts, int $idPont): ?array
    {
        foreach ($ponts as $pont) {
            if ((int) ($pont['id_pont'] ?? 0) === $idPont) {
                return $pont;
            }
        }

        return null;
    }

    private function normalizeLogin(string $login): string
    {
        return mb_strtolower(trim($login), 'UTF-8');
    }

    public function index(Request $request)
    {
        $query = Commis::query()->orderBy('nom')->orderBy('prenom');

        if ($request->filled('id_pont')) {
            $query->where('id_pont', (int) $request->input('id_pont'));
        }

        if ($request->filled('nom')) {
            $nom = trim((string) $request->input('nom'));
            $query->where('nom', 'like', "%{$nom}%");
        }

        if ($request->filled('prenom')) {
            $prenom = trim((string) $request->input('prenom'));
            $query->where('prenom', 'like', "%{$prenom}%");
        }

        if ($request->filled('contact')) {
            $contact = trim((string) $request->input('contact'));
            $query->where('contact', 'like', "%{$contact}%");
        }

        if ($request->filled('gerant')) {
            $gerant = trim((string) $request->input('gerant'));
            $query->where('gerant', 'like', "%{$gerant}%");
        }

        if ($request->filled('statut')) {
            $statut = trim((string) $request->input('statut'));
            if ($statut === Commis::STATUT_ACTIF) {
                $query->where(function ($sub) {
                    $sub->where('statut', Commis::STATUT_ACTIF)
                        ->orWhereNull('statut')
                        ->orWhere('statut', '');
                });
            } elseif ($statut === Commis::STATUT_DESACTIVE) {
                $query->where('statut', Commis::STATUT_DESACTIVE);
            }
        }

        // Compatibilité ancien paramètre q (recherche globale)
        if ($request->filled('q') && ! $request->filled('nom') && ! $request->filled('prenom')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nom', 'like', "%{$q}%")
                    ->orWhere('prenom', 'like', "%{$q}%")
                    ->orWhere('login', 'like', "%{$q}%")
                    ->orWhere('contact', 'like', "%{$q}%")
                    ->orWhere('nom_pont', 'like', "%{$q}%")
                    ->orWhere('code_pont', 'like', "%{$q}%")
                    ->orWhere('gerant', 'like', "%{$q}%");
            });
        }

        $ponts = $this->fetchPonts();
        $gerantsParPont = [];
        foreach ($ponts as $pont) {
            $gerantsParPont[(int) ($pont['id_pont'] ?? 0)] = $pont['gerant'] ?? '';
        }

        return view('commis.index', [
            'commis' => $query->paginate(20)->withQueryString(),
            'ponts' => $ponts,
            'gerantsParPont' => $gerantsParPont,
            'external_error' => null,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pont' => ['required', 'integer'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:150'],
            'contact' => ['nullable', 'string', 'max:50'],
            'login' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('commis', 'login'),
                Rule::unique('users', 'login'),
            ],
            'code_pin' => ['required', 'digits:4'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ], [
            'login.required' => 'Le login est obligatoire.',
            'login.unique' => 'Ce login est déjà utilisé.',
            'login.alpha_dash' => 'Le login ne peut contenir que des lettres, chiffres, tirets et underscores.',
        ]);

        $pont = $this->findPontById($this->fetchPonts(), (int) $validated['id_pont']);
        if (! $pont) {
            return back()->withInput()->withErrors(['id_pont' => 'Pont invalide ou indisponible.']);
        }

        $login = $this->normalizeLogin($validated['login']);
        $avatarPath = 'default.png';
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars/commis', 'public');
        }

        DB::transaction(function () use ($validated, $pont, $login, $avatarPath) {
            $user = User::create([
                'name' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'login' => $login,
                'contact' => $validated['contact'] ?? null,
                'password' => Hash::make($validated['password']),
                'code_pin' => $validated['code_pin'],
                'avatar' => $avatarPath,
                'role' => 'commis',
            ]);

            Commis::create([
                'id_pont' => (int) $validated['id_pont'],
                'nom_pont' => $pont['nom_pont'] ?? '',
                'code_pont' => $pont['code_pont'] ?? '',
                'gerant' => $pont['gerant'] ?? null,
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'contact' => $validated['contact'] ?? null,
                'login' => $login,
                'user_id' => $user->id,
                'code_pin' => $validated['code_pin'],
                'password' => $validated['password'],
                'avatar' => $avatarPath,
                'statut' => Commis::STATUT_ACTIF,
            ]);
        });

        return redirect()->route('commis.index')->with('success', 'Commis créé avec succès.');
    }

    public function toggleStatut(Commis $commi)
    {
        $commi->statut = $commi->isActif()
            ? Commis::STATUT_DESACTIVE
            : Commis::STATUT_ACTIF;
        $commi->save();

        $label = $commi->isActif() ? 'activé' : 'désactivé';

        return redirect()->route('commis.index')
            ->with('success', 'Commis « '.$commi->nom_complet.' » '.$label.'.');
    }

    public function update(Request $request, Commis $commi)
    {
        $validated = $request->validate([
            'id_pont' => ['required', 'integer'],
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:150'],
            'contact' => ['nullable', 'string', 'max:50'],
            'login' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('commis', 'login')->ignore($commi->id),
                Rule::unique('users', 'login')->ignore($commi->user_id),
            ],
            'code_pin' => ['nullable', 'digits:4'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ], [
            'login.required' => 'Le login est obligatoire.',
            'login.unique' => 'Ce login est déjà utilisé.',
            'login.alpha_dash' => 'Le login ne peut contenir que des lettres, chiffres, tirets et underscores.',
        ]);

        $pont = $this->findPontById($this->fetchPonts(), (int) $validated['id_pont']);
        if (! $pont) {
            return back()->withInput()->withErrors(['id_pont' => 'Pont invalide ou indisponible.']);
        }

        $login = $this->normalizeLogin($validated['login']);

        DB::transaction(function () use ($request, $validated, $pont, $commi, $login) {
            $commi->id_pont = (int) $validated['id_pont'];
            $commi->nom_pont = $pont['nom_pont'] ?? '';
            $commi->code_pont = $pont['code_pont'] ?? '';
            $commi->gerant = $pont['gerant'] ?? null;
            $commi->nom = $validated['nom'];
            $commi->prenom = $validated['prenom'];
            $commi->contact = $validated['contact'] ?? null;
            $commi->login = $login;

            if (! empty($validated['code_pin'])) {
                $commi->code_pin = $validated['code_pin'];
            }

            if (! empty($validated['password'])) {
                $commi->password = $validated['password'];
            }

            if ($request->hasFile('avatar')) {
                $commi->avatar = $request->file('avatar')->store('avatars/commis', 'public');
            }

            $user = $commi->user_id ? User::query()->find($commi->user_id) : null;
            if (! $user) {
                $user = User::query()
                    ->where('role', 'commis')
                    ->whereRaw('LOWER(TRIM(login)) = ?', [$login])
                    ->first();
            }

            if (! $user) {
                $user = User::create([
                    'name' => $validated['nom'],
                    'prenom' => $validated['prenom'],
                    'login' => $login,
                    'contact' => $validated['contact'] ?? null,
                    'password' => Hash::make($validated['password'] ?: 'changeme'),
                    'code_pin' => $validated['code_pin'] ?? '0000',
                    'avatar' => $commi->avatar,
                    'role' => 'commis',
                ]);
            } else {
                $user->name = $validated['nom'];
                $user->prenom = $validated['prenom'];
                $user->login = $login;
                $user->contact = $validated['contact'] ?? null;
                $user->role = 'commis';
                $user->avatar = $commi->avatar;
                if (! empty($validated['password'])) {
                    $user->password = Hash::make($validated['password']);
                }
                if (! empty($validated['code_pin'])) {
                    $user->code_pin = $validated['code_pin'];
                }
                $user->save();
            }

            $commi->user_id = $user->id;
            $commi->save();
        });

        return redirect()->route('commis.index')->with('success', 'Commis modifié avec succès.');
    }

    public function destroy(Commis $commi)
    {
        DB::transaction(function () use ($commi) {
            $userId = $commi->user_id;
            $commi->delete();
            if ($userId) {
                User::query()->where('id', $userId)->where('role', 'commis')->delete();
            }
        });

        return redirect()->route('commis.index')->with('success', 'Commis supprimé avec succès.');
    }
}
