@extends('layouts.app')
@section('title', 'Rapports et statistiques')
@section('actions')<button class="btn btn-primary" data-print><i class="bi bi-printer me-1"></i>Imprimer le rapport</button>@endsection
@section('content')
<form class="card mb-3 no-print"><div class="card-body row g-2 align-items-end">
    <div class="col-md-4"><label class="form-label">Du</label><input type="date" class="form-control" name="debut" value="{{ $debut->format('Y-m-d') }}"></div>
    <div class="col-md-4"><label class="form-label">Au</label><input type="date" class="form-control" name="fin" value="{{ $fin->format('Y-m-d') }}"></div>
    <div class="col-md-4"><button class="btn btn-primary w-100">Actualiser</button></div>
</div></form>
<p><strong>{{ $etablissement['etablissement'] }}</strong> — période du {{ $debut->format('d/m/Y') }} au {{ $fin->format('d/m/Y') }}</p>
<div class="row g-3 mb-3">
    @foreach ($generales as $k => $v)<div class="col-6 col-lg-3"><div class="card stat"><div><strong>{{ $v }}</strong><span class="text-muted">{{ $k }}</span></div></div></div>@endforeach
</div>
<div class="row g-3">
    <div class="col-lg-6"><div class="card"><div class="card-header">Nouveaux patients par mois</div><div class="card-body"><div class="chart-box"><canvas data-chart="{{ json_encode(['type' => 'bar', 'label' => 'Patients'] + $patientsParMois) }}"></canvas></div></div></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-header">Consultations par mois</div><div class="card-body"><div class="chart-box"><canvas data-chart="{{ json_encode(['type' => 'bar', 'label' => 'Consultations'] + $consultationsParMois) }}"></canvas></div></div></div></div>
    <div class="col-lg-5"><div class="card h-100"><div class="card-header">Répartition des consultations</div><div class="card-body"><div class="chart-box">
        <canvas data-chart="{{ json_encode(['type' => 'doughnut', 'label' => 'Consultations', 'labels' => $statuts->keys()->map(fn ($s) => \App\Models\Consultation::STATUTS[$s])->all(), 'valeurs' => $statuts->values()->all()]) }}"></canvas>
    </div></div></div></div>
    <div class="col-lg-7"><div class="card h-100"><div class="card-header">Activité des médecins</div><div class="table-responsive"><table class="table">
        <thead><tr><th>Médecin</th><th>Spécialité</th><th>Consultations</th><th>Terminées</th></tr></thead>
        <tbody>@foreach ($medecins as $m)<tr><td>{{ $m->nom_complet }}</td><td>{{ $m->specialite }}</td><td>{{ $m->total }}</td><td>{{ $m->terminees }}</td></tr>@endforeach</tbody>
    </table></div></div></div>
</div>
@endsection
