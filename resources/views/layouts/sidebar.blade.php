@php
    $menu = [
        ['dashboard', 'Dashboard', 'grid-1x2', null, 'dashboard'],
        ['patients.index', 'Patients', 'people', 'patients.view', 'patients.*'],
        ['records.index', 'Dossiers médicaux', 'folder2-open', 'records.view', 'records.*'],
        ['doctors.index', 'Médecins', 'person-badge', 'doctors.view', 'doctors.*'],
        ['consultations.index', 'Consultations', 'clipboard2-pulse', 'consultations.view', 'consultations.*'],
        ['prescriptions.index', 'Prescriptions', 'capsule', 'prescriptions.view', 'prescriptions.*'],
        ['users.index', 'Utilisateurs', 'person-gear', 'users.manage', 'users.*'],
        ['reports.index', 'Rapports', 'bar-chart', 'reports.view', 'reports.*'],
        ['settings.edit', 'Paramètres', 'gear', 'settings.manage', 'settings.*'],
    ];
@endphp
<aside class="sidebar">
    <div class="brand"><i class="bi bi-heart-pulse"></i> MediDossier</div>
    <nav class="nav flex-column">
        @foreach ($menu as [$route, $libelle, $icone, $permission, $actif])
            @if (! $permission || auth()->user()->can($permission))
                <a class="nav-link {{ request()->routeIs($actif) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi bi-{{ $icone }}"></i>{{ $libelle }}</a>
            @endif
        @endforeach
    </nav>
    <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-3">
        @csrf
        <button class="nav-link"><i class="bi bi-box-arrow-right"></i>Déconnexion</button>
    </form>
</aside>
