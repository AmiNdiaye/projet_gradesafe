# GradeSafe — Mémoire projet

## Produit
Plateforme Laravel de numérisation, validation et archivage des notes académiques.
**Projet étudiant qui tourne en LOCAL sur ma machine Windows** (XAMPP ou Laragon).
Pas de cloud, pas de prod, pas de CI/CD, pas de Docker.
Nom officiel: **GradeSafe** (ignorer EduSecure, GradeScanner, GradeSecure dans les maquettes).

## Stack
- PHP 8.3, Laravel 13.x (dernière stable — Laravel 11 bloqué par advisories de sécurité fin 2026)
- MySQL 8 (via XAMPP ou Laragon)
- Blade + Livewire 3 + TailwindCSS
- Laravel Breeze (auth — login/register/reset)
- Spatie Laravel Permission (rôles)
- Tesseract OCR installé localement + `thiagoalessio/tesseract_ocr`
- Queue driver: `database` (pas de Redis)
- Storage: filesystem local, pas de S3
- DomPDF + maatwebsite/excel (exports)
- owen-it/laravel-auditing (audit log)
- Pest (optionnel, quelques tests clés)

## Démarrage local (toujours)
- Terminal 1 : `php artisan serve`
- Terminal 2 : `php artisan queue:work`
- MySQL : via XAMPP (service MySQL) ou Laragon (bouton Start All)

## Rôles (6)
Admin, ChefDepartement, ChefFiliere, Scolarite, Enseignant, Etudiant.

## Arborescence métier
AnneeAcademique > Departement > Filiere > Niveau > Semestre > Module > SessionExamen.
Promotion = (Filiere, Niveau, AnneeAcademique). Etudiant inscrit par année via Inscription.

## Workflow note (5 états)
Brouillon → Soumis → Validé filière → Verrouillé. Annexes : Rejeté, En correction.
Verrouillé = immuable (observer bloquant).

## Règles de calcul
- Note module = CC*0.4 + Exam*0.6 (pondération par défaut, réglable par module).
- Moyenne semestre = pondérée par coefficients.
- Module validé si moyenne >= 10 et pas de note éliminatoire.
- Compensation semestre : moyenne >= 10, modules >= 7 autorisés.
- Sessions : Normale + Rattrapage, note retenue = max.
- Mentions : Passable (10), AB (12), B (14), TB (16).
- Décisions jury : Admis, Admis par compensation, Admis en dette, Ajourné, Redouble.

## Sécurité (allégée, projet local)
- Breeze par défaut, mot de passe 8 car mini.
- 2FA : hors MVP (évolution future).
- Fichiers scannés dans storage/app/scans accédés via route authentifiée.
- Audit log automatique sur les notes et users.

## Structure
app/Actions, app/Enums, app/Services (Ocr, Grading, Export), app/Jobs, app/Policies.

## Maquettes
Les 7 maquettes HTML sont dans les sous-dossiers du projet (dossier maquettes/).
Reproduire fidèlement en Blade + Livewire + Tailwind, sous le nom GradeSafe uniquement,
avec un layout unifié (sidebar fixe + topbar).

## Hors MVP (ne PAS faire)
Biométrie, intégration SIS, API externe, IA de prédiction, Redis, S3, Docker, CI/CD, 2FA.

## Conventions
- Noms Eloquent en français (Etudiant, Module, Filiere, Note) sauf User.
- Enums PHP 8.1 pour les statuts.
- Commits conventionnels : feat/fix/refactor/docs/test.