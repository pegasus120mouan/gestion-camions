<?php

namespace App\Services;

use App\Models\CaisseAgentMouvement;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CaisseAgentService
{
    public function getSolde(int $idAgent): float
    {
        if ($idAgent <= 0) {
            return 0.0;
        }

        $row = CaisseAgentMouvement::query()
            ->where('id_agent', $idAgent)
            ->selectRaw("COALESCE(SUM(CASE
                WHEN type = 'approvisionnement' THEN montant
                WHEN type = 'paiement' THEN -montant
                ELSE 0
            END), 0) AS solde")
            ->first();

        return (float) ($row->solde ?? 0);
    }

    /**
     * @return array{solde: float, total_approvisionnements: int, total_paiements: int, montant_appro: float, montant_paiements: float}
     */
    public function stats(int $idAgent): array
    {
        $row = CaisseAgentMouvement::query()
            ->where('id_agent', $idAgent)
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'approvisionnement' THEN 1 ELSE 0 END), 0) as total_appro,
                COALESCE(SUM(CASE WHEN type = 'paiement' THEN 1 ELSE 0 END), 0) as total_paiements,
                COALESCE(SUM(CASE WHEN type = 'approvisionnement' THEN montant ELSE 0 END), 0) as montant_appro,
                COALESCE(SUM(CASE WHEN type = 'paiement' THEN montant ELSE 0 END), 0) as montant_paiements
            ")
            ->first();

        return [
            'solde' => $this->getSolde($idAgent),
            'total_approvisionnements' => (int) ($row->total_appro ?? 0),
            'total_paiements' => (int) ($row->total_paiements ?? 0),
            'montant_appro' => (float) ($row->montant_appro ?? 0),
            'montant_paiements' => (float) ($row->montant_paiements ?? 0),
        ];
    }

    /**
     * @param  array{numero_agent?: string|null, nom_agent?: string|null}  $agentMeta
     */
    public function createApprovisionnement(
        int $idAgent,
        float $montant,
        string $source,
        ?User $user,
        ?string $motifs = null,
        array $agentMeta = [],
    ): CaisseAgentMouvement {
        if ($idAgent <= 0) {
            throw new InvalidArgumentException('Agent invalide.');
        }
        if ($montant <= 0) {
            throw new InvalidArgumentException('Le montant doit être supérieur à 0.');
        }

        return DB::transaction(function () use ($idAgent, $montant, $source, $user, $motifs, $agentMeta) {
            $solde = $this->getSolde($idAgent) + $montant;

            return CaisseAgentMouvement::create([
                'id_agent' => $idAgent,
                'numero_agent' => $agentMeta['numero_agent'] ?? null,
                'nom_agent' => $agentMeta['nom_agent'] ?? null,
                'type' => CaisseAgentMouvement::TYPE_APPROVISIONNEMENT,
                'montant' => $montant,
                'source' => $source !== '' ? $source : 'Manuel',
                'motifs' => $motifs ?: 'Approvisionnement de la caisse agent',
                'solde_apres' => $solde,
                'user_id' => $user?->id,
                'date_mouvement' => now(),
            ]);
        });
    }

    /**
     * @param  array{numero_agent?: string|null, nom_agent?: string|null}  $agentMeta
     */
    public function debiter(
        int $idAgent,
        float $montant,
        string $motifs,
        ?User $user = null,
        ?string $source = null,
        array $agentMeta = [],
    ): CaisseAgentMouvement {
        if ($idAgent <= 0) {
            throw new InvalidArgumentException('Agent invalide.');
        }
        if ($montant <= 0) {
            throw new InvalidArgumentException('Le montant à débiter doit être supérieur à 0.');
        }

        return DB::transaction(function () use ($idAgent, $montant, $motifs, $user, $source, $agentMeta) {
            $solde = $this->getSolde($idAgent);
            if ($montant > $solde + 0.0001) {
                throw new InvalidArgumentException(
                    'Solde de la caisse agent insuffisant. Disponible : '
                    .number_format($solde, 0, ',', ' ')
                    .' FCFA.'
                );
            }

            return CaisseAgentMouvement::create([
                'id_agent' => $idAgent,
                'numero_agent' => $agentMeta['numero_agent'] ?? null,
                'nom_agent' => $agentMeta['nom_agent'] ?? null,
                'type' => CaisseAgentMouvement::TYPE_PAIEMENT,
                'montant' => $montant,
                'source' => $source ?: 'Pont',
                'motifs' => $motifs,
                'solde_apres' => $solde - $montant,
                'user_id' => $user?->id,
                'date_mouvement' => now(),
            ]);
        });
    }

    /**
     * @return Collection<int, CaisseAgentMouvement>
     */
    public function derniersMouvements(int $idAgent, int $limit = 10): Collection
    {
        return CaisseAgentMouvement::query()
            ->with('user')
            ->where('id_agent', $idAgent)
            ->orderByDesc('date_mouvement')
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }
}
