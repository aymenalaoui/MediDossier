@extends('layouts.app')
@section('title', 'Prescriptions')
@section('actions')@can('prescriptions.manage')<a class="btn btn-primary" href="{{ route('prescriptions.create') }}"><i class="bi bi-plus-lg me-1"></i>Nouvelle prescription</a>@endcan @endsection
@section('content')
<div class="card mb-3"><form class="card-body d-flex gap-2"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Rechercher par patient"><button class="btn btn-primary"><i class="bi bi-search"></i></button></form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Numéro</th><th>Date</th><th>Patient</th><th>Médecin</th><th>Médicaments</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($prescriptions as $p)
            <tr><td class="fw-semibold">{{ $p->numero }}</td><td>{{ $p->date_prescription->format('d/m/Y') }}</td><td>{{ $p->consultation->patient->nom_complet }}</td><td>{{ $p->consultation->doctor->nom_complet }}</td><td>{{ $p->items_count }}</td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-light" href="{{ route('prescriptions.show', $p) }}"><i class="bi bi-eye"></i></a>
                <a class="btn btn-sm btn-light" href="{{ route('prescriptions.print', $p) }}" target="_blank" title="Imprimer"><i class="bi bi-printer"></i></a></td></tr>
        @empty <tr><td colspan="6"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $prescriptions->links() }}</div>
</div>
@endsection
