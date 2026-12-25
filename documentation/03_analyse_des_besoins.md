# Analyse des besoins

## Situation de départ
Avec une gestion sur papier : recherche lente, risque de perte, doublons, historique incomplet et accès non contrôlé.

## Solution proposée
Une base de données unique, consultée par une application Web qui adapte l’affichage et les actions au rôle de l’utilisateur.

## Règles de gestion
1. Un patient possède au plus un dossier médical.
2. Une consultation concerne un seul patient et un seul médecin.
3. Une prescription est liée à une consultation et contient au moins un médicament.
4. Un médecin n’accède qu’aux patients qui ont au moins une consultation avec lui.
5. Seul le médecin d’une consultation peut la modifier et prescrire.
6. Une consultation terminée exige un diagnostic.
7. Un médecin ne peut pas avoir deux consultations à la même date et heure.
8. Un patient ou un médecin lié à des données médicales ne peut pas être supprimé.

# Identification des acteurs

| Acteur | Responsabilités |
|---|---|
| Administrateur | Comptes, permissions, médecins, statistiques, paramètres |
| Médecin | Patients autorisés, dossiers, consultations, diagnostics, prescriptions |
| Secrétaire médicale | Inscription et mise à jour administrative des patients, planning |
