@extends('layouts.app')
@section('title', 'Dashboard')
@section('actions')
    @can('patients.create')<a class="btn btn-primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus me-1"></i>Nouveau patient</a>@endcan
    @can('consultations.schedule')<a class="btn btn-outline-primary" href="{{ route('consultations.create') }}"><i class="bi bi-calendar-plus me-1"></i>Nouvelle consultation</a>@endcan
    @can('records.manage')<a class="btn btn-outline-primary" href="{{ route('records.create') }}"><i class="bi bi-folder-plus me-1"></i>Nouveau dossier</a>@endcan
    @can('users.manage')<a class="btn btn-outline-primary" href="{{ route('users.create') }}"><i class="bi bi-person-gear me-1"></i>Nouvel utilisateur</a>@endcan
@endsection
@section('content')
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
    @foreach ($stats as [$libelle, $valeur, $icone, $couleur])
        <div class="col"><div class="card stat"><span class="ico {{ $couleur }}"><i class="bi bi-{{ $icone }}"></i></span><div><strong>{{ $valeur }}</strong><span class="text-muted small">{{ $libelle }}</span></div></div></div>
    @endforeach
</div>
<div class="row g-3">
    <div class="col-xl-8"><div class="card h-100"><div class="card-header">Consultations par mois</div><div class="card-body"><div class="chart-box">
        <canvas data-chart="{{ json_encode(['type' => 'bar', 'label' => 'Consultations'] + $graphique) }}"></canvas>
    </div></div></div></div>
    <div class="col-xl-4"><div class="card h-100"><div class="card-header">Activités récentes</div><ul class="list-group list-group-flush">
        @forelse ($activites as $a)
            <li class="list-group-item"><div>{{ $a->description }}</div><small class="text-muted">{{ $a->user?->name ?? 'Système' }} · {{ $a->created_at->diffForHumans() }}</small></li>
        @empty <li class="list-group-item"><x-empty /></li> @endforelse
    </ul></div></div>
    @can('patients.view')
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Derniers patients enregistrés</div><div class="table-responsive"><table class="table table-hover">
        <tbody>
        @forelse ($patients as $p)
            <tr><td><a href="{{ route('patients.show', $p) }}">{{ $p->nom_complet }}</a></td><td class="text-muted">{{ $p->numero }}</td><td class="text-end text-muted">{{ $p->date_inscription->format('d/m/Y') }}</td></tr>
        @empty <tr><td><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div></div></div>
    @endcan
    @can('consultations.view')
    <div class="col-lg-6"><div class="card h-100"><div class="card-header">Dernières consultations</div><div class="table-responsive"><table class="table table-hover">
        <tbody>
        @forelse ($consultations as $c)
            <tr><td><a href="{{ route('consultations.show', $c) }}">{{ $c->patient->nom_complet }}</a><br><small class="text-muted">{{ $c->doctor->nom_complet }}</small></td><td class="text-muted">{{ $c->date_heure->format('d/m H:i') }}</td><td class="text-end"><x-badge :type="$c->statut" :label="\App\Models\Consultation::STATUTS[$c->statut]" /></td></tr>
        @empty <tr><td><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div></div></div>
    @endcan
</div>
@endsection
