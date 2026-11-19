@extends('layout.main')
@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1"><i class="bx bx-purchase-tag-alt text-primary me-2"></i>Prix unitaire stock</h4>
        <p class="text-muted mb-0">Tarifs par produit et par période, appliqués aux entrées de stock.</p>
      </div>
      <a href="{{ route('ponts.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bx bx-arrow-back me-1"></i>Liste des ponts
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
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

    <div class="card mb-4">
      <div class="card-header">
        <h5 class="mb-0"><i class="bx bx-plus-circle me-1"></i>Ajouter un prix unitaire</h5>
      </div>
      <div class="card-body">
        <form method="POST" action="{{ route('ponts.prix_unitaires.store') }}" class="row g-3 align-items-end">
          @csrf
          <div class="col-md-3">
            <label class="form-label">Produit <span class="text-danger">*</span></label>
            <select name="produit_id" class="form-select" required>
              <option value="">-- Sélectionner --</option>
              @foreach($produits as $produit)
                <option value="{{ $produit->id }}" @selected(old('produit_id') == $produit->id)>{{ $produit->nom }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">Prix (FCFA/kg) <span class="text-danger">*</span></label>
            <input type="number" name="prix" class="form-control" min="0" step="0.01" value="{{ old('prix') }}" placeholder="Ex: 150" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Début <span class="text-danger">*</span></label>
            <input type="date" name="date_debut" class="form-control" value="{{ old('date_debut', date('Y-m-d')) }}" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Fin</label>
            <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin') }}">
            <small class="text-muted">Vide = sans fin</small>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
              <i class="bx bx-save me-1"></i>Enregistrer
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Historique des prix</h5>
        <form method="GET" action="{{ route('ponts.prix_unitaires.index') }}" class="d-flex gap-2">
          <select name="produit_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Tous les produits</option>
            @foreach($produits as $produit)
              <option value="{{ $produit->id }}" @selected(($filtreProduitId ?? '') == $produit->id)>{{ $produit->nom }}</option>
            @endforeach
          </select>
        </form>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light">
            <tr>
              <th>Produit</th>
              <th class="text-end">Prix unitaire</th>
              <th>Période</th>
              <th>Statut</th>
              <th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($prixList as $item)
              @php
                $aujourdhui = now()->toDateString();
                $debut = optional($item->date_debut)->toDateString();
                $fin = optional($item->date_fin)->toDateString();
                $actif = $debut <= $aujourdhui && ($fin === null || $fin >= $aujourdhui);
              @endphp
              <tr>
                <td class="fw-semibold">{{ $item->produit->nom ?? $item->nom_produit ?? '—' }}</td>
                <td class="text-end fw-bold text-primary">{{ number_format((float) $item->prix, 0, ',', ' ') }} FCFA/kg</td>
                <td>
                  {{ optional($item->date_debut)->format('d/m/Y') }}
                  →
                  {{ $item->date_fin ? $item->date_fin->format('d/m/Y') : '∞' }}
                </td>
                <td>
                  @if($actif)
                    <span class="badge bg-label-success">Actif</span>
                  @elseif($debut > $aujourdhui)
                    <span class="badge bg-label-info">À venir</span>
                  @else
                    <span class="badge bg-label-secondary">Expiré</span>
                  @endif
                </td>
                <td class="text-end">
                  <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditPrix{{ $item->id }}">
                    <i class="bx bx-edit-alt"></i>
                  </button>
                  <form method="POST" action="{{ route('ponts.prix_unitaires.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Supprimer ce prix unitaire ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                      <i class="bx bx-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>

              <div class="modal fade" id="modalEditPrix{{ $item->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="POST" action="{{ route('ponts.prix_unitaires.update', $item) }}">
                      @csrf
                      @method('PUT')
                      <div class="modal-header">
                        <h5 class="modal-title">Modifier le prix</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label">Produit</label>
                          <select name="produit_id" class="form-select" required>
                            @foreach($produits as $produit)
                              <option value="{{ $produit->id }}" @selected($item->produit_id == $produit->id)>{{ $produit->nom }}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Prix (FCFA/kg)</label>
                          <input type="number" name="prix" class="form-control" min="0" step="0.01" value="{{ $item->prix }}" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Début</label>
                          <input type="date" name="date_debut" class="form-control" value="{{ optional($item->date_debut)->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-0">
                          <label class="form-label">Fin</label>
                          <input type="date" name="date_fin" class="form-control" value="{{ optional($item->date_fin)->format('Y-m-d') }}">
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Aucun prix unitaire configuré.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($prixList->hasPages())
        <div class="card-footer">{{ $prixList->links() }}</div>
      @endif
    </div>
  </div>
</div>
@endsection
