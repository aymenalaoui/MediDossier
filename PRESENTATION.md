# Présenter le projet : PHP et Laravel

## 1. Introduction (30 secondes)
« MediDossier est une application Web de gestion des dossiers médicaux électroniques. Elle est développée en PHP avec le framework Laravel et une base MySQL. Trois rôles l’utilisent : administrateur, médecin et secrétaire. Les données sont fictives. »

## 2. PHP et Laravel
- **PHP** : langage exécuté sur le serveur. Il reçoit la requête, traite les données et produit la page HTML.
- **Laravel 12** : framework PHP qui organise le code selon MVC et fournit le routage, la validation, l’authentification et l’ORM.

## 3. Le parcours d’une requête (exemple : inscrire un patient)
Formulaire → Route → Middleware → Validation → Contrôleur → Modèle → MySQL → Vue

**a) La route** — [`routes/web.php`](routes/web.php)
```php
Route::post('/', 'store')->name('store')->middleware('can:patients.create');
```
« L’envoi du formulaire appelle la méthode `store`, seulement si le rôle a la permission. »

**b) La validation** — [`app/Http/Requests/PatientRequest.php`](app/Http/Requests/PatientRequest.php)
```php
'nom' => 'required|string|max:80',
'date_naissance' => 'required|date|before_or_equal:today|after:1900-01-01',
```
« Le serveur vérifie les données avant de les enregistrer. »

**c) Le contrôleur** — [`app/Http/Controllers/PatientController.php`](app/Http/Controllers/PatientController.php)
```php
$patient = Patient::create($request->validated());
Activity::log("Inscription du patient {$patient->numero}");
return redirect()->route('patients.show', $patient)->with('success', 'Patient inscrit avec succès.');
```

**d) Le modèle (Eloquent)** — [`app/Models/Patient.php`](app/Models/Patient.php)
```php
public function medicalRecord()
{
    return $this->hasOne(MedicalRecord::class);
}
```
« Un patient possède un seul dossier. » `$fillable` limite les champs modifiables par un formulaire.

**e) La migration** — [`database/migrations`](database/migrations)
```php
$table->foreignId('patient_id')->unique()->constrained()->restrictOnDelete();
```
« La clé étrangère est unique : un seul dossier par patient, et on ne peut pas supprimer un patient qui en a un. »

**f) La vue (Blade)** — [`resources/views/patients`](resources/views/patients)
`@extends` réutilise la mise en page, `@can` affiche un bouton selon le rôle, `@csrf` protège le formulaire, `{{ }}` échappe le texte.

## 4. La sécurité
| Risque | Protection |
|---|---|
| Vol de mot de passe | Hachage bcrypt |
| Faux formulaire | Jeton CSRF |
| Injection SQL | Requêtes préparées par Eloquent |
| Script injecté | Échappement Blade |
| Accès interdit | Middleware, Gates et vérification du patient |

## 5. Démonstration (3 minutes)
1. Secrétaire : ajouter un patient, programmer une consultation avec le Dr Bennani.
2. Médecin : créer le dossier, saisir le diagnostic, prescrire, imprimer.
3. Administrateur : permissions et rapports.

Si l’application ne démarre pas : montrer la [vidéo](documentation/Demonstration_MediDossier.mp4).

## 6. Questions du professeur
Voir [les 15 questions et réponses](documentation/questions_soutenance.md).
