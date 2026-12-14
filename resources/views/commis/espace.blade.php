@extends('layout.main')
@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1"><i class="bx bx-home-circle text-primary me-2"></i>Mon espace</h4>
        <p class="text-muted mb-0">
          @if($commis)
            {{ $commis->nom_complet }}
            @if($commis->login)
              <span class="text-muted">· login {{ $commis->login }}</span>
            @endif
          @else
            Espace commis
          @endif
        </p>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    @if(!empty($error))
      <div class="alert alert-warning">{{ $error }}</div>
    @endif

    @if($pont)
      @php
        $stockPontKg = (float) ($stockPont ?? 0);
        $stocksParParc = $stockParParc ?? [];
        $peutEntrer = !empty($peutEntrerStock);
        $produitsListe = $produits ?? collect();
        $soldePont = (float) ($solde ?? 0);
        $prixUnitairesParProduit = $prixUnitairesParProduit ?? [];
        $prixUnitaireLookupUrl = $prixUnitaireLookupUrl ?? '';
      @endphp
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0 text-white"><i class="bx bx-map me-2"></i>Mon pont</h5>
            </div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label text-muted mb-1">Nom du pont</label>
                  <p class="fw-bold mb-0 fs-5">{{ $pont['nom'] ?: '—' }}</p>
                  @if(!empty($pont['code']))
                    <small class="text-muted">{{ $pont['code'] }}</small>
                  @endif
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted mb-1">Gérant</label>
                  <p class="fw-bold mb-0">
                    @if(!empty($pont['gerant']))
                      <span class="badge bg-label-primary">{{ $pont['gerant'] }}</span>
                    @else
                      —
                    @endif
                  </p>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted mb-1">Statut</label>
                  <p class="mb-0">
                    @if(!empty($gerable))
                      <span class="badge bg-label-success">Gérable</span>
                    @else
                      <span class="badge bg-label-secondary">Non gérable</span>
                    @endif
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card border-0 text-white h-100 shadow-sm" style="background-color: #28a745;">
            <div class="card-body text-center d-flex flex-column justify-content-center py-4">
              <div class="small opacity-75 text-uppercase mb-1">Stock général du pont</div>
              <div class="fw-bold display-6 mb-0" style="font-size: 2rem;">
                {{ number_format($stockPontKg, 0, ',', ' ') }}
              </div>
              <div class="small opacity-75 mt-1">kg</div>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card border-0 text-white h-100 shadow-sm" style="background-color: #0d6efd;">
            <div class="card-body text-center d-flex flex-column justify-content-center py-4">
              <div class="small opacity-75 text-uppercase mb-1">Solde du pont</div>
              <div class="fw-bold display-6 mb-0" style="font-size: 2rem;">
                {{ number_format($soldePont, 0, ',', ' ') }}
              </div>
              <div class="small opacity-75 mt-1">FCFA</div>
            </div>
          </div>
        </div>
      </div>

      @if(!$peutEntrer)
        <div class="alert alert-warning">
          <i class="bx bx-lock me-1"></i> Ce pont est fermé : les approvisionnements de stock sont suspendus.
        </div>
      @endif

      @php $tarifs = $tarifsProduits ?? []; @endphp
      @if(!empty($tarifs))
        <div class="row g-3 mb-4">
          @foreach($tarifs as $tarif)
            @php
              $periode = $tarif['prix_periode'] ?? null;
              $prixJour = (float) ($tarif['prix_jour'] ?? 0);
              $prixPeriodeVal = (float) ($periode['prix'] ?? 0);
              $debut = !empty($periode['date_debut']) ? \Carbon\Carbon::parse($periode['date_debut'])->format('d/m/Y') : null;
              $fin = !empty($periode['date_fin']) ? \Carbon\Carbon::parse($periode['date_fin'])->format('d/m/Y') : null;
            @endphp
            <div class="col-md-6">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                      <div class="text-muted small text-uppercase">Produit</div>
                      <div class="fw-bold">{{ $tarif['nom_produit'] }}</div>
                    </div>
                    <i class="bx bx-purchase-tag-alt text-primary fs-3"></i>
                  </div>
                  <div class="row g-2">
                    <div class="col-6">
                      <div class="border rounded p-2 h-100" style="background:#f8f7fa;">
                        <div class="small text-muted mb-1">Prix de la période</div>
                        <div class="fw-bold text-primary">
                          {{ number_format($prixPeriodeVal, 0, ',', ' ') }} FCFA/kg
                        </div>
                        <div class="small text-muted mt-1">
                          @if($debut)
                            {{ $debut }} → {{ $fin ?: '∞' }}
                          @else
                            Non défini
                          @endif
                        </div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="border rounded p-2 h-100" style="background:#f8f7fa;">
                        <div class="small text-muted mb-1">Prix du jour</div>
                        <div class="fw-bold text-danger">
                          {{ number_format($prixJour, 0, ',', ' ') }} FCFA/kg
                        </div>
                        <div class="small text-muted mt-1">{{ now()->format('d/m/Y') }}</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span><i class="bx bx-building-house me-1"></i>Parcs associés au pont</span>
          <span class="badge bg-label-primary">{{ $parcs->count() }}</span>
        </div>
        <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
          <table class="table table-hover mb-0 align-middle">
            <thead class="sticky-top bg-white">
              <tr>
                <th>Parc</th>
                <th>Code</th>
                <th>Responsable</th>
                <th class="text-end">Stock disponible</th>
                <th class="text-end">Prix période</th>
                <th class="text-end">Prix du jour</th>
                <th>Statut</th>
                <th class="text-end">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($parcs as $parc)
                @php
                  $infoStock = $stocksParParc[(int) $parc->id] ?? null;
                  $stockParc = (float) ($infoStock['disponible'] ?? 0);
                  $details = $infoStock['details'] ?? [];
                  $aStockOuvert = !empty($infoStock['stock_id']);
                  $peutApproParc = $peutEntrer && (! $aStockOuvert || !empty($infoStock['accepte_entrees']));
                  $periodeParc = $infoStock['prix_periode'] ?? null;
                  $prixJourParc = (float) ($infoStock['prix_jour'] ?? 0);
                  $prixPeriodeParc = (float) ($periodeParc['prix'] ?? 0);
                  $debutParc = !empty($periodeParc['date_debut']) ? \Carbon\Carbon::parse($periodeParc['date_debut'])->format('d/m/Y') : null;
                  $finParc = !empty($periodeParc['date_fin']) ? \Carbon\Carbon::parse($periodeParc['date_fin'])->format('d/m/Y') : null;
                @endphp
                <tr>
                  <td class="fw-semibold">{{ $parc->nom }}</td>
                  <td><code>{{ $parc->code ?: '—' }}</code></td>
                  <td>{{ $parc->responsable ?: '—' }}</td>
                  <td class="text-end">
                    <span class="fw-bold {{ $stockParc > 0 ? 'text-success' : 'text-muted' }}">
                      {{ number_format($stockParc, 0, ',', ' ') }} kg
                    </span>
                    @if(count($details) > 1)
                      <div class="small text-muted">
                        @foreach($details as $detail)
                          <div>{{ $detail['produit'] }} : {{ number_format((float) $detail['disponible'], 0, ',', ' ') }} kg</div>
                        @endforeach
                      </div>
                    @elseif(count($details) === 1 && !empty($details[0]['produit']))
                      <div class="small text-muted">{{ $details[0]['produit'] }}</div>
                    @endif
                  </td>
                  <td class="text-end">
                    @if($prixPeriodeParc > 0)
                      <span class="fw-semibold text-primary">{{ number_format($prixPeriodeParc, 0, ',', ' ') }}</span>
                      <div class="small text-muted">{{ $debutParc }} → {{ $finParc ?: '∞' }}</div>
                    @else
                      <span class="text-muted">0</span>
                    @endif
                  </td>
                  <td class="text-end">
                    <span class="fw-semibold text-danger">
                      {{ number_format($prixJourParc, 0, ',', ' ') }}
                    </span>
                    <div class="small text-muted">FCFA/kg</div>
                  </td>
                  <td>
                    @if($parc->isActif())
                      <span class="badge bg-label-success">Actif</span>
                    @else
                      <span class="badge bg-label-secondary">{{ $parc->statut ?: '—' }}</span>
                    @endif
                  </td>
                  <td class="text-end">
                    @if($peutApproParc)
                      <button type="button"
                              class="btn btn-sm btn-primary"
                              data-bs-toggle="modal"
                              data-bs-target="#modalApproParc{{ $parc->id }}">
                        <i class="bx bx-plus-circle me-1"></i>Entre Stock
                      </button>
                    @elseif($aStockOuvert && empty($infoStock['accepte_entrees']))
                      <button type="button" class="btn btn-sm btn-secondary" disabled title="Stock désactivé">
                        <i class="bx bx-lock me-1"></i>Bloqué
                      </button>
                    @else
                      <button type="button" class="btn btn-sm btn-secondary" disabled title="Pont fermé">
                        <i class="bx bx-lock me-1"></i>Fermé
                      </button>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">Aucun parc actif associé à ce pont.</td>
                </tr>
              @endforelse
            </tbody>
            @if($parcs->isNotEmpty())
              <tfoot>
                <tr class="table-light">
                  <td colspan="3" class="fw-bold text-end">Total pont</td>
                  <td class="text-end fw-bold text-success">{{ number_format($stockPontKg, 0, ',', ' ') }} kg</td>
                  <td colspan="4"></td>
                </tr>
              </tfoot>
            @endif
          </table>
        </div>
      </div>

      @foreach($parcs as $parc)
        @php
          $infoStock = $stocksParParc[(int) $parc->id] ?? null;
          $aStockOuvert = !empty($infoStock['stock_id']);
                  $prixDefautStock = (float) ($infoStock['prix_unitaire'] ?? 0);
                  $produitIdStock = (int) ($infoStock['produit_id'] ?? 0);
                  $prixPeriode = $produitIdStock > 0
                    ? ($prixUnitairesParProduit[$produitIdStock] ?? null)
                    : null;
                  $prixDefaut = $prixPeriode !== null ? (float) $prixPeriode : $prixDefautStock;
                @endphp
                <div class="modal fade" id="modalApproParc{{ $parc->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form method="POST" action="{{ route('commis.parc.approvisionner', $parc) }}">
                        @csrf
                        <div class="modal-header bg-primary text-white">
                          <h5 class="modal-title text-white">
                            <i class="bx bx-package me-2"></i>Entre Stock
                          </h5>
                          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <label class="form-label text-muted mb-1">Parc</label>
                            <p class="fw-bold mb-0">{{ $parc->nom }}</p>
                            @if($parc->code)
                              <small class="text-muted"><code>{{ $parc->code }}</code></small>
                            @endif
                          </div>

                          @if($aStockOuvert)
                            <div class="alert alert-info py-2">
                              Entrée sur le stock ouvert
                              @if(!empty($infoStock['nom_produit']))
                                — <strong>{{ $infoStock['nom_produit'] }}</strong>
                              @endif
                            </div>
                            <input type="hidden" class="js-appro-produit" data-parc="{{ $parc->id }}" value="{{ $produitIdStock }}">
                          @else
                            <div class="mb-3">
                              <label class="form-label">Produit <span class="text-danger">*</span></label>
                              <select name="produit_id" class="form-select js-appro-produit" data-parc="{{ $parc->id }}" required>
                                <option value="">-- Sélectionner un produit --</option>
                                @foreach($produitsListe as $produit)
                                  <option value="{{ $produit->id }}">{{ $produit->nom }}</option>
                                @endforeach
                              </select>
                              <small class="text-muted">Aucun stock ouvert : une ouverture sera créée.</small>
                            </div>
                          @endif

                          <div class="mb-3">
                            <label class="form-label">N° Ticket</label>
                            <input type="text" name="numero_ticket" class="form-control" placeholder="Ex: TCK-2026-001" value="{{ old('numero_ticket') }}" maxlength="100">
                          </div>
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Nom</label>
                              <input type="text" name="nom" class="form-control" placeholder="Nom" value="{{ old('nom') }}" maxlength="100">
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Prénom</label>
                              <input type="text" name="prenom" class="form-control" placeholder="Prénom" value="{{ old('prenom') }}" maxlength="150">
                            </div>
                          </div>
                          <div class="mb-3">
                            <label class="form-label">Contact</label>
                            <input type="text" name="contact" class="form-control" placeholder="Numéro de téléphone" value="{{ old('contact') }}" maxlength="50">
                          </div>

                          <div class="mb-3">
                            <label class="form-label">Poids Net (kg) <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" class="form-control js-appro-qte" data-parc="{{ $parc->id }}" min="0.01" step="0.01" placeholder="Ex: 5000" required>
                          </div>

                          <div class="mb-3">
                            <label class="form-label">Prix unitaire (FCFA/kg)</label>
                            <input type="number" name="prix_unitaire" class="form-control js-appro-prix" data-parc="{{ $parc->id }}" min="0" step="0.01" value="{{ $prixDefaut > 0 ? $prixDefaut : 0 }}" readonly style="background-color: #e9ecef;">
                            <small class="text-muted js-appro-prix-hint" data-parc="{{ $parc->id }}">
                              {{ $prixDefaut > 0 ? 'Tarif période/produit (non modifiable).' : 'Aucun tarif défini : 0 FCFA/kg.' }}
                            </small>
                          </div>

                  <div class="mb-3">
                    <label class="form-label">Montant total</label>
                    <div class="input-group">
                      <input type="text" class="form-control fw-bold js-appro-montant" data-parc="{{ $parc->id }}" style="background-color: #e9ecef;" readonly value="0">
                      <span class="input-group-text">FCFA</span>
                    </div>
                    <small class="text-muted">Solde pont :
                      <strong class="{{ $soldePont >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($soldePont, 0, ',', ' ') }} FCFA
                      </strong>
                    </small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label">Date <span class="text-danger">*</span></label>
                    <input type="date" name="date_entree" class="form-control js-appro-date" data-parc="{{ $parc->id }}" value="{{ date('Y-m-d') }}" required>
                  </div>

                  <div class="mb-0">
                    <label class="form-label">Commentaire</label>
                    <textarea name="commentaire" class="form-control" rows="2" maxlength="500" placeholder="Optionnel"></textarea>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                  <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>Enregistrer
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    @endif
  </div>
</div>

<script>
(function () {
  var prixMap = @json($prixUnitairesParProduit ?? []);
  var lookupUrl = @json($prixUnitaireLookupUrl ?? '');

  function majMontant(parcId) {
    var qteEl = document.querySelector('.js-appro-qte[data-parc="' + parcId + '"]');
    var prixEl = document.querySelector('.js-appro-prix[data-parc="' + parcId + '"]');
    var montantEl = document.querySelector('.js-appro-montant[data-parc="' + parcId + '"]');
    var qte = parseFloat((qteEl && qteEl.value) || '0') || 0;
    var prix = parseFloat((prixEl && prixEl.value) || '0') || 0;
    if (montantEl) {
      montantEl.value = Math.round(qte * prix).toLocaleString('fr-FR');
    }
  }

  function chargerPrix(parcId) {
    var produitEl = document.querySelector('.js-appro-produit[data-parc="' + parcId + '"]');
    var dateEl = document.querySelector('.js-appro-date[data-parc="' + parcId + '"]');
    var prixEl = document.querySelector('.js-appro-prix[data-parc="' + parcId + '"]');
    if (!produitEl || !prixEl) return;
    var produitId = produitEl.value;
    var date = dateEl ? dateEl.value : '';
    if (!produitId) return;

    function apply(prix) {
      var valeur = (prix !== null && prix !== undefined && !isNaN(prix)) ? Number(prix) : 0;
      prixEl.value = valeur;
      var hint = document.querySelector('.js-appro-prix-hint[data-parc="' + parcId + '"]');
      if (hint) {
        hint.textContent = valeur > 0
          ? 'Tarif période/produit (non modifiable).'
          : 'Aucun tarif défini : 0 FCFA/kg.';
      }
      majMontant(parcId);
    }

    if (lookupUrl) {
      fetch(lookupUrl + '?produit_id=' + encodeURIComponent(produitId) + '&date=' + encodeURIComponent(date || ''))
        .then(function (r) { return r.json(); })
        .then(function (data) { apply(data.prix); })
        .catch(function () { apply(prixMap[produitId] || null); });
      return;
    }
    apply(prixMap[produitId] || null);
  }

  document.querySelectorAll('.js-appro-qte, .js-appro-prix').forEach(function (el) {
    el.addEventListener('input', function () {
      majMontant(el.getAttribute('data-parc'));
    });
  });
  document.querySelectorAll('.js-appro-produit, .js-appro-date').forEach(function (el) {
    el.addEventListener('change', function () {
      chargerPrix(el.getAttribute('data-parc'));
    });
  });
})();
</script>
@endsection
