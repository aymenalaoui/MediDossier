@extends('layouts.app')
@section('title', 'Dossier '.$record->numero)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('records.index') }}">Dossiers médicaux</a></li>@endsection
@section('actions')
    @can('records.manage')<a class="btn btn-outline-primary" href="{{ route('records.edit', $record) }}"><i class="bi bi-pencil me-1"></i>Modifier</a>@endcan
    @can('consultations.schedule')<a class="btn btn-primary" href="{{ route('consultations.create', ['patient_id' => $record->patient_id]) }}"><i class="bi bi-calendar-plus me-1"></i>Nouvelle consultation</a>@endcan
    <button class="btn btn-light" data-print><i class="bi bi-printer"></i></button>
@endsection
@section('content')
@php
    $patient = $record->patient;
    $prescriptions = $consultations->flatMap->prescriptions;
    $diagnostics = $consultations->filter(fn ($c) => $c->diagnostic);
    $onglets = ['general' => 'Informations générales', 'antecedents' => 'Antécédents médicaux', 'allergies' => 'Allergies', 'consultations' => 'Consultations', 'diagnostics' => 'Diagnostics', 'prescriptions' => 'Prescriptions', 'historique' => 'Historique médical'];
@endphp
<div class="card mb-3"><div class="card-body d-flex gap-3 align-items-center flex-wrap">
    <span class="avatar lg">{{ mb_substr($patient->prenom, 0, 1) }}{{ mb_substr($patient->nom, 0, 1) }}</span>
    <div class="me-auto"><h2 class="h5 mb-1">{{ $patient->nom_complet }}</h2><span class="text-muted">{{ $patient->numero }} · {{ $patient->date_naissance->age }} ans · Groupe {{ $patient->groupe_sanguin ?? '?' }}</span></div>
    @if ($record->allergies)<span class="badge-soft s-annulee"><i class="bi bi-exclamation-triangle me-1"></i>Allergies : {{ $record->allergies }}</span>@endif
</div></div>
<ul class="nav nav-pills tabs-scroll mb-3 no-print">
    @foreach ($onglets as $id => $titre)<li class="nav-item"><button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#{{ $id }}" type="button">{{ $titre }}</button></li>@endforeach
</ul>
<div class="card"><div class="card-body tab-content">
    <div class="tab-pane fade show active" id="general"><dl class="row info mb-0">
        @foreach (['Numéro du dossier' => $record->numero, 'Date de création' => $record->date_creation->format('d/m/Y'), 'Date de naissance' => $patient->date_naissance->format('d/m/Y'), 'Téléphone' => $patient->telephone, 'Adresse' => $patient->adresse, 'Informations complémentaires' => $record->informations] as $k => $v)
            <div class="col-md-6"><dt>{{ $k }}</dt><dd>{{ $v ?: '—' }}</dd></div>
        @endforeach
    </dl></div>
    <div class="tab-pane fade" id="antecedents"><dl class="info mb-0"><dt>Antécédents</dt><dd>{{ $record->antecedents ?: 'Aucun antécédent signalé.' }}</dd><dt>Maladies chroniques</dt><dd>{{ $record->maladies_chroniques ?: 'Aucune maladie chronique signalée.' }}</dd></dl></div>
    <div class="tab-pane fade" id="allergies">
        @if ($record->allergies)<div class="alert alert-danger mb-0" style="white-space:pre-line">{{ $record->allergies }}</div>@else <x-empty>Aucune allergie signalée.</x-empty> @endif
    </div>
    <div class="tab-pane fade" id="consultations"><div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Date</th><th>Médecin</th><th>Motif</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @forelse ($consultations as $c)
            <tr><td>{{ $c->date_heure->format('d/m/Y H:i') }}</td><td>{{ $c->doctor->nom_complet }}</td><td>{{ $c->motif }}</td><td><x-badge :type="$c->statut" :label="\App\Models\Consultation::STATUTS[$c->statut]" /></td><td><a class="btn btn-sm btn-light" href="{{ route('consultations.show', $c) }}"><i class="bi bi-eye"></i></a></td></tr>
        @empty <tr><td colspan="5"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div></div>
    <div class="tab-pane fade" id="diagnostics">
        @forelse ($diagnostics as $c)<div class="border-bottom py-2"><strong>{{ $c->diagnostic }}</strong><br><small class="text-muted">{{ $c->date_heure->format('d/m/Y') }} · {{ $c->doctor->nom_complet }}</small></div>
        @empty <x-empty>Aucun diagnostic.</x-empty> @endforelse
    </div>
    <div class="tab-pane fade" id="prescriptions">
        @forelse ($prescriptions as $p)
            <div class="border-bottom py-2"><a class="fw-semibold" href="{{ route('prescriptions.show', $p) }}">{{ $p->numero }}</a> <span class="text-muted">· {{ $p->date_prescription->format('d/m/Y') }}</span>
                <ul class="mb-0">@foreach ($p->items as $i)<li>{{ $i->medicament }} — {{ $i->posologie }} ({{ $i->duree }})</li>@endforeach</ul></div>
        @empty <x-empty>Aucune prescription.</x-empty> @endforelse
    </div>
    <div class="tab-pane fade" id="historique"><div class="timeline">
        @foreach ($consultations->where('statut', 'terminee') as $c)
            <div><small class="text-muted">{{ $c->date_heure->translatedFormat('d F Y') }}</small><br><strong>{{ $c->motif }}</strong> — {{ $c->diagnostic }}<br><span class="text-muted">{{ $c->doctor->nom_complet }}. {{ $c->observations }}</span></div>
        @endforeach
        <div><small class="text-muted">{{ $record->date_creation->translatedFormat('d F Y') }}</small><br><strong>Ouverture du dossier {{ $record->numero }}</strong></div>
    </div></div>
</div></div>
@endsection
