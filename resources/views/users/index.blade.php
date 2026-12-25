@extends('layouts.app')
@section('title', 'Utilisateurs')
@section('actions')<a class="btn btn-primary" href="{{ route('users.create') }}"><i class="bi bi-person-plus me-1"></i>Nouveau compte</a>@endsection
@section('content')
<div class="card mb-3"><form class="card-body row g-2">
    <div class="col-md-7"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Nom ou e-mail"></div>
    <div class="col-md-3"><select class="form-select" name="role"><option value="">Tous les rôles</option>@foreach (config('permissions.roles') as $k => $v)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Filtrer</button></div>
</form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>État</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($users as $u)
            <tr><td class="fw-semibold">{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role_label }}</td><td><x-badge :type="$u->is_active ? 'actif' : 'inactif'" :label="$u->is_active ? 'Actif' : 'Désactivé'" /></td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('users.edit', $u) }}"><i class="bi bi-pencil"></i></a>
                @unless ($u->is(auth()->user()))<form class="d-inline" method="POST" action="{{ route('users.destroy', $u) }}" data-confirm="Supprimer le compte {{ $u->email }} ?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>@endunless</td></tr>
        @empty <tr><td colspan="5"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $users->links() }}</div>
</div>
@endsection
