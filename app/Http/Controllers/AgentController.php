<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\PrixAgent;
use App\Models\Produit;
use App\Models\User;
use App\Services\CaisseAgentService;
use App\Services\ChefEquipeContext;
use App\Services\ChefEquipeSession;
use App\Services\MesAgentsService;
use App\Services\UsinesParProduitService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class AgentController extends Controller
{
    public function __construct(
        private UsinesParProduitService $usinesParProduitService,
        private MesAgentsService $mesAgentsService,
        private ChefEquipeContext $chefContext,
        private CaisseAgentService $caisseAgentService,
    ) {}

    /**
     * @param  Collection<int, PrixAgent>  $prixCollection
     * @param  Collection<int, Produit>  $produits
     * @return list<array{id: int|string, nom: string, prix: list<PrixAgent>}>
     */
    private function grouperPrixParProduit(Collection $prixCollection, Collection $produits): array
    {
        $groupes = $produits->map(fn (Produit $produit) => [
            'id' => $produit->id,
            'nom' => $produit->nom,
            'prix' => [],
        ])->all();

        $sansProduit = [
            'id' => 'sans',
            'nom' => 'Sans produit',
            'prix' => [],
        ];

        foreach ($prixCollection as $prix) {
            $place = false;

            if ($prix->produit_id) {
                foreach ($groupes as &$groupe) {
                    if ($groupe['id'] === $prix->produit_id) {
                        $groupe['prix'][] = $prix;
                        $place = true;
                        break;
                    }
                }
                unset($groupe);
            }

            if (!$place && $prix->nom_produit) {
                $nomPrix = mb_strtolower(trim((string) $prix->nom_produit), 'UTF-8');
                foreach ($groupes as &$groupe) {
                    if (mb_strtolower((string) $groupe['nom'], 'UTF-8') === $nomPrix) {
                        $groupe['prix'][] = $prix;
                        $place = true;
                        break;
                    }
                }
                unset($groupe);
            }

            if (!$place) {
                $sansProduit['prix'][] = $prix;
            }
        }

        usort($groupes, function ($a, $b) {
            $countA = count($a['prix']);
            $countB = count($b['prix']);
            if ($countA !== $countB) {
                return $countB <=> $countA;
            }

            return strcasecmp($a['nom'], $b['nom']);
        });

        if (count($sansProduit['prix']) > 0) {
            $groupes[] = $sansProduit;
        }

        return $groupes;
    }

    private function periodesSeChevauchent(?string $dateDebutA, ?string $dateFinA, ?string $dateDebutB, ?string $dateFinB): bool
    {
        $debutA = $dateDebutA ? Carbon::parse($dateDebutA)->startOfDay() : Carbon::create(1900, 1, 1);
        $finA = $dateFinA ? Carbon::parse($dateFinA)->endOfDay() : Carbon::create(2100, 12, 31)->endOfDay();
        $debutB = $dateDebutB ? Carbon::parse($dateDebutB)->startOfDay() : Carbon::create(1900, 1, 1);
        $finB = $dateFinB ? Carbon::parse($dateFinB)->endOfDay() : Carbon::create(2100, 12, 31)->endOfDay();

        return $debutA->lte($finB) && $debutB->lte($finA);
    }

    private function prixAgentEnConflit(
        int $idAgent,
        int $produitId,
        string $nomUsine,
        string $type,
        ?string $dateDebut,
        ?string $dateFin,
        ?int $excludePrixId = null
    ): ?PrixAgent {
        $query = PrixAgent::query()
            ->where('id_agent', $idAgent)
            ->where('produit_id', $produitId)
            ->where('nom_usine', $nomUsine)
            ->where('type', $type);

        if ($excludePrixId) {
            $query->where('id', '!=', $excludePrixId);
        }

        foreach ($query->get() as $existant) {
            if ($this->periodesSeChevauchent(
                $dateDebut,
                $dateFin,
                $existant->date_debut?->format('Y-m-d'),
                $existant->date_fin?->format('Y-m-d')
            )) {
                return $existant;
            }
        }

        return null;
    }

    private function formaterPeriodePrix(?PrixAgent $prix): string
    {
        if (!$prix) {
            return '';
        }

        $debut = $prix->date_debut ? $prix->date_debut->format('d/m/Y') : '…';
        $fin = $prix->date_fin ? $prix->date_fin->format('d/m/Y') : '…';

        return "{$debut} au {$fin}";
    }

    public function index(Request $request)
    {
        $token = $this->mesAgentsService->resolveToken($request);
        $chef = $this->chefContext->resolveChef($request);
        $page = max(1, (int) $request->query('page', 1));
        $search = trim((string) $request->query('search', ''));
        $idChef = (int) $request->query('id_chef', 0);
        $sousGroupe = strtolower(trim((string) $request->query('sous_groupe', '')));
        if (! in_array($sousGroupe, ['particulier', 'professionnel'], true)) {
            $sousGroupe = '';
        }
        $horsPgf = $request->boolean('hors_pgf');
        if ($horsPgf) {
            // Liste « Autres pisteurs » : agents API hors groupe PGF (tous chefs sauf PGF).
            $sousGroupe = '';
        }

        $result = $this->mesAgentsService->listAgents([
            // En mode hors_pgf, le token chef courant ne doit pas limiter la liste.
            'token' => $horsPgf ? '' : $token,
            'id_chef' => $idChef,
            'search' => $search,
            'sous_groupe' => $sousGroupe,
            'hors_pgf' => $horsPgf,
            'page' => $page,
        ]);

        $titre = match (true) {
            $horsPgf => 'Autres pisteurs (hors PGF)',
            $sousGroupe === 'particulier' => 'Pisteurs particuliers',
            $sousGroupe === 'professionnel' => 'Pisteurs professionnels',
            default => 'Liste des agents',
        };

        return view('agents.index', [
            'agents' => $result['agents'],
            'chefs' => $result['chefs'],
            'pagination' => $result['pagination'],
            'external_error' => $result['error'],
            'chefToken' => $token,
            'chefActif' => $chef,
            'sousGroupe' => $sousGroupe,
            'horsPgf' => $horsPgf,
            'titre' => $titre,
        ]);
    }

    public function apiIndex(Request $request)
    {
        $token = $this->mesAgentsService->resolveToken($request);
        $result = $this->mesAgentsService->listAgents([
            'token' => $token,
            'id_chef' => (int) $request->query('id_chef', 0),
            'search' => trim((string) $request->query('search', '')),
            'page' => max(1, (int) $request->query('page', 1)),
            'per_page' => max(1, min(100, (int) $request->query('per_page', 15))),
        ]);

        if ($result['error']) {
            return response()->json([
                'success' => false,
                'error' => $result['error'],
            ], 502);
        }

        return response()->json([
            'success' => true,
            'agents' => $result['agents'],
            'chefs' => $result['chefs'],
            'pagination' => $result['pagination'],
        ]);
    }

    public function show(Request $request, int $id_agent)
    {
        $agent = $this->mesAgentsService->findAgentById($id_agent);

        if (!$agent) {
            return redirect()
                ->route('agents.index', array_filter([
                    'hors_pgf' => $request->boolean('hors_pgf') ? 1 : null,
                ]))
                ->withErrors(['error' => 'Agent non trouvé.']);
        }

        $horsPgf = $request->boolean('hors_pgf')
            || $this->agentEstHorsPgf($agent);

        $produits = Produit::orderBy('nom')->get();
        $usinesParProduit = $this->usinesParProduitService->usinesParProduitPourSelect();

        $orderPrix = fn ($q) => $q->orderBy('nom_produit')->orderBy('nom_usine')->orderBy('date_debut');

        $prixTransporteur = $orderPrix(PrixAgent::where('id_agent', $id_agent)->where('type', 'transporteur'))->get();
        $prixPgf = $orderPrix(PrixAgent::where('id_agent', $id_agent)->where('type', 'pgf'))->get();
        $prixAutreCamionSeuls = $orderPrix(PrixAgent::where('id_agent', $id_agent)->where('type', 'autre_camion'))->get();
        // Ancien type "transporteur" = non-PGF → traité comme autre_camion
        $prixAutreCamion = $prixAutreCamionSeuls->merge($prixTransporteur)->values();

        // Uniquement 2 grilles : Autre Camion (non-PGF) et Camion PGF
        $codesTransporteurs = collect([
            (object) ['nom' => 'Autre Camion'],
            (object) ['nom' => 'Camion PGF'],
        ]);
        $typeParCodeNom = [
            'Autre Camion' => 'autre_camion',
            'Camion PGF' => 'pgf',
        ];

        $prixParTypeSlug = [
            'pgf' => $this->grouperPrixParProduit($prixPgf, $produits),
            'autre_camion' => $this->grouperPrixParProduit($prixAutreCamion, $produits),
        ];

        $prixCountsParType = [
            'pgf' => $prixPgf->count(),
            'autre_camion' => $prixAutreCamion->count(),
        ];

        $mesPonts = $this->mesAgentsService->pontsPourAgent(
            $id_agent,
            (string) ($agent['nom_complet'] ?? '')
        );

        return view('agents.show', [
            'agent' => $agent,
            'horsPgf' => $horsPgf,
            'mesPonts' => $mesPonts,
            'caisseStats' => $this->caisseAgentService->stats($id_agent),
            'caisseMouvements' => $this->caisseAgentService->derniersMouvements($id_agent, 50),
            'produits' => $produits,
            'usinesParProduit' => $usinesParProduit,
            'codesTransporteurs' => $codesTransporteurs,
            'typeParCodeNom' => $typeParCodeNom,
            'prixParTypeSlug' => $prixParTypeSlug,
            'prixCountsParType' => $prixCountsParType,
            'prixAll' => $prixPgf->merge($prixAutreCamion),
            'prixTransporteur' => $prixTransporteur,
            'prixPgf' => $prixPgf,
            'prixAutreCamion' => $prixAutreCamion,
        ]);
    }

    public function storeCaisseApprovisionnement(Request $request, int $id_agent, ChefEquipeSession $chefSession)
    {
        $agent = $this->mesAgentsService->findAgentById($id_agent);
        if (! $agent) {
            return redirect()
                ->route('agents.index')
                ->withErrors(['error' => 'Agent non trouvé.']);
        }

        $request->merge([
            'montant' => preg_replace('/\s+/u', '', (string) $request->input('montant', '')),
        ]);

        $validated = $request->validate([
            'montant' => ['required', 'numeric', 'min:1'],
            'source' => ['nullable', 'string', 'max:150'],
            'motifs' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->caisseAgentService->createApprovisionnement(
                $id_agent,
                (float) $validated['montant'],
                trim((string) ($validated['source'] ?? '')),
                $this->resolveCaisseUser($request, $chefSession),
                $validated['motifs'] ?? null,
                [
                    'numero_agent' => $agent['numero_agent'] ?? null,
                    'nom_agent' => $agent['nom_complet'] ?? null,
                ]
            );
        } catch (InvalidArgumentException $e) {
            return redirect()
                ->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('agents.show', ['id_agent' => $id_agent])
            ->with(
                'success',
                'Caisse provisionnée de '.number_format((float) $validated['montant'], 0, ',', ' ').' FCFA.'
            );
    }

    public function storePontApprovisionnement(Request $request, int $id_agent, ChefEquipeSession $chefSession)
    {
        $agent = $this->mesAgentsService->findAgentById($id_agent);
        if (! $agent) {
            return redirect()
                ->route('agents.index')
                ->withErrors(['error' => 'Agent non trouvé.']);
        }

        $request->merge([
            'montant' => preg_replace('/\s+/u', '', (string) $request->input('montant', '')),
        ]);

        $validated = $request->validate([
            'pont_id' => ['required', 'integer'],
            'montant' => ['required', 'numeric', 'min:1'],
            'date_approvisionnement' => ['required', 'date'],
            'mode_paiement' => ['nullable', 'string', 'max:50'],
            'nom_banque' => ['nullable', 'string', 'max:100'],
            'numero_cheque' => ['nullable', 'string', 'max:50'],
            'operateur' => ['nullable', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:100'],
        ]);

        $mesPonts = $this->mesAgentsService->pontsPourAgent(
            $id_agent,
            (string) ($agent['nom_complet'] ?? '')
        );
        $pont = collect($mesPonts)->first(
            fn (array $p) => (int) ($p['id'] ?? 0) === (int) $validated['pont_id']
        );

        if (! $pont) {
            return redirect()
                ->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => 'Ce pont n\'appartient pas à cet agent.'])
                ->withInput();
        }

        $montant = (float) $validated['montant'];
        $user = $this->resolveCaisseUser($request, $chefSession);
        $agentMeta = [
            'numero_agent' => $agent['numero_agent'] ?? null,
            'nom_agent' => $agent['nom_complet'] ?? null,
        ];

        try {
            DB::transaction(function () use ($id_agent, $validated, $montant, $pont, $user, $agentMeta) {
                $solde = $this->caisseAgentService->getSolde($id_agent);
                if ($montant > $solde + 0.0001) {
                    throw new InvalidArgumentException(
                        'Solde de la caisse agent insuffisant. Disponible : '
                        .number_format($solde, 0, ',', ' ')
                        .' FCFA.'
                    );
                }

                Approvisionnement::create([
                    'pont_id' => (int) $validated['pont_id'],
                    'nom_pont' => $pont['nom'] ?? null,
                    'code_pont' => $pont['code'] ?? null,
                    'montant' => $montant,
                    'date_approvisionnement' => $validated['date_approvisionnement'],
                    'mode_paiement' => $validated['mode_paiement'] ?? null,
                    'nom_banque' => $validated['nom_banque'] ?? null,
                    'numero_cheque' => $validated['numero_cheque'] ?? null,
                    'operateur' => $validated['operateur'] ?? null,
                    'reference' => $validated['reference'] ?? null,
                    'user_id' => $user?->id,
                    'id_agent' => $id_agent,
                    'numero_agent' => $agentMeta['numero_agent'] ?? null,
                    'nom_agent' => $agentMeta['nom_agent'] ?? null,
                    'statut' => 'en_attente',
                ]);
            });
        } catch (InvalidArgumentException $e) {
            return redirect()
                ->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => $e->getMessage()])
                ->withInput()
                ->with('open_pont_appro_modal', (int) $validated['pont_id']);
        }

        return redirect()
            ->route('agents.show', ['id_agent' => $id_agent])
            ->with(
                'success',
                sprintf(
                    'Pont %s approvisionné de %s FCFA. La caisse sera débitée quand le commis validera la réception.',
                    $pont['nom'] ?? '',
                    number_format($montant, 0, ',', ' ')
                )
            );
    }

    private function resolveCaisseUser(Request $request, ChefEquipeSession $chefSession): ?User
    {
        $user = $request->user();
        if ($user instanceof User) {
            return $user;
        }

        $chef = $chefSession->chef($request);
        if (! $chef) {
            return null;
        }

        $idChef = (int) ($chef['id_chef'] ?? 0);
        $login = trim((string) ($chef['login'] ?? ''));

        $userQuery = User::query();
        if ($idChef > 0) {
            $userQuery->where('id_chef', $idChef);
        }
        if ($login !== '') {
            $userQuery->when(
                $idChef > 0,
                fn ($q) => $q->orWhere('login', $login),
                fn ($q) => $q->where('login', $login),
            );
        }

        $existing = $userQuery->first();
        if ($existing) {
            return $existing;
        }

        if ($idChef <= 0 && $login === '') {
            return null;
        }

        $loginToUse = $login !== '' ? $login : 'chef-'.$idChef;
        if (User::query()->where('login', $loginToUse)->exists()) {
            $loginToUse = 'chef-'.$idChef.'-'.Str::lower(Str::random(4));
        }

        return User::create([
            'name' => (string) ($chef['nom'] ?? 'Chef'),
            'prenom' => $chef['prenoms'] ?? null,
            'login' => $loginToUse,
            'id_chef' => $idChef > 0 ? $idChef : null,
            'chef_equipe_token' => (string) ($chef['token'] ?? ''),
            'password' => Hash::make(Str::random(32)),
            'role' => 'agent',
        ]);
    }

    /**
     * @param  array<string, mixed>  $agent
     */
    private function agentEstHorsPgf(array $agent): bool
    {
        $login = strtolower(trim((string) ($agent['chef_equipe']['login'] ?? '')));
        $nomChef = trim((string) ($agent['chef_equipe']['nom_complet']
            ?? trim(($agent['chef_equipe']['nom'] ?? '').' '.($agent['chef_equipe']['prenoms'] ?? ''))));

        if ($login === 'pgf') {
            return false;
        }

        return $nomChef === '' || stripos($nomChef, 'PGF') === false;
    }

    public function storePrix(Request $request, int $id_agent)
    {
        $validated = $request->validate([
            'produit_id' => ['required', 'integer', 'exists:produits,id'],
            'id_usine' => ['required', 'string'],
            'nom_usine' => ['required', 'string'],
            'type' => ['required', 'in:pgf,autre_camion'],
            'prix' => ['required', 'numeric', 'min:0'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'toutes_usines' => ['nullable', 'in:0,1'],
        ]);

        $produit = Produit::findOrFail((int) $validated['produit_id']);
        $produitId = (int) $produit->id;
        $nomProduit = $produit->nom;

        $payloadBase = [
            'id_agent' => $id_agent,
            'produit_id' => $produitId,
            'nom_produit' => $nomProduit,
            'type' => $validated['type'],
            'prix' => $validated['prix'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'],
        ];

        if ($request->input('toutes_usines') === '1' || $validated['id_usine'] === 'all') {
            $usinesProduit = $this->usinesParProduitService->usinesPourProduitId($produitId);

            if ($usinesProduit === []) {
                return redirect()->route('agents.show', ['id_agent' => $id_agent])
                    ->withErrors(['error' => 'Aucune usine associée à ce produit (API ou locale).']);
            }

            $count = 0;
            $ignored = 0;
            foreach ($usinesProduit as $usine) {
                if ($this->prixAgentEnConflit(
                    $id_agent,
                    $produitId,
                    $usine['nom'],
                    $validated['type'],
                    $validated['date_debut'] ?? null,
                    $validated['date_fin'] ?? null
                )) {
                    $ignored++;
                    continue;
                }

                PrixAgent::create(array_merge($payloadBase, [
                    'id_usine' => $usine['id_usine'],
                    'nom_usine' => $usine['nom'],
                ]));
                $count++;
            }

            if ($count === 0) {
                return redirect()->route('agents.show', ['id_agent' => $id_agent])
                    ->withErrors(['error' => $ignored > 0
                        ? "Aucun prix ajouté : {$ignored} usine(s) ont déjà un prix sur une période qui chevauche."
                        : 'Aucune usine disponible pour ce produit.']);
            }

            $message = "Prix ajouté pour {$count} usine(s) du produit « {$nomProduit} ».";
            if ($ignored > 0) {
                $message .= " ({$ignored} usine(s) ignorée(s) — période en conflit.)";
            }

            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->with('success', $message);
        }

        $idUsine = $validated['id_usine'];
        if (!$this->usinesParProduitService->usineAppartientAuProduit(
            $produitId,
            $idUsine,
            $validated['nom_usine']
        )) {
            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => "L'usine sélectionnée n'est pas associée à ce produit."]);
        }

        $conflit = $this->prixAgentEnConflit(
            $id_agent,
            $produitId,
            $validated['nom_usine'],
            $validated['type'],
            $validated['date_debut'] ?? null,
            $validated['date_fin'] ?? null
        );

        if ($conflit) {
            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => 'Cette période chevauche un prix existant pour cette usine ('
                    . $this->formaterPeriodePrix($conflit) . ').']);
        }

        PrixAgent::create(array_merge($payloadBase, [
            'id_usine' => is_numeric($idUsine) ? (int) $idUsine : $idUsine,
            'nom_usine' => $validated['nom_usine'],
        ]));

        return redirect()->route('agents.show', ['id_agent' => $id_agent])
            ->with('success', 'Prix ajouté avec succès.');
    }

    public function updatePrix(Request $request, int $id_agent, int $prix_id)
    {
        $validated = $request->validate([
            'prix' => ['required', 'numeric', 'min:0'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $prix = PrixAgent::where('id', $prix_id)->where('id_agent', $id_agent)->first();

        if (!$prix) {
            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => 'Prix non trouvé.']);
        }

        $conflit = $this->prixAgentEnConflit(
            $id_agent,
            (int) $prix->produit_id,
            (string) $prix->nom_usine,
            (string) $prix->type,
            $validated['date_debut'] ?? null,
            $validated['date_fin'] ?? null,
            $prix->id
        );

        if ($conflit) {
            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->withErrors(['error' => 'Cette période chevauche un autre prix pour cette usine ('
                    . $this->formaterPeriodePrix($conflit) . ').']);
        }

        $prix->update($validated);

        return redirect()->route('agents.show', ['id_agent' => $id_agent])
            ->with('success', 'Prix modifié avec succès.');
    }

    public function deletePrix(int $id_agent, int $prix_id)
    {
        $prix = PrixAgent::where('id', $prix_id)->where('id_agent', $id_agent)->first();
        
        if ($prix) {
            $prix->delete();
            return redirect()->route('agents.show', ['id_agent' => $id_agent])
                ->with('success', 'Prix supprimé avec succès.');
        }

        return redirect()->route('agents.show', ['id_agent' => $id_agent])
            ->withErrors(['error' => 'Prix non trouvé.']);
    }
}
