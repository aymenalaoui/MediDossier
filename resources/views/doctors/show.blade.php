@extends('layouts.app')
@section('title', 'Profil du médecin')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Médecins</a></li>@endsection
@section('actions')@can('doctors.manage')<a class="btn btn-outline-primary" href="{{ route('doctors.edit', $doctor) }}"><i class="bi bi-pencil me-1"></i>Modifier</a>@endcan @endsection
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card"><div class="card-body">
        <div class="text-center mb-3"><span class="avatar lg mx-auto mb-2">{{ mb_substr($doctor->prenom, 0, 1) }}{{ mb_substr($doctor->nom, 0, 1) }}</span><h2 class="h5 mb-1">{{ $doctor->nom_complet }}</h2><div class="text-muted mb-2">{{ $doctor->specialite }}</div><x-badge :type="$doctor->disponibilite" :label="\App\Models\Doctor::DISPONIBILITES[$doctor->disponibilite]" /></div>
        <dl class="info mb-0"><dt>Identifiant professionnel</dt><dd>{{ $doctor->identifiant_pro }}</dd><dt>Téléphone</dt><dd>{{ $doctor->telephone }}</dd><dt>E-mail</dt><dd>{{ $doctor->email }}</dd><dt>Consultations enregistrées</dt><dd>{{ $doctor->consultations_count }}</dd></dl>
    </div></div></div>
    <div class="col-lg-8"><div class="card"><div class="card-header">Consultations programmées</div><ul class="list-group list-group-flush">
        @forelse ($aVenir as $c)
            <li class="list-group-item d-flex justify-content-between"><span>{{ $c->patient->nom_complet }}</span><span class="text-muted">{{ $c->date_heure->format('d/m/Y H:i') }}</span></li>
        @empty <li class="list-group-item"><x-empty>Aucune consultation à venir.</x-empty></li> @endforelse
    </ul></div></div>
</div>
@endsection
