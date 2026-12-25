<?php

/*
 * Matrice des permissions.
 * "roles"  : rôles qui PEUVENT recevoir la permission (limite de confidentialité).
 * "defaut" : rôles qui la possèdent à l'installation.
 */
return [
    'roles' => ['admin' => 'Administrateur', 'medecin' => 'Médecin', 'secretaire' => 'Secrétaire médicale'],

    // Permissions que l'administrateur ne peut jamais se retirer.
    'verrouillees' => ['users.manage', 'settings.manage'],

    'liste' => [
        'patients.view' => ['label' => 'Consulter les patients', 'roles' => ['admin', 'medecin', 'secretaire'], 'defaut' => ['admin', 'medecin', 'secretaire']],
        'patients.create' => ['label' => 'Ajouter des patients', 'roles' => ['admin', 'secretaire'], 'defaut' => ['admin', 'secretaire']],
        'patients.update' => ['label' => 'Modifier les informations administratives', 'roles' => ['admin', 'secretaire'], 'defaut' => ['admin', 'secretaire']],
        'patients.delete' => ['label' => 'Supprimer des patients', 'roles' => ['admin', 'secretaire'], 'defaut' => ['admin']],
        'records.view' => ['label' => 'Consulter les dossiers médicaux', 'roles' => ['medecin'], 'defaut' => ['medecin']],
        'records.manage' => ['label' => 'Créer et modifier les dossiers médicaux', 'roles' => ['medecin'], 'defaut' => ['medecin']],
        'doctors.view' => ['label' => 'Consulter les médecins', 'roles' => ['admin', 'medecin', 'secretaire'], 'defaut' => ['admin', 'medecin', 'secretaire']],
        'doctors.manage' => ['label' => 'Gérer les médecins', 'roles' => ['admin'], 'defaut' => ['admin']],
        'consultations.view' => ['label' => 'Consulter le planning des consultations', 'roles' => ['admin', 'medecin', 'secretaire'], 'defaut' => ['admin', 'medecin', 'secretaire']],
        'consultations.schedule' => ['label' => 'Organiser les consultations', 'roles' => ['medecin', 'secretaire'], 'defaut' => ['medecin', 'secretaire']],
        'consultations.clinical' => ['label' => 'Enregistrer diagnostics et observations', 'roles' => ['medecin'], 'defaut' => ['medecin']],
        'prescriptions.view' => ['label' => 'Consulter les prescriptions', 'roles' => ['medecin'], 'defaut' => ['medecin']],
        'prescriptions.manage' => ['label' => 'Créer et modifier les prescriptions', 'roles' => ['medecin'], 'defaut' => ['medecin']],
        'reports.view' => ['label' => 'Consulter les rapports', 'roles' => ['admin', 'medecin', 'secretaire'], 'defaut' => ['admin']],
        'users.manage' => ['label' => 'Gérer les utilisateurs', 'roles' => ['admin'], 'defaut' => ['admin']],
        'settings.manage' => ['label' => 'Gérer les paramètres et permissions', 'roles' => ['admin'], 'defaut' => ['admin']],
    ],
];
