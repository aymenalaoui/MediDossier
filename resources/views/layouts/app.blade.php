<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · MediDossier</title>
    @vite('resources/js/app.js')
</head>
<body>
    @include('layouts.sidebar')
    <div class="overlay" data-menu></div>
    <div class="main">
        <header class="topbar">
            <button class="btn btn-light d-lg-none" data-menu aria-label="Menu"><i class="bi bi-list"></i></button>
            <form class="search" action="{{ route('search') }}">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input class="form-control" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Recherche globale…">
                </div>
            </form>
            <a href="{{ route('profile.edit') }}" class="ms-auto d-flex align-items-center gap-2 text-reset">
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="d-none d-md-block lh-sm"><strong>{{ auth()->user()->name }}</strong><br><small class="text-muted">{{ auth()->user()->role_label }}</small></span>
            </a>
        </header>
        <main class="content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Accueil</a></li>
                    @yield('breadcrumb')
                    <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <h1 class="page-title">@yield('title')</h1>
                <div class="d-flex flex-wrap gap-2 no-print">@yield('actions')</div>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger"><strong>Veuillez corriger :</strong>
                    <ul class="mb-0">@foreach ($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="text-center text-muted small py-3 mt-auto no-print">{{ $etablissement['etablissement'] }} — données fictives de démonstration</footer>
    </div>

    @include('layouts.toasts')

    <div class="modal fade" id="confirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Confirmation</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body"></div>
            <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Annuler</button><button class="btn btn-danger" data-ok>Confirmer</button></div>
        </div></div>
    </div>
</body>
</html>
