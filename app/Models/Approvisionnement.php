<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Approvisionnement extends Model
{
    protected $fillable = [
        'pont_id',
        'nom_pont',
        'code_pont',
        'montant',
        'date_approvisionnement',
        'mode_paiement',
        'nom_banque',
        'numero_cheque',
        'operateur',
        'reference',
        'user_id',
        'id_agent',
        'numero_agent',
        'nom_agent',
        'statut',
        'valide_at',
        'caisse_mouvement_id',
    ];

    protected $casts = [
        'date_approvisionnement' => 'date',
        'montant' => 'decimal:2',
        'valide_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
