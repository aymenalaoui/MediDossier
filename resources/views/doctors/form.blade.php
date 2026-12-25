@extends('layouts.app')
@section('title', $doctor->exists ? 'Modifier un médecin' : 'Nouveau médecin')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('doctors.index') }}">Médecins</a></li>@endsection
@section('content')
<form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}" class="card">
    @csrf @if ($doctor->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <x-field name="nom" label="Nom" :value="$doctor->nom" required />
        <x-field name="prenom" label="Prénom" :value="$doctor->prenom" required />
        <x-field name="specialite" label="Spécialité" :value="$doctor->specialite" required />
        <x-field name="identifiant_pro" label="Identifiant professionnel" :value="$doctor->identifiant_pro" required />
        <x-field name="telephone" label="Téléphone" :value="$doctor->telephone" required />
        <x-field name="email" label="E-mail" type="email" :value="$doctor->email" required />
        <x-field name="disponibilite" label="Disponibilité" :value="$doctor->disponibilite" :options="\App\Models\Doctor::DISPONIBILITES" required />
        <x-field name="user_id" label="Compte de connexion associé" :value="$doctor->user_id" :options="$comptes->pluck('name', 'id')" placeholder="Aucun compte" />
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('doctors.index') }}">Annuler</a> <button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
