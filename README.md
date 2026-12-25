# MediDossier — Dossiers médicaux électroniques

Projet de Génie Informatique : PHP, Laravel 12, MySQL, Blade, Bootstrap 5. **Données entièrement fictives.**

**Pour la soutenance :** [guide PHP et Laravel](PRESENTATION.md) · [vidéo de 2 minutes](documentation/Demonstration_MediDossier.mp4) · [rapport PDF](documentation/Rapport_MediDossier.pdf) · [15 questions](documentation/questions_soutenance.md)

## En classe, sur un autre PC

**Avec XAMPP (Windows, PHP 8.2 ou plus)**
1. Sur cette page : **Code** → **Download ZIP**.
2. Clic droit sur le fichier → **Extraire tout**.
3. Ouvrir le dossier et double-cliquer sur **DEMARRER.bat**. Garder la fenêtre noire ouverte.
4. Le site s’ouvre sur http://127.0.0.1:8000.

Les bibliothèques Laravel sont incluses : Composer n’est pas nécessaire.

**Sans XAMPP** : utiliser Codespaces (ci-dessous), avec seulement un navigateur et Internet.

**Si rien ne fonctionne** : montrer la [vidéo](documentation/Demonstration_MediDossier.mp4) et les captures en bas de cette page.

## Lancer dans le navigateur, sans rien installer (GitHub Codespaces)
1. Bouton **Code** → onglet **Codespaces** → **Create codespace on main**.
2. Attendre la fin de l’installation (plusieurs minutes la première fois).
3. Ouvrir le port **8000** (onglet *Ports*, icône globe).

## Comptes de démonstration
| Rôle | E-mail | Mot de passe |
|---|---|---|
| Administrateur | admin@clinique.test | Admin@2026 |
| Médecin | medecin@clinique.test | Medecin@2026 |
| Secrétaire | secretaire@clinique.test | Secretaire@2026 |

## Aperçu
![Connexion](documentation/captures/1-connexion.png)
![Dashboard](documentation/captures/2-dashboard.png)
![Fiche patient](documentation/captures/3-patient.png)
![Dossier médical](documentation/captures/4-dossier.png)
![Ordonnance](documentation/captures/5-ordonnance.png)
![Permissions](documentation/captures/6-permissions.png)
![Rapports](documentation/captures/7-rapports.png)

## Organisation du code
`app/` (modèles, contrôleurs, validations) · `routes/web.php` · `resources/views/` (Blade) · `database/` (migrations, données) · `tests/` · `documentation/`
