@extends('layouts.app')
@section('title', 'Paramètres')
@section('content')
<form method="POST" action="{{ route('settings.update') }}" class="card mb-3">@csrf @method('PUT')
    <div class="card-header">Établissement (affiché sur les ordonnances et rapports)</div>
    <div class="card-body row g-3">
        <x-field name="etablissement" label="Nom" :value="$valeurs['etablissement']" required />
        <x-field name="adresse" label="Adresse" :value="$valeurs['adresse']" required />
        <x-field name="telephone" label="Téléphone" :value="$valeurs['telephone']" required />
        <x-field name="email" label="E-mail" type="email" :value="$valeurs['email']" required />
    </div>
    <div class="card-footer bg-white text-end"><button class="btn btn-primary">Enregistrer</button></div>
</form>
<form method="POST" action="{{ route('settings.permissions') }}" class="card">@csrf @method('PUT')
    <div class="card-header">Permissions par rôle</div>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Permission</th>@foreach (config('permissions.roles') as $nom)<th class="text-center">{{ $nom }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach (config('permissions.liste') as $perm => $info)
            <tr><td>{{ $info['label'] }}</td>
            @foreach (config('permissions.roles') as $role => $nom)
                <td class="text-center">
                    @if (in_array($role, $info['roles']))
                        <input class="form-check-input" type="checkbox" name="perm[{{ $role }}][]" value="{{ $perm }}" aria-label="{{ $info['label'] }} — {{ $nom }}" @checked(in_array("$role:$perm", $accordees)) @disabled($role === 'admin' && in_array($perm, config('permissions.verrouillees')))>
                    @else <i class="bi bi-lock text-muted" title="Interdit pour ce rôle"></i> @endif
                </td>
            @endforeach
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center"><small class="text-muted"><i class="bi bi-lock"></i> Interdit pour protéger le secret médical.</small><button class="btn btn-primary">Enregistrer les permissions</button></div>
</form>
@endsection
