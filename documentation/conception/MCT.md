# MCT — Modèle Conceptuel des Traitements

Le MCT répond à la question **« Que fait le système ? »**, sans préciser qui, où ni quand.

**Conventions utilisées :** ellipse = événement ou résultat ; bandeau gris = synchronisation (ET) ; rectangle = opération et ses traitements ; cases verte et rouge = règles d’émission.

> Ces conventions sont les conventions courantes. Elles sont à comparer avec celles de votre cours avant la soutenance.

## 1. Inscription d’un patient

![MCT — Inscription d’un patient](diagrammes/mct_inscription.png){width=4.6in}

- **Événements déclencheurs :** Demande d’inscription ; Informations du patient fournies
- **Opération :** Inscription du patient
- **Traitements :** Vérifier les informations ; Rechercher les doublons (e-mail) ; Attribuer un numéro PAT
- **Résultats / événements produits :** Patient inscrit ; Inscription refusée

## 2. Création d’un dossier médical

![MCT — Création d’un dossier médical](diagrammes/mct_creation_dossier.png){width=4.6in}

- **Événements déclencheurs :** Patient inscrit et pris en charge ; Demande d’ouverture du dossier
- **Opération :** Ouverture du dossier
- **Traitements :** Vérifier qu’aucun dossier n’existe ; Saisir antécédents et allergies ; Attribuer un numéro DOS
- **Résultats / événements produits :** Dossier créé ; Création refusée

## 3. Consultation d’un dossier médical

![MCT — Consultation d’un dossier médical](diagrammes/mct_consultation_dossier.png){width=4.6in}

- **Événements déclencheurs :** Demande d’accès au dossier
- **Opération :** Consultation du dossier
- **Traitements :** Contrôler les droits du demandeur ; Rassembler l’historique médical ; Tracer l’accès
- **Résultats / événements produits :** Dossier affiché ; Accès refusé

## 4. Enregistrement d’une consultation

![MCT — Enregistrement d’une consultation](diagrammes/mct_enregistrement_consultation.png){width=4.6in}

- **Événements déclencheurs :** Consultation programmée ; Arrivée du patient
- **Opération :** Réalisation de la consultation
- **Traitements :** Saisir le motif ; Saisir diagnostic et observations ; Mettre à jour le statut
- **Résultats / événements produits :** Consultation terminée ; Enregistrement refusé

## 5. Création d’une prescription

![MCT — Création d’une prescription](diagrammes/mct_prescription.png){width=4.6in}

- **Événements déclencheurs :** Consultation en cours ou terminée ; Besoin d’un traitement
- **Opération :** Prescription
- **Traitements :** Saisir médicaments, posologie, durée ; Ajouter les instructions ; Produire l’ordonnance
- **Résultats / événements produits :** Ordonnance prête à imprimer ; Prescription refusée

## 6. Recherche d’un patient

![MCT — Recherche d’un patient](diagrammes/mct_recherche.png){width=4.6in}

- **Événements déclencheurs :** Demande de recherche (mot-clé)
- **Opération :** Recherche
- **Traitements :** Filtrer selon le mot-clé ; Limiter aux données autorisées ; Paginer les résultats
- **Résultats / événements produits :** Liste des résultats ; Message « Aucun résultat »

## 7. Gestion des utilisateurs

![MCT — Gestion des utilisateurs](diagrammes/mct_utilisateurs.png){width=4.6in}

- **Événements déclencheurs :** Demande de création ou modification d’un compte
- **Opération :** Gestion des comptes
- **Traitements :** Vérifier l’unicité de l’e-mail ; Affecter le rôle ; Hacher le mot de passe
- **Résultats / événements produits :** Compte enregistré ; Demande refusée
