@extends('layouts.app')
@section('title', 'Consultation du '.$consultation->date_heure->format('d/m/Y'))
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Consultations</a></li>@endsection
@section('actions')
    @php
        $u = auth()->user();
        $modifiable = $u->can('consultations.schedule') && ($u->isMedecin() ? $consultation->isOwnedBy($u) : ! in_array($consultation->statut, ['en_cours', 'terminee']));
    @endphp
    @if ($modifiable)<a class="btn btn-outline-primary" href="{{ route('consultations.edit', $consultation) }}"><i class="bi bi-pencil me-1"></i>Modifier</a>@endif
    @can('records.view')@if ($consultation->patient->medicalRecord)<a class="btn btn-light" href="{{ route('records.show', $consultation->patient->medicalRecord) }}"><i class="bi bi-folder2-open me-1"></i>Dossier</a>@endif @endcan
    @can('prescriptions.manage')@if ($consultation->isOwnedBy($u) && in_array($consultation->statut, ['en_cours', 'terminee']))<a class="btn btn-primary" href="{{ route('prescriptions.create', ['consultation_id' => $consultation->id]) }}"><i class="bi bi-capsule me-1"></i>Prescrire</a>@endif @endcan
@endsection
@section('content')
<div class="card mb-3"><div class="card-body"><dl class="row info mb-0">
    <div class="col-md-6"><dt>Patient</dt><dd><a href="{{ route('patients.show', $consultation->patient) }}">{{ $consultation->patient->nom_complet }}</a></dd></div>
    <div class="col-md-6"><dt>Médecin</dt><dd>{{ $consultation->doctor->nom_complet }}</dd></div>
    <div class="col-md-6"><dt>Date et heure</dt><dd>{{ $consultation->date_heure->format('d/m/Y à H:i') }}</dd></div>
    <div class="col-md-6"><dt>Statut</dt><dd><x-badge :type="$consultation->statut" :label="\App\Models\Consultation::STATUTS[$consultation->statut]" /></dd></div>
    @can('consultations.schedule')<div class="col-12"><dt>Motif</dt><dd>{{ $consultation->motif }}</dd></div>@endcan
    @can('records.view')
        <div class="col-md-6"><dt>Diagnostic</dt><dd>{{ $consultation->diagnostic ?: '—' }}</dd></div>
        <div class="col-md-6"><dt>Observations</dt><dd>{{ $consultation->observations ?: '—' }}</dd></div>
    @endcan
</dl></div></div>
@can('prescriptions.view')
<div class="card"><div class="card-header">Prescriptions associées</div><ul class="list-group list-group-flush">
    @forelse ($consultation->prescriptions as $p)
        <li class="list-group-item d-flex justify-content-between"><a href="{{ route('prescriptions.show', $p) }}">{{ $p->numero }}</a><span class="text-muted">{{ $p->items->count() }} médicament(s)</span></li>
    @empty <li class="list-group-item"><x-empty>Aucune prescription.</x-empty></li> @endforelse
</ul></div>
@endcan
@endsection
