# Tests et validation

Les tests automatisés (`php artisan test`) s’exécutent sur une base MySQL séparée, `dossiers_test`.

| Test | Vérification | Résultat |
|---|---|---|
| Connexion et déconnexion | Mauvais mot de passe refusé | Réussi |
| Compte désactivé | Connexion impossible | Réussi |
| Rôles | Chaque page testée avec les trois rôles | Réussi |
| Patients | CRUD, validation, protection des suppressions | Réussi |
| Recherche | Filtres et pagination | Réussi |
| Accès du médecin | Limité à ses patients | Réussi |
| Dossiers | Création, modification, unicité | Réussi |
| Consultations | Conflit d’horaire, diagnostic obligatoire | Réussi |
| Prescriptions | Enregistrement et relations MySQL | Réussi |
| Médecins, comptes, profil, paramètres | Fonctionnement et permissions | Réussi |

Un contrôle dans le navigateur a aussi été fait sur écran d’ordinateur et de téléphone (menu, modale, graphiques, ajout de médicament).
Les tests ont été exécutés sous Linux avec PHP 8.3 et MySQL 8.0. L’installation sous Windows reste à vérifier sur le poste de présentation.

# Conclusion générale

Le projet répond au besoin de centralisation et de confidentialité des dossiers médicaux, avec une organisation simple à expliquer.
Il peut évoluer vers la prise de rendez-vous en ligne, les pièces jointes (analyses, radios), l’authentification à deux facteurs
et le chiffrement des champs médicaux.
