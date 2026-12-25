<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion · MediDossier</title>
    @vite('resources/js/app.js')
</head>
<body>
<div class="login-page">
    <section class="login-hero">
        <i class="bi bi-heart-pulse display-3"></i>
        <h1 class="fw-bold mt-3">MediDossier</h1>
        <p class="lead">Gestion des dossiers médicaux électroniques.</p>
        <ul class="list-unstyled mt-3">
            <li class="mb-2"><i class="bi bi-shield-check me-2"></i>Accès sécurisé selon le rôle</li>
            <li class="mb-2"><i class="bi bi-folder2-open me-2"></i>Dossiers patients centralisés</li>
            <li class="mb-2"><i class="bi bi-capsule me-2"></i>Consultations et prescriptions</li>
        </ul>
    </section>
    <section class="login-form">
        <form method="POST" action="{{ route('login') }}" style="width:100%;max-width:360px">
            @csrf
            <h2 class="page-title mb-1">Connexion</h2>
            <p class="text-muted">{{ $etablissement['etablissement'] }}</p>
            @error('email')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror
            <label class="form-label" for="email">Adresse e-mail</label>
            <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            <label class="form-label" for="password">Mot de passe</label>
            <input class="form-control mb-3" type="password" id="password" name="password" required>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Se souvenir de moi</label></div>
            <button class="btn btn-primary w-100 py-2">Se connecter</button>
        </form>
    </section>
</div>
@include('layouts.toasts')
</body>
</html>
