@extends('layout.main')
@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="mb-0">Commis de pont</h4>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bx bx-plus me-1"></i> Ajouter un commis
      </button>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="card mb-4">
      <div class="card-body">
        <form method="GET" action="{{ route('commis.index') }}" class="row g-3 align-items-end">
          <div class="col-md-4 col-lg-3">
            <label class="form-label">Pont</label>
            <select name="id_pont" id="filtre_pont_commis" class="form-select js-select2-pont-filtre" data-placeholder="Tous les ponts">
              <option value="">Tous les ponts</option>
              @foreach($ponts as $pont)
                <option value="{{ $pont['id_pont'] ?? '' }}" @selected(request('id_pont') == ($pont['id_pont'] ?? ''))>
                  {{ $pont['nom_pont'] ?? '' }} ({{ $pont['code_pont'] ?? '' }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ request('nom') }}" placeholder="Nom" autocomplete="off" />
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ request('prenom') }}" placeholder="Prénom" autocomplete="off" />
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label">Gérant</label>
            <input type="text" name="gerant" class="form-control" value="{{ request('gerant') }}" placeholder="Gérant" autocomplete="off" />
          </div>
          <div class="col-md-4 col-lg-2">
            <label class="form-label">Contact</label>
            <input type="text" name="contact" class="form-control" value="{{ request('contact') }}" placeholder="Contact" autocomplete="off" />
          </div>
          <div class="col-md-4 col-lg-1">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
              <option value="">Tous</option>
              <option value="actif" @selected(request('statut') === 'actif')>Actif</option>
              <option value="desactive" @selected(request('statut') === 'desactive')>Désactivé</option>
            </select>
          </div>
          <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <i class="bx bx-search me-1"></i>Filtrer
            </button>
            <a href="{{ route('commis.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              <th>Avatar</th>
              <th>Nom</th>
              <th>Prénom</th>
              <th>Login</th>
              <th>Contact</th>
              <th>Pont</th>
              <th>Gérant</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            @forelse($commis as $c)
              <tr>
                <td>
                  <img src="{{ $c->avatar_url }}" alt="Avatar" class="rounded-circle" width="40" height="40" style="object-fit: cover;" />
                </td>
                <td><strong>{{ $c->nom }}</strong></td>
                <td>{{ $c->prenom }}</td>
                <td><code>{{ $c->login ?: '—' }}</code></td>
                <td>{{ $c->contact ?? '-' }}</td>
                <td>
                  <span class="fw-medium">{{ $c->nom_pont ?? '-' }}</span>
                  @if($c->code_pont)
                    <br><small class="text-muted">{{ $c->code_pont }}</small>
                  @endif
                </td>
                <td>{{ $c->gerant ?: ($gerantsParPont[$c->id_pont] ?? '-') }}</td>
                <td>
                  @if($c->isActif())
                    <span class="badge bg-success">Actif</span>
                  @else
                    <span class="badge bg-secondary">Désactivé</span>
                  @endif
                </td>
                <td>
                  <div class="d-flex gap-1">
                    <button type="button"
                            class="btn btn-sm {{ $c->isActif() ? 'btn-outline-warning' : 'btn-outline-success' }}"
                            data-bs-toggle="modal"
                            data-bs-target="#modalStatut{{ $c->id }}"
                            title="{{ $c->isActif() ? 'Désactiver' : 'Activer' }}">
                      <i class="bx {{ $c->isActif() ? 'bx-user-x' : 'bx-user-check' }}"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $c->id }}">
                      <i class="bx bx-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalDelete{{ $c->id }}">
                      <i class="bx bx-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center">Aucun commis enregistré</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="mt-3">
      {{ $commis->links() }}
    </div>
  </div>
</div>

<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ajouter un commis</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('commis.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          @include('commis._form', ['commi' => null])
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="bx bx-save me-1"></i> Enregistrer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

@foreach($commis as $c)
<div class="modal fade" id="modalEdit{{ $c->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modifier le commis</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="{{ route('commis.update', $c) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-body">
          @include('commis._form', ['commi' => $c, 'edit' => true])
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">
            <i class="bx bx-save me-1"></i> Enregistrer
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalStatut{{ $c->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header {{ $c->isActif() ? 'bg-warning' : 'bg-success' }} text-white border-0">
        <h5 class="modal-title text-white">
          <i class="bx {{ $c->isActif() ? 'bx-user-x' : 'bx-user-check' }} me-2"></i>
          {{ $c->isActif() ? 'Désactiver le compte' : 'Activer le compte' }}
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4">
        <div class="d-flex align-items-start gap-3">
          <img src="{{ $c->avatar_url }}" alt="" class="rounded-circle flex-shrink-0" width="48" height="48" style="object-fit: cover;">
          <div>
            <p class="mb-2">
              @if($c->isActif())
                Désactiver le commis <strong>{{ $c->nom_complet }}</strong> ?
              @else
                Réactiver le commis <strong>{{ $c->nom_complet }}</strong> ?
              @endif
            </p>
            <ul class="small text-muted mb-0 ps-3">
              <li>Login : <code>{{ $c->login ?: '—' }}</code></li>
              <li>Pont : {{ $c->nom_pont ?: '—' }}</li>
              @if($c->isActif())
                <li>Il ne pourra plus se connecter à son espace.</li>
              @else
                <li>Il pourra à nouveau se connecter à son espace.</li>
              @endif
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <form action="{{ route('commis.statut', $c) }}" method="POST" class="d-inline">
          @csrf
          @method('PATCH')
          <button type="submit" class="btn {{ $c->isActif() ? 'btn-warning' : 'btn-success' }}">
            <i class="bx {{ $c->isActif() ? 'bx-user-x' : 'bx-user-check' }} me-1"></i>
            {{ $c->isActif() ? 'Désactiver' : 'Activer' }}
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalDelete{{ $c->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-danger text-white border-0">
        <h5 class="modal-title text-white">
          <i class="bx bx-trash me-2"></i>Confirmer la suppression
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4">
        <div class="d-flex align-items-start gap-3">
          <img src="{{ $c->avatar_url }}" alt="" class="rounded-circle flex-shrink-0" width="48" height="48" style="object-fit: cover;">
          <div>
            <p class="mb-2">
              Supprimer définitivement le commis <strong>{{ $c->nom_complet }}</strong> ?
            </p>
            <ul class="small text-muted mb-0 ps-3">
              <li>Login : <code>{{ $c->login ?: '—' }}</code></li>
              <li>Pont : {{ $c->nom_pont ?: '—' }}</li>
              <li>Cette action est irréversible.</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
        <form action="{{ route('commis.destroy', $c) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">
            <i class="bx bx-trash me-1"></i>Supprimer
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endforeach

<script>
function togglePassword(inputId, iconId) {
  var input = document.getElementById(inputId);
  var icon = document.getElementById(iconId);
  if (!input || !icon) return;
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bx-hide');
    icon.classList.add('bx-show');
  } else {
    input.type = 'password';
    icon.classList.remove('bx-show');
    icon.classList.add('bx-hide');
  }
}
</script>
@endsection

@section('page-styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
  .select2-container--bootstrap-5 .select2-selection { min-height: 38px; }
  .select2-container { width: 100% !important; }
  .modal .select2-container { z-index: 1060; }
  .select2-container--open { z-index: 1070 !important; }
</style>
@endsection

@section('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
  var select2Lang = {
    noResults: function () { return 'Aucun pont trouvé'; },
    searching: function () { return 'Recherche…'; }
  };

  $('#filtre_pont_commis').select2({
    theme: 'bootstrap-5',
    width: '100%',
    placeholder: 'Tous les ponts',
    allowClear: true,
    language: select2Lang
  });

  function suffixFromPontSelect($select) {
    var id = $select.attr('id') || '';
    return id.indexOf('commis_pont_') === 0 ? id.replace('commis_pont_', '') : '';
  }

  function initSelect2PontModal($select, $modal) {
    if (!$select.length) {
      return;
    }
    if (!$select.hasClass('select2-hidden-accessible')) {
      $select.select2({
        theme: 'bootstrap-5',
        width: '100%',
        dropdownParent: $modal,
        placeholder: $select.data('placeholder') || 'Rechercher un pont…',
        allowClear: true,
        language: select2Lang
      });
    }

    $select.off('change.commisGerant select2:select.commisGerant select2:clear.commisGerant')
      .on('change.commisGerant select2:select.commisGerant select2:clear.commisGerant', function () {
        var suffix = suffixFromPontSelect($(this));
        if (suffix && typeof window.syncGerantCommis === 'function') {
          window.syncGerantCommis(suffix);
        }
      });

    var suffix = suffixFromPontSelect($select);
    if (suffix && typeof window.syncGerantCommis === 'function') {
      window.syncGerantCommis(suffix);
    }
  }

  $('.modal').on('shown.bs.modal', function () {
    var $modal = $(this);
    $modal.find('.js-select2-pont-commis').each(function () {
      initSelect2PontModal($(this), $modal);
    });
  });

  @if($errors->any())
    var createModal = document.getElementById('modalCreate');
    if (createModal) {
      bootstrap.Modal.getOrCreateInstance(createModal).show();
    }
  @endif
});
</script>
@endsection
