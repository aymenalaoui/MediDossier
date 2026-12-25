@extends('layouts.app')
@section('title', $consultation->exists ? 'Modifier la consultation' : 'Nouvelle consultation')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('consultations.index') }}">Consultations</a></li>@endsection
@section('content')
@php
    $statuts = auth()->user()->can('consultations.clinical') ? \App\Models\Consultation::STATUTS : array_intersect_key(\App\Models\Consultation::STATUTS, ['programmee' => 1, 'annulee' => 1]);
@endphp
<form method="POST" action="{{ $consultation->exists ? route('consultations.update', $consultation) : route('consultations.store') }}" class="card">
    @csrf @if ($consultation->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <x-field name="patient_id" label="Patient" :value="$consultation->patient_id" :options="$patients->mapWithKeys(fn ($p) => [$p->id => $p->numero.' — '.$p->nom_complet])" required />
        <x-field name="doctor_id" label="Médecin" :value="$consultation->doctor_id" :options="$doctors->mapWithKeys(fn ($d) => [$d->id => $d->nom_complet.' ('.$d->specialite.')'])" required />
        <x-field name="date_heure" label="Date et heure" type="datetime-local" :value="$consultation->date_heure?->format('Y-m-d\TH:i')" required />
        <x-field name="statut" label="Statut" :value="$consultation->statut" :options="$statuts" required />
        <x-field name="motif" label="Motif" :value="$consultation->motif" col="col-12" required />
        @can('consultations.clinical')
            <x-field name="diagnostic" label="Diagnostic (obligatoire si terminée)" type="textarea" :value="$consultation->diagnostic" />
            <x-field name="observations" label="Observations" type="textarea" :value="$consultation->observations" />
        @endcan
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('consultations.index') }}">Annuler</a> <button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
