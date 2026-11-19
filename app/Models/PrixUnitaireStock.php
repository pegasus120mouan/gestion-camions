<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrixUnitaireStock extends Model
{
    protected $table = 'prix_unitaires_stock';

    protected $fillable = [
        'produit_id',
        'nom_produit',
        'prix',
        'date_debut',
        'date_fin',
        'user_id',
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Tarif applicable pour un produit à une date donnée.
     *
     * @return array{prix: float, date_debut: string|null, date_fin: string|null, nom_produit: string|null}|null
     */
    public static function detailPourProduitADate(int $produitId, Carbon|string|null $date = null): ?array
    {
        if ($produitId <= 0) {
            return null;
        }

        $jour = $date instanceof Carbon
            ? $date->toDateString()
            : Carbon::parse($date ?: now())->toDateString();

        $row = static::query()
            ->where('produit_id', $produitId)
            ->whereDate('date_debut', '<=', $jour)
            ->where(function ($q) use ($jour) {
                $q->whereNull('date_fin')
                    ->orWhereDate('date_fin', '>=', $jour);
            })
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->first();

        if (! $row) {
            return null;
        }

        return [
            'prix' => (float) $row->prix,
            'date_debut' => optional($row->date_debut)->toDateString(),
            'date_fin' => optional($row->date_fin)->toDateString(),
            'nom_produit' => $row->nom_produit,
        ];
    }

    /**
     * Prix unitaire applicable pour un produit à une date donnée.
     */
    public static function prixPourProduitADate(int $produitId, Carbon|string|null $date = null): ?float
    {
        $detail = static::detailPourProduitADate($produitId, $date);

        return $detail['prix'] ?? null;
    }

    /**
     * @return array<int, float> produit_id => prix
     */
    public static function cartePrixPourDate(Carbon|string|null $date = null): array
    {
        $jour = $date instanceof Carbon
            ? $date->toDateString()
            : Carbon::parse($date ?: now())->toDateString();

        $rows = static::query()
            ->whereDate('date_debut', '<=', $jour)
            ->where(function ($q) use ($jour) {
                $q->whereNull('date_fin')
                    ->orWhereDate('date_fin', '>=', $jour);
            })
            ->orderByDesc('date_debut')
            ->orderByDesc('id')
            ->get(['produit_id', 'prix']);

        $map = [];
        foreach ($rows as $row) {
            $id = (int) $row->produit_id;
            if ($id > 0 && ! array_key_exists($id, $map)) {
                $map[$id] = (float) $row->prix;
            }
        }

        return $map;
    }
}
