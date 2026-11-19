@extends('layout.main')
@section('content')
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
      <div>
        <h4 class="mb-1"><i class="bx bx-bell text-warning me-2"></i>Alertes</h4>
        <p class="text-muted mb-0">
          @if($pont)
            Points d'attention sur <strong>{{ $pont['nom'] }}</strong>
          @else
            Alertes du pont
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
      @if($alertes->isEmpty())
        <div class="card">
          <div class="card-body text-center py-5">
            <i class="bx bx-check-circle text-success" style="font-size: 3rem;"></i>
            <h5 class="mt-3 mb-1">Aucune alerte</h5>
            <p class="text-muted mb-0">Le stock et le solde de votre pont sont dans une situation normale.</p>
          </div>
        </div>
      @else
        <div class="row g-3">
          @foreach($alertes as $alerte)
            @php
              $niveau = $alerte->niveau ?? 'info';
              $map = [
                'danger' => ['border' => 'border-danger', 'bg' => 'bg-label-danger', 'text' => 'text-danger'],
                'warning' => ['border' => 'border-warning', 'bg' => 'bg-label-warning', 'text' => 'text-warning'],
                'info' => ['border' => 'border-info', 'bg' => 'bg-label-info', 'text' => 'text-info'],
              ];
              $style = $map[$niveau] ?? $map['info'];
            @endphp
            <div class="col-md-6">
              <div class="card h-100 {{ $style['border'] }}">
                <div class="card-body d-flex gap-3">
                  <div class="avatar {{ $style['bg'] }}" style="width: 42px; height: 42px; border-radius: 10px; display:flex; align-items:center; justify-content:center;">
                    <i class="bx {{ $alerte->icone ?? 'bx-bell' }} {{ $style['text'] }} fs-4"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 {{ $style['text'] }}">{{ $alerte->titre }}</h6>
                    <p class="mb-0 text-body">{{ $alerte->message }}</p>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    @endif
  </div>
</div>
@endsection
