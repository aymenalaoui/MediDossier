@extends('layouts.app')
@section('title', 'Fiche patient')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>@endsection
@section('actions')
    @can('patients.update')<a class="btn btn-outline-primary" href="{{ route('patients.edit', $patient) }}"><i class="bi bi-pencil me-1"></i>Modifier</a>@endcan
    @can('consultations.schedule')<a class="btn btn-outline-primary" href="{{ route('consultations.create', ['patient_id' => $patient->id]) }}"><i class="bi bi-calendar-plus me-1"></i>Consultation</a>@endcan
    @can('records.view')
        @if ($patient->medicalRecord)<a class="btn btn-primary" href="{{ route('records.show', $patient->medicalRecord) }}"><i class="bi bi-folder2-open me-1"></i>Dossier médical</a>
        @elsecan('records.manage')<a class="btn btn-primary" href="{{ route('records.create', ['patient_id' => $patient->id]) }}"><i class="bi bi-folder-plus me-1"></i>Créer le dossier</a>@endif
    @endcan
@endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card text-center h-100"><div class="card-body">
        <span class="avatar lg mx-auto mb-3">{{ mb_substr($patient->prenom, 0, 1) }}{{ mb_substr($patient->nom, 0, 1) }}</span>
        <h2 class="h5 mb-1">{{ $patient->nom_complet }}</h2>
        <div class="text-muted">{{ $patient->numero }} · {{ $patient->date_naissance->age }} ans</div>
        <div class="mt-3"><span class="badge-soft s-programmee">Groupe {{ $patient->groupe_sanguin ?? 'inconnu' }}</span></div>
    </div></div></div>
    <div class="col-lg-8"><div class="card h-100"><div class="card-header">Informations administratives</div><div class="card-body"><dl class="row info mb-0">
        @foreach (['Date de naissance' => $patient->date_naissance->format('d/m/Y'), 'Sexe' => $patient->sexe === 'F' ? 'Féminin' : 'Masculin', 'Téléphone' => $patient->telephone, 'E-mail' => $patient->email, 'Adresse' => $patient->adresse, 'Date d’inscription' => $patient->date_inscription->format('d/m/Y')] as $k => $v)
            <div class="col-sm-6"><dt>{{ $k }}</dt><dd>{{ $v ?: '—' }}</dd></div>
        @endforeach
    </dl></div></div></div>
    @can('consultations.view')
    <div class="col-12"><div class="card"><div class="card-header">Consultations</div><div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Date</th><th>Médecin</th><th>Statut</th><th></th></tr></thead>
        <tbody>
        @forelse ($consultations as $c)
            <tr><td>{{ $c->date_heure->format('d/m/Y H:i') }}</td><td>{{ $c->doctor->nom_complet }}</td><td><x-badge :type="$c->statut" :label="\App\Models\Consultation::STATUTS[$c->statut]" /></td><td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('consultations.show', $c) }}"><i class="bi bi-eye"></i></a></td></tr>
        @empty <tr><td colspan="4"><x-empty>Aucune consultation.</x-empty></td></tr> @endforelse
        </tbody>
    </table></div></div></div>
    @endcan
</div>
@endsection
