# MOT — Modèle Organisationnel des Traitements

Le MOT précise **qui** fait **quoi**, **où**, **quand** et **avec quels moyens**.

**Nature des tâches :** Manuel (sans ordinateur), Interactif (saisie par un utilisateur), Automatique (exécuté par l’application).

## 1. Inscription d’un patient

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| À l’arrivée du patient | Accueil | Patient | Présente ses informations | Manuel | Pièce d’identité |
| Immédiatement | Poste secrétariat | Secrétaire | Saisit la fiche patient | Interactif | PC, application |
| Immédiatement | Serveur | Application | Valide, enregistre, attribue le numéro | Automatique | MySQL |

![MOT — Inscription d’un patient](diagrammes/mot_inscription.png){width=6.3in}

## 2. Création d’un dossier médical

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| Avant ou pendant la première consultation | Cabinet médical | Médecin | Saisit antécédents et allergies | Interactif | PC, application |
| Immédiatement | Serveur | Application | Vérifie l’unicité, crée le dossier | Automatique | MySQL |

![MOT — Création d’un dossier médical](diagrammes/mot_creation_dossier.png){width=6.3in}

## 3. Consultation d’un dossier médical

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| À la demande | Cabinet médical | Médecin | Recherche et ouvre le dossier | Interactif | PC ou tablette |
| Immédiatement | Serveur | Application | Contrôle les droits, affiche, trace l’accès | Automatique | MySQL |

![MOT — Consultation d’un dossier médical](diagrammes/mot_consultation_dossier.png){width=6.3in}

## 4. Enregistrement d’une consultation

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| Avant le rendez-vous | Accueil | Secrétaire | Programme la consultation | Interactif | PC, planning |
| À l’heure du rendez-vous | Cabinet médical | Médecin | Examine le patient | Manuel | Matériel médical |
| Pendant ou après l’examen | Cabinet médical | Médecin | Saisit diagnostic et observations | Interactif | PC, application |
| Immédiatement | Serveur | Application | Enregistre et met à jour le dossier | Automatique | MySQL |

![MOT — Enregistrement d’une consultation](diagrammes/mot_enregistrement_consultation.png){width=6.3in}

## 5. Création d’une prescription

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| Fin de consultation | Cabinet médical | Médecin | Saisit les médicaments | Interactif | PC, application |
| Immédiatement | Serveur | Application | Enregistre et met en page l’ordonnance | Automatique | MySQL |
| Fin de consultation | Cabinet médical | Médecin | Imprime, signe et remet l’ordonnance | Manuel | Imprimante |

![MOT — Création d’une prescription](diagrammes/mot_prescription.png){width=6.3in}

## 6. Recherche d’un patient

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| À tout moment | Accueil ou cabinet | Secrétaire, médecin ou administrateur | Saisit un mot-clé | Interactif | PC, tablette, téléphone |
| Immédiatement | Serveur | Application | Retourne les résultats autorisés | Automatique | MySQL |

![MOT — Recherche d’un patient](diagrammes/mot_recherche.png){width=6.3in}

## 7. Gestion des utilisateurs

| Période | Lieu / poste | Acteur | Tâche | Nature | Ressources |
|---|---|---|---|---|---|
| À l’arrivée ou au départ d’un employé | Bureau administratif | Administrateur | Crée, modifie ou désactive le compte | Interactif | PC, application |
| Immédiatement | Serveur | Application | Vérifie, hache le mot de passe, enregistre | Automatique | MySQL |

![MOT — Gestion des utilisateurs](diagrammes/mot_utilisateurs.png){width=6.3in}

## Répartition des tâches

| Tâche | Administrateur | Médecin | Secrétaire |
|---|---|---|---|
| Comptes, permissions, paramètres | Oui | Non | Non |
| Gestion des médecins | Oui | Lecture | Lecture |
| Inscription et modification des patients | Oui | Lecture (ses patients) | Oui |
| Suppression d’un patient sans donnée médicale | Oui | Non | Non |
| Dossiers, diagnostics, prescriptions | Non | Oui (ses patients) | Non |
| Programmation des consultations | Non | Oui (les siennes) | Oui |
| Rapports | Oui | Non | Non |
