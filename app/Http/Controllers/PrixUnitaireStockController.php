<?php

namespace App\Http\Controllers;

use App\Models\PrixUnitaireStock;
use App\Models\Produit;
use App\Services\AccesPlateforme;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PrixUnitaireStockController extends Controller
{
    public function __construct(
        private AccesPlateforme $acces,
    ) {}

    public function index(Request $request)
    {
        $this->autoriser();

        $produits = Produit::query()->orderBy('nom')->get(['id', 'nom']);
        $prixList = PrixUnitaireStock::query()
            ->with('produit:id,nom')
            ->when($request->filled('produit_id'), fn ($q) => $q->where('produit_id', (int) $request->input('produit_id')))
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();

        return view('ponts.prix_unitaires', [
            'produits' => $produits,
            'prixList' => $prixList,
            'filtreProduitId' => $request->input('produit_id'),
        ]);
    }

    public function store(Request $request)
    {
        $this->autoriser();

        $validated = $request->validate([
            'produit_id' => ['required', 'exists:produits,id'],
            'prix' => ['required', 'numeric', 'min:0'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $produit = Produit::query()->findOrFail($validated['produit_id']);
        $this->assurerPasDeChevauchement(
            (int) $validated['produit_id'],
            $validated['date_debut'],
            $validated['date_fin'] ?? null
        );

        PrixUnitaireStock::create([
            'produit_id' => (int) $validated['produit_id'],
            'nom_produit' => $produit->nom,
            'prix' => (float) $validated['prix'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('ponts.prix_unitaires.index')
            ->with('success', 'Prix unitaire enregistré pour « ' . $produit->nom . ' ».');
    }

    public function update(Request $request, PrixUnitaireStock $prix)
    {
        $this->autoriser();

        $validated = $request->validate([
            'produit_id' => ['required', 'exists:produits,id'],
            'prix' => ['required', 'numeric', 'min:0'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        $produit = Produit::query()->findOrFail($validated['produit_id']);
        $this->assurerPasDeChevauchement(
            (int) $validated['produit_id'],
            $validated['date_debut'],
            $validated['date_fin'] ?? null,
            (int) $prix->id
        );

        $prix->update([
            'produit_id' => (int) $validated['produit_id'],
            'nom_produit' => $produit->nom,
            'prix' => (float) $validated['prix'],
            'date_debut' => $validated['date_debut'],
            'date_fin' => $validated['date_fin'] ?? null,
        ]);

        return redirect()->route('ponts.prix_unitaires.index')
            ->with('success', 'Prix unitaire mis à jour.');
    }

    public function destroy(PrixUnitaireStock $prix)
    {
        $this->autoriser();
        $prix->delete();

        return redirect()->route('ponts.prix_unitaires.index')
            ->with('success', 'Prix unitaire supprimé.');
    }

    /**
     * API légère pour préremplir le prix à l'entrée de stock.
     */
    public function lookup(Request $request)
    {
        $produitId = (int) $request->query('produit_id', 0);
        $date = $request->query('date', now()->toDateString());

        $prix = PrixUnitaireStock::prixPourProduitADate($produitId, $date);

        return response()->json([
            'produit_id' => $produitId,
            'date' => $date,
            'prix' => $prix,
        ]);
    }

    private function autoriser(): void
    {
        if (! $this->acces->peut('ponts.prix', 'ponts.gerer')) {
            abort(403, 'Accès non autorisé.');
        }
    }

    private function assurerPasDeChevauchement(
        int $produitId,
        string $dateDebut,
        ?string $dateFin,
        ?int $ignoreId = null
    ): void {
        $debut = Carbon::parse($dateDebut)->toDateString();
        $fin = $dateFin ? Carbon::parse($dateFin)->toDateString() : null;

        $chevauche = PrixUnitaireStock::query()
            ->where('produit_id', $produitId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where(function ($q) use ($debut, $fin) {
                // [debut, fin|∞] chevauche [debutExistant, finExistante|∞]
                $q->whereDate('date_debut', '<=', $fin ?: '9999-12-31')
                    ->where(function ($q2) use ($debut) {
                        $q2->whereNull('date_fin')
                            ->orWhereDate('date_fin', '>=', $debut);
                    });
            })
            ->exists();

        if ($chevauche) {
            throw ValidationException::withMessages([
                'date_debut' => 'Une période de prix existe déjà pour ce produit sur ces dates.',
            ]);
        }
    }
}
