@extends('layouts.app')
@section('title', 'Patients')
@section('actions')
    @can('patients.create')<a class="btn btn-primary" href="{{ route('patients.create') }}"><i class="bi bi-person-plus me-1"></i>Ajouter un patient</a>@endcan
@endsection
@section('content')
<div class="card mb-3"><form class="card-body row g-2">
    <div class="col-md-5"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Nom, prénom, numéro ou téléphone"></div>
    <div class="col-md-2"><select class="form-select" name="sexe"><option value="">Tous les sexes</option><option value="F" @selected(request('sexe') === 'F')>Femme</option><option value="M" @selected(request('sexe') === 'M')>Homme</option></select></div>
    <div class="col-md-2"><select class="form-select" name="groupe"><option value="">Tous les groupes</option>@foreach (\App\Models\Patient::GROUPES as $g)<option @selected(request('groupe') === $g)>{{ $g }}</option>@endforeach</select></div>
    <div class="col-md-3 d-flex gap-2"><button class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filtrer</button><a class="btn btn-light" href="{{ route('patients.index') }}">Effacer</a></div>
</form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Numéro</th><th>Patient</th><th>Âge</th><th>Sexe</th><th>Téléphone</th><th>Groupe</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($patients as $p)
            <tr>
                <td class="text-muted">{{ $p->numero }}</td>
                <td><a class="fw-semibold" href="{{ route('patients.show', $p) }}">{{ $p->nom_complet }}</a></td>
                <td>{{ $p->date_naissance->age }} ans</td><td>{{ $p->sexe }}</td><td class="text-nowrap">{{ $p->telephone }}</td><td>{{ $p->groupe_sanguin ?? '—' }}</td>
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-light" href="{{ route('patients.show', $p) }}" title="Consulter"><i class="bi bi-eye"></i></a>
                    @can('patients.update')<a class="btn btn-sm btn-light" href="{{ route('patients.edit', $p) }}" title="Modifier"><i class="bi bi-pencil"></i></a>@endcan
                    @can('patients.delete')
                        <form class="d-inline" method="POST" action="{{ route('patients.destroy', $p) }}" data-confirm="Supprimer définitivement le patient {{ $p->nom_complet }} ?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger" title="Supprimer"><i class="bi bi-trash"></i></button></form>
                    @endcan
                </td>
            </tr>
        @empty <tr><td colspan="7"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $patients->links() }}</div>
</div>
@endsection
