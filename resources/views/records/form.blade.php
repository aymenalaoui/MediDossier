@extends('layouts.app')
@section('title', $record->exists ? 'Modifier le dossier '.$record->numero : 'Nouveau dossier médical')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('records.index') }}">Dossiers médicaux</a></li>@endsection
@section('content')
<form method="POST" action="{{ $record->exists ? route('records.update', $record) : route('records.store') }}" class="card">
    @csrf @if ($record->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        @unless ($record->exists)
            <x-field name="patient_id" label="Patient (sans dossier)" :value="$record->patient_id" :options="$patients->mapWithKeys(fn ($p) => [$p->id => $p->numero.' — '.$p->nom_complet])" required />
        @else
            <div class="col-md-6"><label class="form-label">Patient</label><input class="form-control" value="{{ $record->patient->nom_complet }}" disabled></div>
        @endunless
        <x-field name="date_creation" label="Date de création" type="date" :value="$record->date_creation?->format('Y-m-d')" required />
        <x-field name="antecedents" label="Antécédents médicaux" type="textarea" :value="$record->antecedents" />
        <x-field name="allergies" label="Allergies" type="textarea" :value="$record->allergies" />
        <x-field name="maladies_chroniques" label="Maladies chroniques" type="textarea" :value="$record->maladies_chroniques" />
        <x-field name="informations" label="Informations complémentaires" type="textarea" :value="$record->informations" />
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('records.index') }}">Annuler</a> <button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
