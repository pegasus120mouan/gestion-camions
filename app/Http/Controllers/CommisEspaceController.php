<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Commis;
use App\Models\DepensePont;
use App\Models\EntreeStock;
use App\Models\EtapeTransfertGroupe;
use App\Models\FicheSortie;
use App\Models\Parc;
use App\Models\PontEtat;
use App\Models\PrixUnitaireStock;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\TransfertPont;
use App\Models\User;
use App\Services\MesAgentsService;
use App\Services\TransfertGroupeService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CommisEspaceController extends Controller
{
    public function __construct(
        private MesAgentsService $mesAgentsService,
        private TransfertGroupeService $transfertGroupe,
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        if (! $user instanceof User || mb_strtolower((string) $user->role) !== 'commis') {
            return redirect()->route('dashboard');
        }

        $commis = $this->resolveCommis($user);
        if (! $commis) {
            return view('commis.espace', [
                'commis' => null,
                'pont' => null,
                'parcs' => collect(),
                'produits' => collect(),
                'solde' => 0.0,
                'gerable' => false,
                'peutEntrerStock' => false,
                'stockPont' => 0.0,
                'stockParParc' => [],
                'error' => 'Aucun pont n\'est associé à votre compte commis.',
            ]);
        }

        if ($redirect = $this->deconnecterSiDesactive($request, $commis)) {
            return $redirect;
        }

        $idPont = (int) $commis->id_pont;
        $parcs = Parc::query()
            ->where('id_pont', $idPont)
            ->where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        $solde = $this->mesAgentsService->calculerSoldePont($idPont);
        $gerable = (bool) PontEtat::query()->where('id_pont', $idPont)->value('gerable');
        $peutEntrerStock = $this->pontAccepteEntreesStock($idPont);

        $stocksOuverts = Stock::query()
            ->where('id_pont', $idPont)
            ->where('type', 'entree')
            ->where('statut', 'ouvert')
            ->get();

        $stockParParc = [];
        $stockPont = 0.0;
        $aujourdhui = now()->toDateString();
        foreach ($stocksOuverts as $stock) {
            $disponible = $this->transfertGroupe->calculerStockDisponible($stock);
            $parcId = (int) ($stock->parc_id ?? 0);
            if (! isset($stockParParc[$parcId])) {
                $stockParParc[$parcId] = [
                    'disponible' => 0.0,
                    'details' => [],
                    'stock_id' => null,
                    'accepte_entrees' => false,
                    'produit_id' => null,
                    'nom_produit' => null,
                    'prix_unitaire' => 0.0,
                    'prix_periode' => null,
                    'prix_jour' => 0.0,
                ];
            }
            $stockParParc[$parcId]['disponible'] += $disponible;
            $stockParParc[$parcId]['details'][] = [
                'produit' => (string) ($stock->nom_produit ?: 'Produit'),
                'disponible' => $disponible,
            ];
            if ($stockParParc[$parcId]['stock_id'] === null) {
                $produitId = $stock->produit_id ? (int) $stock->produit_id : 0;
                $periode = $produitId > 0
                    ? PrixUnitaireStock::detailPourProduitADate($produitId, $aujourdhui)
                    : null;
                $stockParParc[$parcId]['stock_id'] = (int) $stock->id;
                $stockParParc[$parcId]['accepte_entrees'] = $stock->accepteEntrees();
                $stockParParc[$parcId]['produit_id'] = $produitId > 0 ? $produitId : null;
                $stockParParc[$parcId]['nom_produit'] = $stock->nom_produit;
                $stockParParc[$parcId]['prix_unitaire'] = (float) ($stock->prix_unitaire ?? 0);
                $stockParParc[$parcId]['prix_periode'] = $periode;
                $stockParParc[$parcId]['prix_jour'] = (float) ($periode['prix'] ?? 0);
            }
            $stockPont += $disponible;
        }

        $tarifsProduits = [];
        foreach ($stockParParc as $info) {
            $produitId = (int) ($info['produit_id'] ?? 0);
            if ($produitId <= 0 || isset($tarifsProduits[$produitId])) {
                continue;
            }
            $tarifsProduits[$produitId] = [
                'produit_id' => $produitId,
                'nom_produit' => (string) ($info['nom_produit'] ?: 'Produit'),
                'prix_periode' => $info['prix_periode'],
                'prix_jour' => (float) ($info['prix_jour'] ?? 0),
            ];
        }

        return view('commis.espace', [
            'commis' => $commis,
            'pont' => [
                'id' => $idPont,
                'nom' => $commis->nom_pont,
                'code' => $commis->code_pont,
                'gerant' => $commis->gerant,
            ],
            'parcs' => $parcs,
            'produits' => Produit::query()->orderBy('nom')->get(['id', 'nom']),
            'prixUnitairesParProduit' => PrixUnitaireStock::cartePrixPourDate(now()),
            'prixUnitaireLookupUrl' => route('api.prix_unitaire_stock'),
            'tarifsProduits' => array_values($tarifsProduits),
            'solde' => $solde,
            'gerable' => $gerable,
            'peutEntrerStock' => $peutEntrerStock,
            'stockPont' => $stockPont,
            'stockParParc' => $stockParParc,
            'error' => null,
        ]);
    }

    public function historique(Request $request)
    {
        $user = Auth::user();
        if (! $user instanceof User || mb_strtolower((string) $user->role) !== 'commis') {
            return redirect()->route('dashboard');
        }

        $commis = $this->resolveCommis($user);
        if (! $commis) {
            return view('commis.historique', [
                'commis' => null,
                'pont' => null,
                'transactions' => collect(),
                'filtre' => 'tous',
                'error' => 'Aucun pont n\'est associé à votre compte commis.',
            ]);
        }

        if ($redirect = $this->deconnecterSiDesactive($request, $commis)) {
            return $redirect;
        }

        $idPont = (int) $commis->id_pont;
        $filtre = (string) $request->query('type', 'tous');
        if (! in_array($filtre, ['tous', 'entrees', 'sorties', 'transferts', 'finances'], true)) {
            $filtre = 'tous';
        }

        $transactions = $this->construireTransactions($idPont);
        if ($filtre !== 'tous') {
            $transactions = $transactions->filter(fn ($t) => ($t->categorie ?? '') === $filtre)->values();
        }

        return view('commis.historique', [
            'commis' => $commis,
            'pont' => [
                'id' => $idPont,
                'nom' => $commis->nom_pont,
                'code' => $commis->code_pont,
            ],
            'transactions' => $transactions,
            'filtre' => $filtre,
            'error' => null,
        ]);
    }

    public function alertes(Request $request)
    {
        $user = Auth::user();
        if (! $user instanceof User || mb_strtolower((string) $user->role) !== 'commis') {
            return redirect()->route('dashboard');
        }

        $commis = $this->resolveCommis($user);
        if (! $commis) {
            return view('commis.alertes', [
                'commis' => null,
                'pont' => null,
                'alertes' => collect(),
                'error' => 'Aucun pont n\'est associé à votre compte commis.',
            ]);
        }

        if ($redirect = $this->deconnecterSiDesactive($request, $commis)) {
            return $redirect;
        }

        $idPont = (int) $commis->id_pont;

        return view('commis.alertes', [
            'commis' => $commis,
            'pont' => [
                'id' => $idPont,
                'nom' => $commis->nom_pont,
                'code' => $commis->code_pont,
            ],
            'alertes' => $this->construireAlertes($idPont),
            'error' => null,
        ]);
    }

    public function approvisionner(Request $request, Parc $parc)
    {
        $user = Auth::user();
        if (! $user instanceof User || mb_strtolower((string) $user->role) !== 'commis') {
            abort(403);
        }

        $commis = $this->resolveCommis($user);
        if (! $commis) {
            return redirect()->route('commis.espace')
                ->withErrors(['error' => 'Aucun pont n\'est associé à votre compte.']);
        }

        if ($redirect = $this->deconnecterSiDesactive($request, $commis)) {
            return $redirect;
        }

        $idPont = (int) $commis->id_pont;
        if ((int) $parc->id_pont !== $idPont || $parc->statut !== 'actif') {
            return redirect()->route('commis.espace')
                ->withErrors(['error' => 'Ce parc ne fait pas partie de votre pont.']);
        }

        if (! $this->pontAccepteEntreesStock($idPont)) {
            return redirect()->route('commis.espace')
                ->withErrors(['error' => 'Ce pont est fermé. Les entrées de stock ne sont pas autorisées.']);
        }

        $stockOuvert = Stock::query()
            ->where('id_pont', $idPont)
            ->where('parc_id', $parc->id)
            ->where('type', 'entree')
            ->where('statut', 'ouvert')
            ->orderBy('id')
            ->first();

        if ($stockOuvert) {
            if (! $stockOuvert->accepteEntrees()) {
                return redirect()->route('commis.espace')
                    ->withErrors(['error' => 'Le stock de ce parc est désactivé. Contactez le gestionnaire.']);
            }

            $validated = $request->validate([
                'quantite' => ['required', 'numeric', 'min:0.01'],
                'prix_unitaire' => ['nullable', 'numeric', 'min:0'],
                'date_entree' => ['required', 'date'],
                'commentaire' => ['nullable', 'string', 'max:500'],
                'numero_ticket' => ['nullable', 'string', 'max:100'],
                'nom' => ['nullable', 'string', 'max:100'],
                'prenom' => ['nullable', 'string', 'max:150'],
                'contact' => ['nullable', 'string', 'max:50'],
            ]);

            $prixUnitaire = (float) (PrixUnitaireStock::prixPourProduitADate(
                (int) ($stockOuvert->produit_id ?? 0),
                $validated['date_entree']
            ) ?? 0);
            $quantite = (float) $validated['quantite'];

            EntreeStock::create([
                'stock_id' => $stockOuvert->id,
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'montant_total' => round($prixUnitaire * $quantite, 2),
                'date_entree' => $validated['date_entree'],
                'commentaire' => $validated['commentaire'] ?? ('Entrée stock commis — ' . ($commis->nom_complet ?: $user->login)),
                'numero_ticket' => $validated['numero_ticket'] ?? null,
                'nom' => $validated['nom'] ?? null,
                'prenom' => $validated['prenom'] ?? null,
                'contact' => $validated['contact'] ?? null,
            ]);

            return redirect()->route('commis.espace')
                ->with('success', 'Entrée stock enregistrée pour « ' . $parc->nom . ' » (+' . number_format($quantite, 0, ',', ' ') . ' kg).');
        }

        $validated = $request->validate([
            'produit_id' => ['required', 'exists:produits,id'],
            'quantite' => ['required', 'numeric', 'min:0.01'],
            'prix_unitaire' => ['nullable', 'numeric', 'min:0'],
            'date_entree' => ['required', 'date'],
            'commentaire' => ['nullable', 'string', 'max:500'],
            'numero_ticket' => ['nullable', 'string', 'max:100'],
            'nom' => ['nullable', 'string', 'max:100'],
            'prenom' => ['nullable', 'string', 'max:150'],
            'contact' => ['nullable', 'string', 'max:50'],
        ]);

        $produit = Produit::query()->find($validated['produit_id']);
        $prixUnitaire = (float) (PrixUnitaireStock::prixPourProduitADate(
            (int) $validated['produit_id'],
            $validated['date_entree']
        ) ?? 0);
        $quantite = (float) $validated['quantite'];
        $codePont = (string) ($commis->code_pont ?: 'PONT');

        Stock::create([
            'id_pont' => $idPont,
            'parc_id' => $parc->id,
            'nom_parc' => $parc->nom,
            'produit_id' => $produit?->id,
            'nom_produit' => $produit?->nom,
            'code_pont' => $codePont,
            'nom_pont' => (string) ($commis->nom_pont ?? ''),
            'type' => 'entree',
            'quantite' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'montant_total' => round($prixUnitaire * $quantite, 2),
            'date_mouvement' => $validated['date_entree'],
            'code_stock' => Stock::generateCodeStock($idPont, $codePont),
            'statut' => 'ouvert',
            'etat' => 'actif',
            'commentaire' => $validated['commentaire'] ?? ('Ouverture / approvisionnement commis — ' . ($commis->nom_complet ?: $user->login)),
            'numero_ticket' => $validated['numero_ticket'] ?? null,
            'nom' => $validated['nom'] ?? null,
            'prenom' => $validated['prenom'] ?? null,
            'contact' => $validated['contact'] ?? null,
        ]);

        return redirect()->route('commis.espace')
            ->with('success', 'Stock ouvert — entrée stock pour « ' . $parc->nom . ' » (+' . number_format($quantite, 0, ',', ' ') . ' kg).');
    }

    /**
     * @return Collection<int, object>
     */
    public function construireAlertes(int $idPont): Collection
    {
        $alertes = collect();
        $solde = $this->mesAgentsService->calculerSoldePont($idPont);

        if (! $this->pontAccepteEntreesStock($idPont)) {
            $alertes->push((object) [
                'niveau' => 'danger',
                'titre' => 'Pont fermé',
                'message' => 'Les entrées de stock sont suspendues sur ce pont.',
                'icone' => 'bx-lock',
            ]);
        }

        if ($solde < 0) {
            $alertes->push((object) [
                'niveau' => 'danger',
                'titre' => 'Solde négatif',
                'message' => 'Le solde du pont est de ' . number_format($solde, 0, ',', ' ') . ' FCFA.',
                'icone' => 'bx-error-circle',
            ]);
        } elseif ($solde < 50000) {
            $alertes->push((object) [
                'niveau' => 'warning',
                'titre' => 'Solde faible',
                'message' => 'Le solde du pont est bas : ' . number_format($solde, 0, ',', ' ') . ' FCFA.',
                'icone' => 'bx-wallet',
            ]);
        }

        $parcs = Parc::query()
            ->where('id_pont', $idPont)
            ->where('statut', 'actif')
            ->orderBy('nom')
            ->get();

        $stocksOuverts = Stock::query()
            ->where('id_pont', $idPont)
            ->where('type', 'entree')
            ->where('statut', 'ouvert')
            ->get()
            ->groupBy(fn ($s) => (int) ($s->parc_id ?? 0));

        foreach ($parcs as $parc) {
            $stocksParc = $stocksOuverts->get((int) $parc->id, collect());
            if ($stocksParc->isEmpty()) {
                $alertes->push((object) [
                    'niveau' => 'warning',
                    'titre' => 'Aucun stock ouvert',
                    'message' => 'Le parc « ' . $parc->nom . ' » n\'a pas de stock ouvert.',
                    'icone' => 'bx-package',
                ]);
                continue;
            }

            foreach ($stocksParc as $stock) {
                if ($stock->isInactif()) {
                    $alertes->push((object) [
                        'niveau' => 'warning',
                        'titre' => 'Stock désactivé',
                        'message' => 'Stock « ' . ($stock->code_stock ?: $stock->id) . ' » désactivé sur « ' . $parc->nom . ' ».',
                        'icone' => 'bx-pause-circle',
                    ]);
                }

                $dispo = $this->transfertGroupe->calculerStockDisponible($stock);
                if ($dispo <= 0) {
                    $alertes->push((object) [
                        'niveau' => 'danger',
                        'titre' => 'Stock épuisé',
                        'message' => 'Le parc « ' . $parc->nom . ' » (' . ($stock->nom_produit ?: 'produit') . ') est à 0 kg.',
                        'icone' => 'bx-error',
                    ]);
                } elseif ($dispo < 1000) {
                    $alertes->push((object) [
                        'niveau' => 'info',
                        'titre' => 'Stock bas',
                        'message' => 'Le parc « ' . $parc->nom . ' » n\'a plus que ' . number_format($dispo, 0, ',', ' ') . ' kg.',
                        'icone' => 'bx-info-circle',
                    ]);
                }
            }
        }

        return $alertes->values();
    }

    /**
     * @return Collection<int, object>
     */
    private function construireTransactions(int $idPont): Collection
    {
        $transactions = collect();
        $stocks = Stock::query()
            ->where('id_pont', $idPont)
            ->where('type', 'entree')
            ->orderByDesc('date_mouvement')
            ->get();
        $stockIds = $stocks->pluck('id')->all();

        $etapesParEntree = collect();
        if (! empty($stockIds)) {
            $entreeIds = EntreeStock::query()->whereIn('stock_id', $stockIds)->pluck('id');
            if ($entreeIds->isNotEmpty()) {
                $etapesParEntree = EtapeTransfertGroupe::query()
                    ->whereIn('entree_stock_id', $entreeIds)
                    ->with('ficheSortie')
                    ->get()
                    ->keyBy('entree_stock_id');
            }
        }

        foreach ($stocks as $stock) {
            $transactions->push((object) [
                'date' => $stock->date_mouvement,
                'categorie' => 'entrees',
                'sens' => 'entree',
                'type' => 'Ouverture stock',
                'badge' => 'bg-primary',
                'parc' => $stock->nom_parc,
                'produit' => $stock->nom_produit,
                'quantite' => (float) $stock->quantite,
                'montant' => (float) ($stock->montant_total ?? 0),
                'reference' => $stock->code_stock,
                'detail' => $stock->commentaire,
                'numero_ticket' => $stock->numero_ticket,
                'nom' => $stock->nom,
                'prenom' => $stock->prenom,
                'contact' => $stock->contact,
            ]);

            foreach ($stock->entreesStock()->orderByDesc('date_entree')->orderByDesc('id')->get() as $entree) {
                $qte = (float) $entree->quantite;
                $commentaire = (string) ($entree->commentaire ?? '');
                $etape = $etapesParEntree->get($entree->id);
                $isDebit = $qte < 0 || str_starts_with($commentaire, 'Débit');
                $isTransfert = ! $isDebit && ($etape !== null || str_starts_with($commentaire, 'Transfert groupé'));

                $transactions->push((object) [
                    'date' => $entree->date_entree,
                    'categorie' => $isDebit || $isTransfert ? 'transferts' : 'entrees',
                    'sens' => $isDebit ? 'sortie' : 'entree',
                    'type' => $isDebit
                        ? 'Débit transfert'
                        : ($isTransfert ? 'Transfert groupé reçu' : 'Entrée de stock'),
                    'badge' => $isDebit ? 'bg-danger' : ($isTransfert ? 'bg-warning text-dark' : 'bg-info'),
                    'parc' => $stock->nom_parc,
                    'produit' => $stock->nom_produit,
                    'quantite' => abs($qte),
                    'montant' => abs((float) ($entree->montant_total ?? 0)),
                    'reference' => $stock->code_stock,
                    'detail' => $commentaire !== ''
                        ? $commentaire
                        : ($etape?->ficheSortie?->numero_fiche ?: null),
                    'numero_ticket' => $entree->numero_ticket,
                    'nom' => $entree->nom,
                    'prenom' => $entree->prenom,
                    'contact' => $entree->contact,
                ]);
            }
        }

        $sortiesManuelles = Stock::query()
            ->where('id_pont', $idPont)
            ->where('type', 'sortie')
            ->orderByDesc('date_mouvement')
            ->get();
        foreach ($sortiesManuelles as $sortie) {
            $transactions->push((object) [
                'date' => $sortie->date_mouvement,
                'categorie' => 'sorties',
                'sens' => 'sortie',
                'type' => 'Sortie manuelle',
                'badge' => 'bg-danger',
                'parc' => $sortie->nom_parc,
                'produit' => $sortie->nom_produit,
                'quantite' => (float) $sortie->quantite,
                'montant' => (float) ($sortie->montant_total ?? 0),
                'reference' => $sortie->code_stock,
                'detail' => $sortie->commentaire,
            ]);
        }

        $fiches = FicheSortie::query()
            ->where('id_pont', $idPont)
            ->whereNotNull('date_dechargement')
            ->whereNotNull('poids_pont')
            ->orderByDesc('date_dechargement')
            ->get();
        foreach ($fiches as $fiche) {
            $transactions->push((object) [
                'date' => $fiche->date_dechargement,
                'categorie' => 'sorties',
                'sens' => 'sortie',
                'type' => 'Fiche déchargée',
                'badge' => 'bg-danger',
                'parc' => $fiche->nom_parc,
                'produit' => $fiche->nom_produit,
                'quantite' => (float) $fiche->poids_pont,
                'montant' => (float) ($fiche->montant_camion ?? 0),
                'reference' => $fiche->numero_fiche,
                'detail' => trim(implode(' · ', array_filter([
                    $fiche->matricule_vehicule,
                    $fiche->usine,
                    $fiche->nom_agent,
                ]))),
            ]);
        }

        if (! empty($stockIds)) {
            $fichesGroupees = FicheSortie::query()
                ->where('type_fiche', FicheSortie::TYPE_GROUPEE)
                ->whereIn('stock_id', $stockIds)
                ->whereNotNull('poids_pont')
                ->orderByDesc('date_chargement')
                ->get();
            foreach ($fichesGroupees as $fiche) {
                $transactions->push((object) [
                    'date' => $fiche->date_chargement,
                    'categorie' => 'transferts',
                    'sens' => 'sortie',
                    'type' => 'Chargement groupé',
                    'badge' => 'bg-warning text-dark',
                    'parc' => $fiche->nom_parc,
                    'produit' => $fiche->nom_produit,
                    'quantite' => (float) $fiche->poids_pont,
                    'montant' => 0,
                    'reference' => $fiche->numero_fiche,
                    'detail' => $fiche->matricule_vehicule,
                ]);
            }

            $etapesReprise = EtapeTransfertGroupe::query()
                ->whereIn('stock_source_id', $stockIds)
                ->where('type_etape', '!=', EtapeTransfertGroupe::TYPE_CHARGEMENT)
                ->with('ficheSortie')
                ->orderByDesc('date_etape')
                ->get();
            foreach ($etapesReprise as $etape) {
                $transactions->push((object) [
                    'date' => $etape->date_etape,
                    'categorie' => 'transferts',
                    'sens' => 'sortie',
                    'type' => $etape->type_etape === EtapeTransfertGroupe::TYPE_CLOTURE_USINE
                        ? 'Clôture usine'
                        : 'Reprise transfert',
                    'badge' => 'bg-warning text-dark',
                    'parc' => $etape->nom_parc_source ?? ($etape->ficheSortie?->nom_parc),
                    'produit' => $etape->ficheSortie?->nom_produit,
                    'quantite' => (float) $etape->poids,
                    'montant' => 0,
                    'reference' => $etape->ficheSortie?->numero_fiche,
                    'detail' => $etape->usine_destination
                        ?: ($etape->nom_pont_destination ?: $etape->matricule_vehicule),
                ]);
            }
        }

        $transfertsPont = TransfertPont::query()
            ->where(function ($q) use ($idPont) {
                $q->where('id_pont_source', $idPont)
                    ->orWhere('id_pont_destination', $idPont);
            })
            ->orderByDesc('date_transfert')
            ->get();
        foreach ($transfertsPont as $transfert) {
            $estSource = (int) $transfert->id_pont_source === $idPont;
            $transactions->push((object) [
                'date' => $transfert->date_transfert,
                'categorie' => 'transferts',
                'sens' => $estSource ? 'sortie' : 'entree',
                'type' => $estSource ? 'Transfert sortant' : 'Transfert entrant',
                'badge' => $estSource ? 'bg-danger' : 'bg-success',
                'parc' => $estSource ? $transfert->nom_parc_source : $transfert->nom_parc_destination,
                'produit' => $transfert->nom_produit,
                'quantite' => (float) ($estSource ? $transfert->poids_depart : ($transfert->poids_arrivee ?: $transfert->poids_depart)),
                'montant' => 0,
                'reference' => null,
                'detail' => $estSource
                    ? ('Vers ' . ($transfert->nom_pont_destination ?: 'pont'))
                    : ('Depuis ' . ($transfert->nom_pont_source ?: 'pont')),
            ]);
        }

        foreach (Approvisionnement::query()->where('pont_id', $idPont)->orderByDesc('date_approvisionnement')->get() as $appro) {
            $transactions->push((object) [
                'date' => $appro->date_approvisionnement ?? $appro->created_at,
                'categorie' => 'finances',
                'sens' => 'entree',
                'type' => 'Approvisionnement caisse',
                'badge' => 'bg-success',
                'parc' => null,
                'produit' => null,
                'quantite' => null,
                'montant' => (float) $appro->montant,
                'reference' => $appro->reference,
                'detail' => trim(implode(' · ', array_filter([
                    $appro->mode_paiement,
                    $appro->nom_banque,
                    $appro->operateur,
                ]))),
            ]);
        }

        foreach (DepensePont::query()->where('id_pont', $idPont)->orderByDesc('date_depense')->get() as $depense) {
            $transactions->push((object) [
                'date' => $depense->date_depense,
                'categorie' => 'finances',
                'sens' => 'sortie',
                'type' => 'Dépense pont',
                'badge' => 'bg-secondary',
                'parc' => null,
                'produit' => null,
                'quantite' => null,
                'montant' => (float) $depense->montant,
                'reference' => $depense->categorie,
                'detail' => $depense->libelle ?: $depense->description,
            ]);
        }

        return $transactions
            ->sortByDesc(function ($t) {
                try {
                    $date = $t->date ? Carbon::parse($t->date)->format('Y-m-d H:i:s') : '1970-01-01 00:00:00';
                } catch (\Throwable) {
                    $date = '1970-01-01 00:00:00';
                }

                return $date;
            })
            ->values();
    }

    private function resolveCommis(User $user): ?Commis
    {
        $login = mb_strtolower(trim((string) $user->login), 'UTF-8');

        return Commis::query()
            ->where(function ($q) use ($user, $login) {
                $q->where('user_id', $user->id);
                if ($login !== '') {
                    $q->orWhereRaw('LOWER(TRIM(login)) = ?', [$login]);
                }
            })
            ->first();
    }

    private function deconnecterSiDesactive(Request $request, ?Commis $commis)
    {
        if (! $commis || ! $commis->isDesactive()) {
            return null;
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['login' => 'Compte désactivé. Contactez le gestionnaire.']);
    }

    private function pontAccepteEntreesStock(int $idPont): bool
    {
        $etat = PontEtat::query()->where('id_pont', $idPont)->value('etat');
        if (! $etat) {
            return true;
        }

        return in_array($etat, ['actif', 'inactif'], true);
    }
}
