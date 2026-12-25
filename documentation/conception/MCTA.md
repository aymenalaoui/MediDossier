# MCTA — Modèle Conceptuel des Traitements Automatisés

Le MCTA précise la partie **informatisée** de chaque traitement : ce qui entre, ce que l’application exécute et ce qu’elle produit.

Toute opération passe d’abord par les contrôles automatiques : authentification, permission du rôle, jeton CSRF pour les envois, validation des données.

## 1. Inscription d’un patient

![MCTA — Inscription d’un patient](diagrammes/mcta_inscription.png){width=4.6in}

- **Événement entrant :** Requête HTTP : envoi du formulaire
- **Opération informatisée :** PatientController@store
- **Données touchées :** patients
- **Résultats :** Patient inscrit, ou refus avec message

## 2. Création d’un dossier médical

![MCTA — Création d’un dossier médical](diagrammes/mcta_creation_dossier.png){width=4.6in}

- **Événement entrant :** Requête HTTP : envoi du formulaire
- **Opération informatisée :** MedicalRecordController@store
- **Données touchées :** medical_records
- **Résultats :** Dossier créé, ou refus avec message

## 3. Consultation d’un dossier médical

![MCTA — Consultation d’un dossier médical](diagrammes/mcta_consultation_dossier.png){width=4.6in}

- **Événement entrant :** Requête HTTP : ouverture de la page du dossier
- **Opération informatisée :** MedicalRecordController@show
- **Données touchées :** activities
- **Résultats :** Dossier affiché, ou refus avec message

## 4. Enregistrement d’une consultation

![MCTA — Enregistrement d’une consultation](diagrammes/mcta_enregistrement_consultation.png){width=4.6in}

- **Événement entrant :** Requête HTTP : envoi du formulaire
- **Opération informatisée :** ConsultationController@update
- **Données touchées :** consultations
- **Résultats :** Consultation terminée, ou refus avec message

## 5. Création d’une prescription

![MCTA — Création d’une prescription](diagrammes/mcta_prescription.png){width=4.6in}

- **Événement entrant :** Requête HTTP : envoi du formulaire
- **Opération informatisée :** PrescriptionController@store
- **Données touchées :** prescriptions, prescription_items
- **Résultats :** Ordonnance prête à imprimer, ou refus avec message

## 6. Recherche d’un patient

![MCTA — Recherche d’un patient](diagrammes/mcta_recherche.png){width=4.6in}

- **Événement entrant :** Requête HTTP : lien ou formulaire de recherche
- **Opération informatisée :** SearchController
- **Données touchées :** patients
- **Résultats :** Liste des résultats, ou refus avec message

## 7. Gestion des utilisateurs

![MCTA — Gestion des utilisateurs](diagrammes/mcta_utilisateurs.png){width=4.6in}

- **Événement entrant :** Requête HTTP : envoi du formulaire
- **Opération informatisée :** UserController@store / update
- **Données touchées :** users
- **Résultats :** Compte enregistré, ou refus avec message

## Interactions entre les traitements

![Interactions](diagrammes/mcta_interactions.png){height=7in}

La programmation d’une consultation donne au médecin l’accès au patient. La consultation alimente le dossier, les prescriptions et les statistiques.
