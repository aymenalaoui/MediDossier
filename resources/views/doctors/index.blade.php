@extends('layouts.app')
@section('title', 'Médecins')
@section('actions')
    @can('doctors.manage')<a class="btn btn-primary" href="{{ route('doctors.create') }}"><i class="bi bi-plus-lg me-1"></i>Ajouter un médecin</a>@endcan
@endsection
@section('content')
<div class="card mb-3"><form class="card-body row g-2">
    <div class="col-md-7"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Nom, spécialité ou identifiant"></div>
    <div class="col-md-3"><select class="form-select" name="disponibilite"><option value="">Toutes disponibilités</option>@foreach (\App\Models\Doctor::DISPONIBILITES as $k => $v)<option value="{{ $k }}" @selected(request('disponibilite') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Rechercher</button></div>
</form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Médecin</th><th>Spécialité</th><th>Téléphone</th><th>Consultations</th><th>Disponibilité</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($doctors as $d)
            <tr><td><a class="fw-semibold" href="{{ route('doctors.show', $d) }}">{{ $d->nom_complet }}</a><br><small class="text-muted">{{ $d->identifiant_pro }}</small></td>
                <td>{{ $d->specialite }}</td><td class="text-nowrap">{{ $d->telephone }}</td><td>{{ $d->consultations_count }}</td>
                <td><x-badge :type="$d->disponibilite" :label="\App\Models\Doctor::DISPONIBILITES[$d->disponibilite]" /></td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('doctors.show', $d) }}"><i class="bi bi-eye"></i></a>
                    @can('doctors.manage')<a class="btn btn-sm btn-light" href="{{ route('doctors.edit', $d) }}"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="POST" action="{{ route('doctors.destroy', $d) }}" data-confirm="Supprimer {{ $d->nom_complet }} ?">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>@endcan</td></tr>
        @empty <tr><td colspan="6"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $doctors->links() }}</div>
</div>
@endsection
