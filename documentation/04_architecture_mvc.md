# Architecture MVC

| Couche | Rôle | Emplacement |
|---|---|---|
| Modèle | Données et relations (Eloquent) | `app/Models` |
| Vue | Pages HTML (Blade) | `resources/views` |
| Contrôleur | Logique de chaque action | `app/Http/Controllers` |

**Parcours d’une requête :** navigateur → route (`routes/web.php`) → middlewares (connexion, compte actif, permission)
→ validation (`app/Http/Requests`) → contrôleur → modèle → MySQL → vue Blade → navigateur.

## Sécurité
- Mots de passe hachés (bcrypt).
- Jeton CSRF sur chaque formulaire.
- Requêtes préparées par Eloquent contre les injections SQL.
- Échappement automatique de Blade contre les scripts injectés.
- Régénération de la session à la connexion et limitation des tentatives.
- Permissions vérifiées sur les routes, puis accès au patient vérifié dans les contrôleurs.
- Journal des activités, dont la consultation des dossiers.

# Base de données

| Table | Contenu | Clés étrangères |
|---|---|---|
| users | Comptes et rôles | — |
| patients | Informations administratives | — |
| doctors | Médecins | user_id |
| medical_records | Dossier médical | patient_id (unique) |
| consultations | Rendez-vous, diagnostic | patient_id, doctor_id |
| prescriptions | Ordonnances | consultation_id |
| prescription_items | Médicaments d’une ordonnance | prescription_id |
| role_permissions | Droits de chaque rôle | — |
| settings | Informations de l’établissement | — |
| activities | Journal des actions | user_id |

Chaque table principale possède une clé primaire `id` et les champs `created_at` et `updated_at`.
Le patient et le médecin d’une prescription sont retrouvés par sa consultation, ce qui évite la redondance.

**Relations Eloquent :** Patient *hasOne* MedicalRecord ; Patient *hasMany* Consultation ; Doctor *hasMany* Consultation ;
Consultation *belongsTo* Patient et Doctor ; Consultation *hasMany* Prescription ; Prescription *hasMany* PrescriptionItem.

# Technologies

| Technologie | Utilité |
|---|---|
| PHP 8.2+ et Laravel 12 | Partie serveur |
| MySQL | Stockage des données |
| Blade, HTML5, CSS3 | Interfaces |
| Bootstrap 5 et Bootstrap Icons | Mise en page adaptative et icônes |
| JavaScript Vanilla | Menu, toasts, modales, lignes de médicaments |
| Chart.js | Graphiques |
| Composer, Node.js, NPM, Vite | Dépendances et préparation des fichiers CSS et JavaScript |

# Fonctionnalités

- Connexion sécurisée, profil, mot de passe, gestion des comptes et des permissions.
- Dashboard avec statistiques réelles et graphique.
- Patients, dossiers médicaux, médecins, consultations et prescriptions.
- Ordonnance imprimable, recherche globale, rapports par période, paramètres.
