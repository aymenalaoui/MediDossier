@extends('layouts.app')
@section('title', $user->exists ? 'Modifier un compte' : 'Nouveau compte')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('users.index') }}">Utilisateurs</a></li>@endsection
@section('content')
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="card">
    @csrf @if ($user->exists) @method('PUT') @endif
    <div class="card-body row g-3">
        <x-field name="name" label="Nom complet" :value="$user->name" required />
        <x-field name="email" label="E-mail" type="email" :value="$user->email" required />
        <x-field name="role" label="Rôle" :value="$user->role" :options="config('permissions.roles')" required />
        <x-field name="is_active" label="État du compte" :value="(int) $user->is_active" :options="[1 => 'Actif', 0 => 'Désactivé']" required />
        <x-field name="password" :label="$user->exists ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe'" type="password" />
        <x-field name="password_confirmation" label="Confirmer le mot de passe" type="password" />
    </div>
    <div class="card-footer bg-white text-end"><a class="btn btn-light" href="{{ route('users.index') }}">Annuler</a> <button class="btn btn-primary">Enregistrer</button></div>
</form>
@endsection
