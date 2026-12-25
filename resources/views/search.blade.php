@extends('layouts.app')
@section('title', 'Recherche')
@section('content')
<div class="card mb-3"><form class="card-body row g-2">
    <div class="col-md-7"><input class="form-control" name="q" value="{{ $q }}" placeholder="Nom, numéro, spécialité…" autofocus></div>
    <div class="col-md-3"><select class="form-select" name="type"><option value="">Tout</option>
        @foreach (['patients' => ['Patients', 'patients.view'], 'records' => ['Dossiers médicaux', 'records.view'], 'doctors' => ['Médecins', 'doctors.view'], 'consultations' => ['Consultations', 'consultations.view']] as $k => [$v, $perm])
            @can($perm)<option value="{{ $k }}" @selected($type === $k)>{{ $v }}</option>@endcan
        @endforeach
    </select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Rechercher</button></div>
</form></div>
@if ($q === '')
    <div class="card"><x-empty>Saisissez un mot-clé pour lancer la recherche.</x-empty></div>
@endif
@foreach ($resultats as $nom => $liste)
    <div class="card mb-3">
        <div class="card-header">{{ ['patients' => 'Patients', 'records' => 'Dossiers médicaux', 'doctors' => 'Médecins', 'consultations' => 'Consultations'][$nom] }} ({{ $liste->total() }})</div>
        <div class="list-group list-group-flush">
            @forelse ($liste as $r)
                @if ($nom === 'patients') <a class="list-group-item list-group-item-action" href="{{ route('patients.show', $r) }}">{{ $r->nom_complet }} <span class="text-muted">· {{ $r->numero }}</span></a>
                @elseif ($nom === 'records') <a class="list-group-item list-group-item-action" href="{{ route('records.show', $r) }}">{{ $r->numero }} <span class="text-muted">· {{ $r->patient->nom_complet }}</span></a>
                @elseif ($nom === 'doctors') <a class="list-group-item list-group-item-action" href="{{ route('doctors.show', $r) }}">{{ $r->nom_complet }} <span class="text-muted">· {{ $r->specialite }}</span></a>
                @else <a class="list-group-item list-group-item-action" href="{{ route('consultations.show', $r) }}">{{ $r->patient->nom_complet }} <span class="text-muted">· {{ $r->doctor->nom_complet }} · {{ $r->date_heure->format('d/m/Y H:i') }}</span></a>
                @endif
            @empty <div class="list-group-item"><x-empty /></div> @endforelse
        </div>
        @if ($liste->hasPages())<div class="px-3 pt-3">{{ $liste->links() }}</div>@endif
    </div>
@endforeach
@endsection
