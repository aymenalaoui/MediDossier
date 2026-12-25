@extends('layouts.app')
@section('title', $prescription->exists ? 'Modifier '.$prescription->numero : 'Nouvelle prescription')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('prescriptions.index') }}">Prescriptions</a></li>@endsection
@section('content')
@php $items = old('items', $prescription->exists ? $prescription->items->toArray() : [[]]) ?: [[]]; @endphp
<form method="POST" action="{{ $prescription->exists ? route('prescriptions.update', $prescription) : route('prescriptions.store') }}" class="card">
    @csrf @if ($prescription->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <x-field name="consultation_id" label="Consultation (patient)" :value="$prescription->consultation_id" col="col-md-8" :options="$consultations->mapWithKeys(fn ($c) => [$c->id => $c->date_heure->format('d/m/Y').' — '.$c->patient->nom_complet.' — '.$c->motif])" required />
        <x-field name="date_prescription" label="Date" type="date" :value="$prescription->date_prescription?->format('Y-m-d')" col="col-md-4" required />
        <div class="col-12">
            <label class="form-label">Médicaments, posologie et durée <span class="text-danger">*</span></label>
            <div id="lignes">@foreach (array_values($items) as $i => $item) @include('prescriptions.ligne', compact('i', 'item')) @endforeach</div>
            <template id="modele-ligne">@include('prescriptions.ligne', ['i' => '__i__', 'item' => []])</template>
            <button type="button" class="btn btn-sm btn-outline-primary" id="ajouter-ligne"><i class="bi bi-plus-lg me-1"></i>Ajouter un médicament</button>
        </div>
        <x-field name="instructions" label="Instructions" type="textarea" :value="$prescription->instructions" col="col-12" />
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('prescriptions.index') }}">Annuler</a> <button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
