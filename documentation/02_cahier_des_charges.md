# Cahier des charges

## Contexte et périmètre
Application Web interne à un établissement de santé. Sont hors périmètre : la facturation, la pharmacie, l’application mobile et l’accès des patients.

## Besoins fonctionnels

| Module | Fonctions attendues |
|---|---|
| Authentification | Connexion, déconnexion, rôles, permissions, profil, mot de passe |
| Dashboard | Statistiques, graphique mensuel, derniers éléments, activités, accès rapides |
| Patients | Ajouter, consulter, modifier, supprimer, rechercher, filtrer, paginer |
| Dossiers médicaux | Créer, consulter, modifier, rechercher, historique |
| Médecins | Ajouter, modifier, consulter, supprimer, rechercher |
| Consultations | Programmer, enregistrer le diagnostic, suivre le statut |
| Prescriptions | Créer, consulter, modifier, imprimer |
| Recherche | Patients, dossiers, médecins, consultations |
| Rapports | Statistiques par période, activité des médecins, impression |

## Besoins non fonctionnels
Interface en français, adaptée à l’ordinateur, à la tablette et au téléphone ; authentification obligatoire ;
droits d’accès par rôle ; validation côté serveur ; code organisé selon l’architecture MVC.

## Contraintes techniques
PHP 8.2 ou plus, Laravel 12, MySQL (ou MariaDB), Blade, Bootstrap 5, JavaScript sans framework.

## Livrables
Application, base de données, données de démonstration, modèles de conception, documentation et guide d’installation.
