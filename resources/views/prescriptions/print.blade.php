<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $prescription->numero }}</title>@vite('resources/js/app.js')</head>
<body>
@php $c = $prescription->consultation; @endphp
<div class="text-center mt-3 no-print"><button class="btn btn-primary" data-print><i class="bi bi-printer me-1"></i>Imprimer</button></div>
<div class="sheet">
    <div class="d-flex justify-content-between border-bottom border-3 border-primary pb-3 mb-4">
        <div><h1 class="h4 text-primary mb-1"><i class="bi bi-heart-pulse me-2"></i>{{ $etablissement['etablissement'] }}</h1><small>{{ $etablissement['adresse'] }}<br>{{ $etablissement['telephone'] }} · {{ $etablissement['email'] }}</small></div>
        <div class="text-end"><strong>{{ $c->doctor->nom_complet }}</strong><br><small>{{ $c->doctor->specialite }}<br>{{ $c->doctor->identifiant_pro }}</small></div>
    </div>
    <h2 class="h5 text-center text-uppercase mb-4">Ordonnance {{ $prescription->numero }}</h2>
    <p class="d-flex justify-content-between"><span>Patient : <strong>{{ $c->patient->nom_complet }}</strong> ({{ $c->patient->date_naissance->age }} ans)</span><span>Le {{ $prescription->date_prescription->format('d/m/Y') }}</span></p>
    <ol class="my-4">@foreach ($prescription->items as $i)<li class="mb-3"><strong>{{ $i->medicament }}</strong><br>{{ $i->posologie }} — pendant {{ $i->duree }}</li>@endforeach</ol>
    @if ($prescription->instructions)<p><strong>Instructions :</strong> {{ $prescription->instructions }}</p>@endif
    <div class="text-end mt-5 pt-4">Signature et cachet<br><br><br></div>
    <div class="text-center text-danger border-top pt-2 small">DOCUMENT DE DÉMONSTRATION — PROJET ACADÉMIQUE — SANS VALEUR MÉDICALE</div>
</div>
</body>
</html>
