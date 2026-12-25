@extends('layouts.app')
@section('title', 'Mon profil')
@section('content')
<div class="row g-3">
    <div class="col-lg-6"><form method="POST" action="{{ route('profile.update') }}" class="card">@csrf @method('PUT')
        <div class="card-header">Informations</div>
        <div class="card-body row g-3"><x-field name="name" label="Nom complet" :value="$user->name" col="col-12" required /><x-field name="email" label="E-mail" type="email" :value="$user->email" col="col-12" required /><div class="col-12 text-muted">Rôle : {{ $user->role_label }}</div></div>
        <div class="card-footer bg-white text-end"><button class="btn btn-primary">Mettre à jour</button></div>
    </form></div>
    <div class="col-lg-6"><form method="POST" action="{{ route('profile.password') }}" class="card">@csrf @method('PUT')
        <div class="card-header">Mot de passe</div>
        <div class="card-body row g-3"><x-field name="current_password" label="Mot de passe actuel" type="password" col="col-12" required /><x-field name="password" label="Nouveau mot de passe (8 caractères, lettres et chiffres)" type="password" col="col-12" required /><x-field name="password_confirmation" label="Confirmation" type="password" col="col-12" required /></div>
        <div class="card-footer bg-white text-end"><button class="btn btn-primary">Changer le mot de passe</button></div>
    </form></div>
</div>
@endsection
