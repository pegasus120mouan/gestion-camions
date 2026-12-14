@extends('layout.main')
@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1"><i class="bx bx-history text-success me-2"></i>Historique</h4>
        <p class="text-muted mb-0">
          @if($pont)
            Transactions du pont <strong>{{ $pont['nom'] }}</strong>
            @if(!empty($pont['code']))
              <span class="text-muted">({{ $pont['code'] }})</span>
            @endif
          @else
            Historique des mouvements
          @endif
        </p>
      </div>
      <a href="{{ route('commis.espace') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bx bx-arrow-back me-1"></i>Mon espace
      </a>
    </div>

    @if(!empty($error))
      <div class="alert alert-warning">{{ $error }}</div>
    @endif

    @if($pont)
      @php
        $filtreCourant = $filtre ?? 'tous';
        $onglets = [
          'tous' => 'Tous',
          'entrees' => 'Entrées stock',
          'sorties' => 'Sorties stock',
          'transferts' => 'Transferts',
          'finances' => 'Finances',
        ];
      @endphp

      <div class="mb-3 d-flex flex-wrap gap-2">
        @foreach($onglets as $key => $label)
          <a href="{{ route('commis.historique', ['type' => $key]) }}"
             class="btn btn-sm {{ $filtreCourant === $key ? 'btn-primary' : 'btn-outline-primary' }}">
            {{ $label }}
          </a>
        @endforeach
        <span class="badge bg-label-secondary align-self-center ms-auto">{{ $transactions->count() }} transaction(s)</span>
      </div>

      <div class="card">
        <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
          <table class="table table-hover mb-0 align-middle">
            <thead class="sticky-top bg-white">
              <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Parc</th>
                <th>Produit</th>
                <th>N° Ticket</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Contact</th>
                <th class="text-end">Quantité</th>
                <th class="text-end">Montant</th>
                <th>Réf. / Détail</th>
              </tr>
            </thead>
            <tbody>
              @forelse($transactions as $tx)
                @php
                  $sens = $tx->sens ?? 'entree';
                  $qte = $tx->quantite;
                  $montant = (float) ($tx->montant ?? 0);
                @endphp
                <tr>
                  <td class="text-nowrap">
                    {{ $tx->date ? \Carbon\Carbon::parse($tx->date)->format('d/m/Y') : '—' }}
                  </td>
                  <td>
                    <span class="badge {{ $tx->badge ?? 'bg-secondary' }}">{{ $tx->type }}</span>
                  </td>
                  <td>{{ $tx->parc ?: '—' }}</td>
                  <td>{{ $tx->produit ?: '—' }}</td>
                  <td>{{ !empty($tx->numero_ticket) ? $tx->numero_ticket : '—' }}</td>
                  <td>{{ !empty($tx->nom) ? $tx->nom : '—' }}</td>
                  <td>{{ !empty($tx->prenom) ? $tx->prenom : '—' }}</td>
                  <td>{{ !empty($tx->contact) ? $tx->contact : '—' }}</td>
                  <td class="text-end fw-semibold {{ $sens === 'sortie' ? 'text-danger' : 'text-success' }}">
                    @if($qte === null)
                      —
                    @else
                      {{ $sens === 'sortie' ? '−' : '+' }}{{ number_format((float) $qte, 0, ',', ' ') }} kg
                    @endif
                  </td>
                  <td class="text-end {{ $montant > 0 ? ($sens === 'sortie' ? 'text-danger' : 'text-success') : 'text-muted' }}">
                    @if($montant > 0)
                      {{ $sens === 'sortie' ? '−' : '+' }}{{ number_format($montant, 0, ',', ' ') }} FCFA
                    @else
                      —
                    @endif
                  </td>
                  <td>
                    @if(!empty($tx->reference))
                      <code class="small">{{ $tx->reference }}</code>
                    @endif
                    @if(!empty($tx->detail))
                      <div class="small text-muted">{{ $tx->detail }}</div>
                    @endif
                    @if(empty($tx->reference) && empty($tx->detail))
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="11" class="text-center text-muted py-5">Aucune transaction pour ce filtre.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif
  </div>
</div>
@endsection
