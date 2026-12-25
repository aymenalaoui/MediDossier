@extends('layouts.app')
@section('title', 'Consultations')
@section('actions')
    @can('consultations.schedule')<a class="btn btn-primary" href="{{ route('consultations.create') }}"><i class="bi bi-calendar-plus me-1"></i>Nouvelle consultation</a>@endcan
@endsection
@section('content')
<div class="card mb-3"><form class="card-body row g-2">
    <div class="col-md-3"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Patient, médecin, motif"></div>
    <div class="col-md-3"><select class="form-select" name="doctor_id"><option value="">Tous les médecins</option>@foreach ($doctors as $d)<option value="{{ $d->id }}" @selected(request('doctor_id') == $d->id)>{{ $d->nom_complet }}</option>@endforeach</select></div>
    <div class="col-md-2"><select class="form-select" name="statut"><option value="">Tous statuts</option>@foreach (\App\Models\Consultation::STATUTS as $k => $v)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-2"><input type="date" class="form-control" name="date" value="{{ request('date') }}"></div>
    <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill">Filtrer</button><a class="btn btn-light" href="{{ route('consultations.index') }}"><i class="bi bi-x-lg"></i></a></div>
</form></div>
<div class="card">
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Date</th><th>Patient</th><th>Médecin</th><th>Motif</th><th>Statut</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($consultations as $c)
            <tr><td class="text-nowrap">{{ $c->date_heure->format('d/m/Y H:i') }}</td><td>{{ $c->patient->nom_complet }}</td><td>{{ $c->doctor->nom_complet }}</td>
                <td>{{ auth()->user()->can('consultations.schedule') ? $c->motif : '—' }}</td>
                <td><x-badge :type="$c->statut" :label="\App\Models\Consultation::STATUTS[$c->statut]" /></td>
                <td class="text-end"><a class="btn btn-sm btn-light" href="{{ route('consultations.show', $c) }}"><i class="bi bi-eye"></i></a></td></tr>
        @empty <tr><td colspan="6"><x-empty /></td></tr> @endforelse
        </tbody>
    </table></div>
    <div class="px-3 pt-3">{{ $consultations->links() }}</div>
</div>
@endsection
