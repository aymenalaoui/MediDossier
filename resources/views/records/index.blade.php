@extends('layouts.app')
@section('title', 'Dossiers médicaux')
@section('actions')
    @can('records.manage')<a class="btn btn-primary" href="{{ route('records.create') }}"><i class="bi bi-folder-plus me-1"></i>Créer un dossier</a>@endcan
@endsection
@section('content')
<div class="card mb-3"><form class="card-body d-flex gap-2"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Numéro de dossier ou patient"><button class="btn btn-primary"><i class="bi bi-search"></i></button></form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Dossier</th><th>Patient</th><th>Créé le</th><th>Allergies</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($records as $r)
            <tr><td class="fw-semibold">{{ $r->numero }}</td><td>{{ $r->patient->nom_complet }}<br><small class="text-muted">{{ $r->patient->numero }}</small></td><td>{{ $r->date_creation->format('d/m/Y') }}</td>
                <td>@if ($r->allergies)<span class="badge-soft s-annulee"><i class="bi bi-exclamation-triangle me-1"></i>{{ \Illuminate\Support\Str::limit($r->allergies, 30) }}</span>@else — @endif</td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('records.show', $r) }}" title="Consulter"><i class="bi bi-eye"></i></a>
                @can('records.manage')<a class="btn btn-sm btn-light" href="{{ route('records.edit', $r) }}" title="Modifier"><i class="bi bi-pencil"></i></a>@endcan</td></tr>
        @empty <tr><td colspan="5"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $records->links() }}</div>
</div>
@endsection
