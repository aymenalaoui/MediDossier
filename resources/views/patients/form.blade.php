@extends('layouts.app')
@section('title', $patient->exists ? 'Modifier un patient' : 'Nouveau patient')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Patients</a></li>@endsection
@section('content')
<form method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}" class="card">
    @csrf @if ($patient->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <x-field name="nom" label="Nom" :value="$patient->nom" required />
        <x-field name="prenom" label="Prénom" :value="$patient->prenom" required />
        <x-field name="date_naissance" label="Date de naissance" type="date" :value="$patient->date_naissance?->format('Y-m-d')" required />
        <x-field name="sexe" label="Sexe" :value="$patient->sexe" :options="['F' => 'Féminin', 'M' => 'Masculin']" required />
        <x-field name="telephone" label="Téléphone" :value="$patient->telephone" required />
        <x-field name="email" label="E-mail" type="email" :value="$patient->email" />
        <x-field name="adresse" label="Adresse" :value="$patient->adresse" col="col-12" />
        <x-field name="groupe_sanguin" label="Groupe sanguin" :value="$patient->groupe_sanguin" :options="array_combine(\App\Models\Patient::GROUPES, \App\Models\Patient::GROUPES)" />
        <x-field name="date_inscription" label="Date d’inscription" type="date" :value="$patient->date_inscription?->format('Y-m-d')" required />
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('patients.index') }}">Annuler</a> <button class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Enregistrer</button></div>
</form>
@endsection
