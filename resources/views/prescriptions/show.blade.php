@extends('layouts.app')
@section('title', 'Prescription '.$prescription->numero)
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('prescriptions.index') }}">Prescriptions</a></li>@endsection
@section('actions')
    @can('prescriptions.manage')@if ($prescription->consultation->isOwnedBy(auth()->user()))<a class="btn btn-outline-primary" href="{{ route('prescriptions.edit', $prescription) }}"><i class="bi bi-pencil me-1"></i>Modifier</a>@endif @endcan
    <a class="btn btn-primary" href="{{ route('prescriptions.print', $prescription) }}" target="_blank"><i class="bi bi-printer me-1"></i>Imprimer</a>
@endsection
@section('content')
@php $c = $prescription->consultation; @endphp
<div class="card mb-3"><div class="card-body"><dl class="row info mb-0">
    <div class="col-md-3"><dt>Patient</dt><dd>{{ $c->patient->nom_complet }}</dd></div>
    <div class="col-md-3"><dt>Médecin</dt><dd>{{ $c->doctor->nom_complet }}</dd></div>
    <div class="col-md-3"><dt>Consultation</dt><dd><a href="{{ route('consultations.show', $c) }}">{{ $c->date_heure->format('d/m/Y') }}</a></dd></div>
    <div class="col-md-3"><dt>Date</dt><dd>{{ $prescription->date_prescription->format('d/m/Y') }}</dd></div>
    <div class="col-12"><dt>Instructions</dt><dd>{{ $prescription->instructions ?: '—' }}</dd></div>
</dl></div></div>
<div class="card"><div class="table-responsive"><table class="table">
    <thead><tr><th>Médicament</th><th>Posologie</th><th>Durée</th></tr></thead>
    <tbody>@foreach ($prescription->items as $i)<tr><td>{{ $i->medicament }}</td><td>{{ $i->posologie }}</td><td>{{ $i->duree }}</td></tr>@endforeach</tbody>
</table></div></div>
@endsection
