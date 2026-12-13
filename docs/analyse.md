# GradeSafe — Analyse du cahier des charges & recommandations

Dec 13, 2026 · @Papa Ibrahima Ndiaye

Le cahier des charges décrit une bonne vision produit mais n'est pas prêt pour le dev en l'état : nom produit incohérent entre les maquettes, rôles mal définis, workflow de validation flou, aucune règle de calcul des moyennes, pas de modèle de données, aucune spec technique. Ce document consolide l'analyse, propose un cahier des charges révisé et une architecture Laravel prête à être attaquée avec Claude Code.

## Synthèse

Le cahier des charges décrit une **vision produit solide** (numérisation OCR, workflow de validation, portails multi-rôles, exports officiels) mais reste à un niveau marketing/fonctionnel. Il n'est pas directement actionnable par une équipe de dev tant que les points ci-dessous ne sont pas tranchés.

**Verdict global**

- La **cible fonctionnelle est claire** : scanner, structurer, valider, archiver, exporter les notes.
- Les **maquettes montrent 4 produits différents** (EduSecure, GradeSafe, GradeScanner, GradeSecure) — il faut geler un seul nom : **GradeSafe**.
- Le **workflow Brouillon → Soumis → Validé → Verrouillé** du cahier ne colle pas aux statuts des maquettes (En attente / Validé / Rejeté). À réconcilier.
- **Aucune règle de calcul** n'est écrite : coefficients, pondération CC/Exam, moyennes semestrielles, crédits ECTS, règles de compensation, règle de session de rattrapage. C'est pourtant le cœur métier.
- **Aucune spécification technique** : version Laravel, SGBD, moteur OCR, framework front (Blade/Livewire/Vue/Inertia), stratégie de stockage des PDF, file d'attente pour l'OCR. À trancher avant la première ligne de code.
- **Modèle de données inexistant** dans le cahier. Je le propose plus bas.
- **Rôle Étudiant absent** : le cahier liste 4 rôles mais les étudiants doivent au minimum consulter leurs propres notes et bulletins (sinon le PV de délibération n'a pas d'audience).
- **Mode OCR flou** : "OCR intelligent" sans moteur nommé, sans règle de confiance, sans fallback en cas d'illisibilité. À cadrer (Tesseract local vs API cloud, seuils de confiance, file de retraitement).

**Points critiques à trancher avant de coder**

1. Nom produit unique → GradeSafe.
2. Liste définitive des 6 rôles et leur matrice de permissions.
3. Règles de calcul des moyennes (pondération CC/Exam, compensation, mentions).
4. Règles de workflow de validation (qui valide, qui rejette, qui verrouille).
5. On fige le contexte : **projet étudiant 100% local** sur ta machine Windows (XAMPP ou Laragon), driver queue `database`, stockage filesystem — pas de Redis, pas de S3, pas de cloud, pas de CI/CD.
6. OCR = Tesseract installé localement sur ta machine (gratuit).
7. Hors MVP : biométrie, SIS, API externe, IA de prédiction, 2FA (évolution).

Une fois ces points gelés, le dev peut démarrer directement sur le MCD et les migrations.

## Incohérences détectées

### 1. Nom du produit incohérent entre les maquettes

Les 7 maquettes utilisent **4 noms différents**, ce qui est incompatible avec une livraison :

| Maquette | Nom affiché |
| --- | --- |
| Tableau de bord 1 & 2 | EduSecure |
| Consultation & Validation | GradeSafe |
| Importation & Numérisation | GradeScanner |
| Gestion Profils & Comptes | GradeScanner Pro |
| Gestion Modules & Filières | Gestion Académique |
| Exportation des données | GradeSecure |

**→ Décision** : on retient **GradeSafe** (cohérent avec la mention d'utilisateur). Toutes les maquettes doivent être relues sous ce nom pendant le dev.

### 2. Navigation (layout) incohérente

Trois patterns coexistent dans les maquettes :

- **Sidebar verticale seule** : Tableau de bord 1, Consultation/Validation, Profils, Exportation.
- **Top navigation** : Importation, Gestion Modules & Filières.
- **Sidebar + barre horizontale en plus** : Tableau de bord 2.

**→ Décision** : adopter **une seule structure** = sidebar verticale fixe + topbar (recherche + notifications + profil). Les onglets secondaires (ex. Modules / Filières / Semestres / Responsables de la page Gestion académique) deviennent des **sous-tabs internes** à la page.

### 3. Items de menu différents selon les pages

Les sidebars de chaque maquette listent des items partiellement différents. Un utilisateur qui change d'écran voit le menu changer, ce qui est anormal. Il faut **un menu unifié dont les items visibles dépendent uniquement du rôle**, pas de la page en cours.

Menu cible (visibilité par rôle, voir section Rôles) :

- Tableau de bord
- Importation / Scan
- Consultation & Validation
- Gestion académique (Départements, Filières, Modules, Semestres)
- Étudiants
- Utilisateurs & Rôles
- Exports & Rapports
- Archives
- Paramètres

### 4. Workflow de validation : 4 états dans le cahier, 3 dans les maquettes

- **Cahier** : `Brouillon → Soumis → Validé → Verrouillé`
- **Maquettes** : `En attente / Validé / Rejeté`

Aucune mention de `Brouillon` ni de `Verrouillé` dans la maquette Consultation/Validation, et aucune mention de `Rejeté` dans le cahier. Le cahier ne dit pas non plus qui peut rejeter, ni ce que devient une note rejetée.

**→ Décision** : workflow consolidé en 5 états explicites (voir section Workflow).

### 5. Rôles divergents entre cahier et maquettes

- Cahier (sécurité) : `Administrateur, Scolarité, Chef de filière, Enseignant`.
- Cahier (intro) : mentionne aussi `Départements pédagogiques`, `Responsables de modules`, `Direction académique`.
- Maquettes : `Chef de Département`, `Admin Scolarité`, `Administrateur`, `Prof.` (sans distinguer enseignant / responsable de module).
- **Rôle Étudiant absent partout** alors que les bulletins leur sont destinés.

**→ Décision** : 6 rôles explicites (voir section Rôles).

### 6. Champs & fonctionnalités dans les maquettes mais pas dans le cahier

- Alertes système (fichier corrompu, moyenne critique) → à ajouter.
- Jauge de stockage sécurisé → feature admin à spécifier.
- Export « Données brutes » et historique d'exports → à préciser.
- Crédits ECTS, décision du jury → pas dans le cahier mais dans l'export.
- Sessions d'examen (Normale / Rattrapage) → absentes du cahier.
- Import CSV des modules → absent du cahier.
- Groupes de TD (Groupe A, B...) → visibles mais non modélisés.

### 7. Aspects uniquement dans le cahier mais non outillés dans les maquettes

- 2FA (SMS/email/app) → aucune maquette.
- Historique complet des modifications (qui, quoi, quand, pourquoi) → aucune maquette d'audit log.
- Correction manuelle assistée OCR → pas de maquette dédiée.
- Recherche avancée par étudiant / filière / module / département / période → maquette floue.

## Manquements du cahier des charges

### A. Spécifications techniques absentes

Le cahier ne mentionne **aucune** de ces décisions pourtant obligatoires :

- Version PHP et Laravel (recommandé : PHP 8.3+, Laravel 11.x).
- SGBD : MySQL 8 (fourni par XAMPP ou Laragon).
- Framework front : Blade pur, Livewire, Vue+Inertia ? → recommandé **Blade + Livewire 3 + TailwindCSS** (rapide à développer et fidèle aux maquettes).
- Moteur OCR : Tesseract installé localement sur la machine (choix par défaut pour un projet étudiant).
- File d'attente : driver `database` (aucun besoin de Redis en local).
- Stockage des feuilles scannées : filesystem local dans `storage/app/scans` (aucun besoin de S3).
- Authentification : **Laravel Breeze** (plus simple, suffisant pour la soutenance).
- Démarrage : `php artisan serve` + `php artisan queue:work` dans deux terminaux (pas de config serveur à faire).

### B. Règles de gestion métier manquantes (critiques)

- **Calcul de la moyenne du module** : pondération CC / TP / Examen ? L'export montre une « Note » unique par module, la maquette validation montre « Note Exam /20 » + « Note CC /20 » + « Moyenne ». Formule à fixer.
- **Coefficients vs crédits ECTS** : la maquette d'export montre les deux. Un module a-t-il un coefficient ET un nombre d'ECTS, ou juste des ECTS ?
- **Règle de validation du module** : note >= 10, >= 8 avec compensation ? Note éliminatoire ?
- **Règle de validation du semestre** : moyenne pondérée >= 10 ? Compensation entre modules ? Entre semestres (anneannée) ?
- **Règle de session de rattrapage** : qui passe, note conservée (max, dernière, rattrapage) ?
- **Règle de mention** : Passable / AB / B / TB — avec quels seuils ?
- **Arrondi** : 2 décimales ? Arrondi mathématique, supérieur ?
- **Décision du jury** : Admis / Ajourné / Admis par compensation / Admis en dette — présent dans l'export, absent du cahier.

### C. Gestion académique mal définie

- Qu'est-ce qu'une **année académique** ? Dates de début / fin ? Peut-on en avoir plusieurs ouvertes ?
- Combien de **semestres par année** ? S1-S2 (licence) ? S1-S6 (cycle complet) ?
- Comment gérer les **promotions** (une promo = filière + niveau + année académique) ?
- Comment gérer les **groupes de TD** (visibles dans les maquettes) ?
- Un enseignant peut-il être responsable de plusieurs modules ? Un module peut-il avoir plusieurs enseignants ?
- Un étudiant redoublant — comment est-il modélisé ?

### D. Sécurité sous-spécifiée

- 2FA : SMS (coûteux), email (acceptable), app TOTP (recommandé) ? → recommandé **TOTP** + email en secours.
- Politique de mot de passe (longueur, complexité, expiration) ?
- Durée de session, inactivité ?
- Chiffrement : at rest (base + fichiers), in transit (HTTPS seul ?) ?
- RGPD-like : droit d'accès, droit d'oubli, consentement, durée de conservation ?
- Journal d'audit : quelles actions sont loggées ? Qui peut lire les logs ?

### E. OCR non cadré

- Moteur : non précisé.
- Seuil de confiance : non précisé (en dessous de X, demander une correction manuelle).
- Formats supportés : PDF, JPG, PNG (maquette) — OK, mais taille max ? Mention « 25 Mo » dans la maquette importation — à formaliser.
- Comportement si le document est illisible : status « Erreur » (maquette) — OK, mais après ?
- Plantilla / gabarit de feuille de notes : standardisé ou libre ? L'OCR est beaucoup plus précis sur un gabarit.

### F. Notifications absentes

Aucune mention dans le cahier :

- Qui est notifié quand une note est soumise ? Rejetée ? Validée ?
- Canal : in-app seul ? Email ? Les deux ?
- Alerte « moyenne critique » visible dans la maquette — règle de déclenchement ?

### G. Exports : détails manquants

- Qui peut déclencher quel export ?
- Les PV de délibération sont-ils signés électroniquement ? Par qui ?
- Les bulletins sont-ils téléchargeables par les étudiants eux-mêmes ?
- Formats : PDF (obligatoire), Excel, CSV — OK mais pour quels exports ?

### H. Fonctionnalités premium clairement hors MVP

Le cahier liste des options « premium » qui doivent rester hors MVP d'un projet étudiant :

- Reconnaissance biométrique de signature.
- Intégration SIS/SIE.
- API de transfert automatique.
- IA de prédiction d'anomalies.

À ne **pas tenter** dans la première livraison ; les mentionner dans la soutenance comme évolutions.

## Cahier des charges révisé

Cette section remplace le cahier original : même intention, mais avec les règles qui manquaient. Toutes les valeurs par défaut sont des propositions à confirmer avec l'enseignant / client.

### 1. Présentation produit

**GradeSafe** est une plateforme web de numérisation, validation et archivage des notes académiques pour un établissement supérieur. Elle remplace les feuilles papier et la saisie manuelle par un workflow numérique tracé.

### 2. Utilisateurs cibles (rôles)

| Rôle | Description |
| --- | --- |
| Administrateur | Configure la plateforme, gère les utilisateurs, voit tout. |
| Chef de Département | Gère les filières / modules / responsables de son département. |
| Chef de Filière | Pilote sa filière, valide en 2e niveau, déclenche les délibérations. |
| Scolarité | Importe les notes, gère les étudiants, génère PV et bulletins. |
| Enseignant | Dépose / scanne ses feuilles de notes, corrige, soumet. |
| Étudiant | Consulte ses notes, télécharge son bulletin. |

### 3. Périmètre fonctionnel du MVP

1. Authentification + 2FA TOTP + reset password.
2. Gestion académique : Départements, Filières, Niveaux, Promotions, Modules, Semestres, Année académique.
3. Gestion utilisateurs + attribution de rôles.
4. Gestion étudiants (CRUD + import CSV).
5. Importation de feuilles de notes (PDF / JPG / PNG, max 25 Mo).
6. OCR asynchrone + édition manuelle assistée.
7. Workflow de validation en 5 états.
8. Consultation & validation (par lots).
9. Calcul automatique des moyennes module / semestre / annuelle.
10. Exports : bulletin, relevé, PV de délibération, liste étudiants, données brutes (PDF / Excel / CSV).
11. Tableau de bord avec KPI + alertes.
12. Archives par année académique + recherche avancée.
13. Journal d'audit (lecture seule).
14. Notifications in-app + email.

Hors MVP : biométrie, intégration SIS, API externe, IA de prédiction.

### 4. Règles de gestion métier

**Arborescence académique**

`Année académique → Département → Filière → Niveau → Semestre → Module → Session`

Une **promotion** = Filière + Niveau + Année académique. Un **étudiant** est rattaché à une promotion par année académique (une inscription par année). En cas de redoublement : nouvelle inscription même niveau.

**Modules**

- Chaque module a : code, intitulé, semestre, crédits ECTS, coefficient, responsable (enseignant).
- Pondération par défaut : **CC = 40%**, **Examen = 60%**. Réglable par module.
- Un module peut avoir une note éliminatoire paramétrable (ex. < 6 → ajourné).

**Calcul des moyennes**

- Note module = `CC × poidsCC + Examen × poidsExam` (arrondi à 2 décimales).
- Moyenne semestre = somme pondérée par coefficients des notes de modules du semestre.
- Moyenne annuelle = moyenne arithmétique des 2 semestres (ou pondération ECTS si préféré).
- Un module est **validé** si moyenne module >= 10 et pas de note éliminatoire.
- Un semestre est **validé par compensation** si moyenne >= 10 (modules >= 7 autorisés).
- Un semestre est **validé directement** si tous les modules sont validés individuellement.

**Sessions**

- Deux sessions par semestre : **Normale** et **Rattrapage**.
- Un étudiant va au rattrapage sur un module < 10.
- Note retenue = `max(Normale, Rattrapage)`.

**Mentions** (sur moyenne annuelle)

| Seuil | Mention |
| --- | --- |
| >= 16 | Très Bien |
| 14 - 15.99 | Bien |
| 12 - 13.99 | Assez Bien |
| 10 - 11.99 | Passable |
| < 10 | Ajourné |

**Décision du jury**

`Admis`, `Admis par compensation`, `Admis en dette (max 2 modules non validés)`, `Ajourné`, `Redouble`.

### 5. Workflow de validation des notes

`Brouillon → Soumis → Validé filière → Verrouillé`

Transitions annexes : `Rejeté (retour vers Brouillon)`, `En correction (OCR illisible, retour enseignant)`.

Règles détaillées dans la section « Rôles & workflow » plus bas.

### 6. OCR

- Moteur : **Tesseract OCR** installé localement sur ta machine (gratuit, pas de compte cloud à créer).
- Installation Windows : Laragon inclut déjà Tesseract, sinon télécharger `tesseract-ocr-w64-setup.exe`.
- Wrapper PHP : package `thiagoalessio/tesseract_ocr`.
- Traitement **asynchrone** via Laravel Queue, driver `database` (lancer `php artisan queue:work` dans un second terminal).
- Seuil de confiance paramétrable (défaut : 70%). En dessous → statut `En correction`.
- Étapes du job : conversion PDF → image, OCR page par page, extraction nom + matricule + notes, création des entrées brouillon.
- Correction manuelle : interface d'édition côte à côte (image OCR à gauche, formulaire à droite).

### 7. Sécurité

- Authentification : Laravel Breeze (login / register / reset — clés en main).
- Mot de passe : règle Laravel par défaut (8 caractères mini) — suffisant pour un projet étudiant.
- 2FA : **hors MVP**, à mentionner en évolution lors de la soutenance.
- Fichiers scannés rangés dans `storage/app/scans/` + accès via route authentifiée (pas d'URL publique).
- Journal d'audit via `owen-it/laravel-auditing` : trace automatique des modifications sur notes et utilisateurs.
- Pas de problématique RGPD à gérer : les données restent sur ta machine locale pour la démo.

### 8. Non-fonctionnel

- Projet qui tourne en **local** sur une seule machine (XAMPP ou Laragon sous Windows).
- Cible démo : 5-10 utilisateurs simulés via seeders, pas de charge réelle.
- Temps de réponse page acceptable < 1 s hors OCR.
- OCR d'une feuille 1 page : quelques secondes selon la machine, c'est OK pour la soutenance.

## Architecture technique Laravel

### Stack recommandée

| Couche | Choix | Justification |
| --- | --- | --- |
| Langage | PHP 8.3 | Requis par Laravel 11 (fourni par Laragon 6+) |
| Framework | Laravel 11.x | Version LTS, standard en école |
| SGBD | MySQL 8 | Fourni par XAMPP / Laragon |
| Serveur local | `php artisan serve` (ou Laragon) | Zero config |
| Front | Blade + Livewire 3 + TailwindCSS | Maquettes reproductibles simplement |
| Auth | Laravel Breeze | Login / register / reset clés en main |
| Autorisation | Spatie Laravel Permission | Standard pour rôles et permissions |
| OCR | Tesseract installé localement + `thiagoalessio/tesseract_ocr` | Gratuit, pas d'API cloud |
| Queue | `database` | Suffisant en local avec `queue:work` |
| Stockage fichiers | Filesystem local (`storage/app/`) | Pas de S3 |
| PDF | `barryvdh/laravel-dompdf` | Génération bulletins / PV |
| Excel / CSV | `maatwebsite/excel` | Imports CSV + exports Excel |
| Audit | `owen-it/laravel-auditing` | Journal d'audit clé en main |
| Tests | Pest (optionnel) | Quelques tests clés pour la soutenance |

### Packages à installer

```bash
composer require laravel/fortify
composer require spatie/laravel-permission
composer require thiagoalessio/tesseract_ocr
composer require barryvdh/laravel-dompdf
composer require maatwebsite/excel
composer require owen-it/laravel-auditing
composer require pragmarx/google2fa-laravel
composer require livewire/livewire
composer require --dev pestphp/pest pestphp/pest-plugin-laravel
```

### Structure de projet (couches)

On garde le style Laravel standard mais on ajoute une couche `Services` pour la logique métier complexe (calcul de moyennes, workflow, OCR), et une couche `Actions` pour les opérations transactionnelles.

```
app/
  Actions/            # Actions métier (ValidateNotes, LockModule, PublishBulletin)
  Enums/              # NoteStatus, Role, Decision, Mention
  Http/
    Controllers/
    Livewire/         # Composants Livewire (Dashboard, ValidationTable, ScanUploader)
    Middleware/
    Requests/
  Jobs/               # ProcessOcr, GenerateBulletin, SendDigest
  Models/             # Eloquent models
  Policies/           # Autorisations fines
  Services/
    Ocr/              # TesseractOcrService, OcrResultParser
    Grading/          # GradeCalculator, DeliberationService
    Export/           # PdfBulletinExporter, ExcelPvExporter
  Observers/
database/
  factories/
  migrations/
  seeders/
resources/
  views/
    livewire/
    pdf/              # Templates DomPDF (bulletin, releve, pv)
    layouts/
tests/
  Feature/
  Unit/
```

### Choix d'autorisation

- Spatie Permission pour les rôles (Admin, ChefDepartement, ChefFiliere, Scolarite, Enseignant, Etudiant).
- Policies Laravel pour les décisions fines (ex. un ChefFiliere ne voit que les modules de sa filière).
- Scopes Eloquent pour filtrer automatiquement (ex. `Module::forUser($user)`).

### Environnements

- Un seul fichier `.env` local sur ta machine.
- Config minimale : `APP_ENV=local`, `DB_CONNECTION=mysql`, `QUEUE_CONNECTION=database`, `MAIL_MAILER=log`, `FILESYSTEM_DISK=local`.
- Pour la démo : un terminal avec `php artisan serve`, un second avec `php artisan queue:work`.
- Pas de staging, pas de production, pas de Docker.

### CI / tests

- Pas de CI/CD pour un projet étudiant local.
- Tests Pest **optionnels** mais recommandés sur 3-4 points : calcul des moyennes, compensation, workflow de validation, calcul de mention. Ça impressionne en soutenance.
- `php artisan test` suffit pour les lancer.

## Modèle de données

Entités principales (version MVP). Chaque entité équivaut à un model Eloquent + migration + factory + seeder.

### Entités et attributs clés

| Entité | Attributs clés | Notes |
| --- | --- | --- |
| `users` | id, nom, prenom, email, password, telephone, avatar, actif | Partagée tous rôles |
| `roles` + `permissions` | (Spatie) | Admin, ChefDept, ChefFiliere, Scolarite, Enseignant, Etudiant |
| `departments` | id, code, nom, chef\_id (FK users) |  |
| `filieres` | id, code, nom, department\_id, chef\_id |  |
| `niveaux` | id, code (L1, L2, L3, M1, M2), ordre | Table de ref |
| `annees_academiques` | id, libelle (2025-2026), date\_debut, date\_fin, est\_active | Une seule active |
| `promotions` | id, filiere\_id, niveau\_id, annee\_academique\_id | Un triplet unique |
| `semestres` | id, code (S1…S6), niveau\_id, ordre |  |
| `sessions_examen` | id, promotion\_id, semestre\_id, type (normale/rattrapage), date\_debut, date\_fin |  |
| `modules` | id, code, intitule, filiere\_id, semestre\_id, credits\_ects, coefficient, poids\_cc, poids\_exam, note\_eliminatoire, responsable\_id (FK users), actif |  |
| `etudiants` | id, user\_id (nullable si pas de compte), matricule, nom, prenom, date\_naissance, lieu\_naissance, genre, email |  |
| `inscriptions` | id, etudiant\_id, promotion\_id, groupe (A/B…), statut (inscrit/démissionnaire/diplômé) | Une inscription par année |
| `feuilles_notes` | id, module\_id, session\_examen\_id, uploader\_id (FK users), fichier\_path, type\_fichier, ocr\_confiance, statut (uploaded, processing, ocr\_done, correction\_needed, ready), created\_at | Le document scanné brut |
| `notes` | id, feuille\_id (nullable), etudiant\_id, module\_id, session\_examen\_id, note\_cc, note\_exam, moyenne (calculée), statut (brouillon/soumis/valide\_filiere/verrouille/rejete/en\_correction), raison\_rejet, submitted\_by, validated\_by, locked\_by, timestamps | Une ligne par étudiant/module/session |
| `moyennes_semestrielles` | id, etudiant\_id, semestre\_id, session\_examen\_id, moyenne, est\_validee, mode\_validation (directe/compensation) | Calculé |
| `moyennes_annuelles` | id, etudiant\_id, annee\_academique\_id, moyenne, mention, decision\_jury | Calculé à la délibération |
| `jurys` | id, promotion\_id, semestre\_id, date\_deliberation, president\_id |  |
| `bulletins` | id, etudiant\_id, semestre\_id, session\_examen\_id, pdf\_path, hash, genere\_le | Immuable une fois signé |
| `pv_deliberations` | id, jury\_id, pdf\_path, hash, genere\_le |  |
| `notifications` | (Laravel) |  |
| `audits` | (Spatie Auditing) | Automatique |
| `activity_log` / `logs_acces` | id, user\_id, action, ip, user\_agent, created\_at | Connexions et actions sensibles |

### Relations principales

- `User` 1-N `Module` (responsable).
- `User` M-N `Role` via Spatie.
- `Department` 1-N `Filiere` 1-N `Promotion`.
- `Promotion` N-N `Etudiant` via `Inscription`.
- `Promotion` 1-N `SessionExamen` et 1-N `Module` (via `Filiere` + `Semestre`).
- `Module` 1-N `FeuilleNotes` 1-N `Note`.
- `Etudiant` 1-N `Note`.
- `Etudiant` 1-N `MoyenneSemestrielle`, 1-N `MoyenneAnnuelle`.
- `Jury` 1-N `PvDeliberation`.

### Contraintes importantes

- Unicité `(matricule)` sur `etudiants`.
- Unicité `(code)` sur `modules`, `filieres`, `departements`.
- Unicité `(etudiant_id, module_id, session_examen_id)` sur `notes`.
- Unicité `(filiere_id, niveau_id, annee_academique_id)` sur `promotions`.
- Une seule `annee_academique` avec `est_active = true` à un instant donné.
- Les notes verrouillées sont **immuables** (observer qui refuse update).

### Index conseillés

- `notes (statut, module_id)` pour la table de validation.
- `notes (etudiant_id, module_id)` pour les bulletins.
- `feuilles_notes (statut, created_at)` pour la queue OCR.
- `audits (auditable_type, auditable_id)` pour l'historique.

### Diagramme simplifié

```
User ---< Role (Spatie)
User ---< Module (responsable)
User ---< FeuilleNotes (uploader)

AnneeAcademique ---< Promotion
Departement ---< Filiere ---< Promotion
Niveau ---< Promotion
Promotion ---< Inscription >--- Etudiant

Filiere ---< Module >--- Semestre
Module ---< FeuilleNotes ---< Note >--- Etudiant
SessionExamen ---< FeuilleNotes

Etudiant ---< MoyenneSemestrielle >--- Semestre
Etudiant ---< MoyenneAnnuelle >--- AnneeAcademique

Jury ---< PvDeliberation
Etudiant ---< Bulletin >--- Semestre
```

## Rôles & workflow

### Matrice simplifiée des permissions

| Action | Admin | Chef Dépt | Chef Filière | Scolarité | Enseignant | Étudiant |
| --- | --- | --- | --- | --- | --- | --- |
| Gérer utilisateurs & rôles | ✓ |  |  |  |  |  |
| Gérer départements | ✓ |  |  |  |  |  |
| Gérer filières / modules | ✓ | ✓ (son dépt) |  |  |  |  |
| Attribuer responsable module | ✓ | ✓ (son dépt) |  |  |  |  |
| Gérer étudiants / inscriptions | ✓ |  |  | ✓ |  |  |
| Importer notes CSV | ✓ |  |  | ✓ |  |  |
| Scanner / uploader feuille | ✓ |  |  | ✓ | ✓ (ses modules) |  |
| Corriger OCR | ✓ |  |  | ✓ | ✓ (ses modules) |  |
| Soumettre notes |  |  |  |  | ✓ (ses modules) |  |
| Valider en filière | ✓ |  | ✓ (sa filière) |  |  |  |
| Rejeter note | ✓ |  | ✓ (sa filière) | ✓ |  |  |
| Verrouiller module | ✓ |  | ✓ (sa filière) |  |  |  |
| Lancer délibération / jury | ✓ |  | ✓ (sa filière) | ✓ |  |  |
| Générer bulletins / PV | ✓ |  |  | ✓ |  |  |
| Exporter données brutes | ✓ |  |  | ✓ |  |  |
| Consulter ses notes |  |  |  |  |  | ✓ |
| Télécharger son bulletin |  |  |  |  |  | ✓ (verrouillé uniquement) |
| Lire journal d'audit | ✓ |  |  |  |  |  |

### Workflow d'une note (5 états + 2 annexes)

```
[Brouillon]
   | Enseignant soumet (ou Scolarité pour import CSV)
   v
[Soumis] ---Chef Filière rejette---> [Rejeté] -(retour enseignant)-> [Brouillon]
   |
   | Chef Filière valide
   v
[Validé filière]
   |
   | Chef Filière ou Scolarité verrouille le module
   v
[Verrouillé]  (immuable sauf réouverture par Admin pour correction)

État annexe: [En correction] si OCR < seuil de confiance (retour éditeur)
```

### Règles d'état

- Une note en `Brouillon` peut être éditée librement par l'enseignant qui l'a créée.
- `Soumis` : lecture seule pour l'enseignant, visible pour le Chef de Filière.
- `Rejeté` : retour en Brouillon côté enseignant avec le motif.
- `Validé filière` : plus modifiable sauf par Chef Filière ou Admin (avec audit).
- `Verrouillé` : immuable. Déverrouillage uniquement par Admin, action auditée, qui remet en `Validé filière`.
- `En correction` : OCR a levé un seuil, un humain doit relire.

### Règles de lancement d'une délibération

- Tous les modules d'un semestre pour une promotion doivent être `Verrouillé` avant lancement.
- Au lancement, calcul des moyennes semestrielles + application des mentions + décision du jury.
- Le PV est généré + hashé (SHA-256) + archivé. Toute réouverture après création du PV génère un PV rectificatif.

### Règles de notification

| Événement | Destinataire | Canal |
| --- | --- | --- |
| Feuille uploadée | Uploader | in-app |
| OCR terminé (succès) | Uploader | in-app |
| OCR échoué / correction requise | Uploader | in-app + email |
| Note soumise | Chef Filière | in-app |
| Note rejetée | Enseignant d'origine | in-app + email |
| Note validée | Enseignant d'origine | in-app |
| Module verrouillé | Scolarité + Chef Dépt | in-app |
| Bulletin disponible | Étudiant | in-app + email |
| Alerte système (fichier corrompu, moyenne critique) | Admin + Scolarité | in-app |

## Roadmap de développement

Découpage en phases incrémentales. Chaque phase est une PR / un lot livrable. À attaquer avec Claude Code dans l'ordre.

### Phase 0 — Fondations (1 session)

- `laravel new gradesafe`.
- Setup Tailwind + Livewire + Breeze (ou Fortify directement).
- Mise en place des packages (Spatie Permission, auditing, pest).
- Setup du layout principal (sidebar + topbar) en Blade.
- Configuration de la base MySQL + `php artisan migrate`.
- Setup git + .gitignore + `.env.example`.

### Phase 1 — Authentification & rôles (1 session)

- Migration + seeder des 6 rôles et de leurs permissions.
- Pages login / register / password reset.
- 2FA TOTP via `pragmarx/google2fa-laravel`.
- Middleware `role:` sur les routes.
- Seed d'un admin par défaut.
- Page « Profil et Compte » (maquette gestion\_des\_profils\_et\_comptes).

### Phase 2 — Gestion académique (1-2 sessions)

- Migrations : departements, filieres, niveaux, annees\_academiques, promotions, semestres, modules, sessions\_examen.
- Modèles + factories + seeders de démo.
- CRUD Livewire pour chaque entité.
- Page « Configuration Académique » (maquette gestion\_modules\_et\_filieres).
- Import CSV des modules.

### Phase 3 — Gestion étudiants (1 session)

- Migrations : etudiants, inscriptions.
- CRUD + import CSV.
- Rattachement à une promotion par année.
- Gestion des groupes de TD.

### Phase 4 — Importation & OCR (2 sessions)

- Formulaire d'importation Livewire avec drag & drop (maquette importation).
- Migration `feuilles_notes`.
- Job `ProcessOcrJob` avec Tesseract.
- Parsing des résultats + création des notes en brouillon.
- Vue de correction manuelle côte à côte (image + formulaire).

### Phase 5 — Workflow de validation (1-2 sessions)

- Migration `notes` + enum statut.
- Page « Consultation & Validation » (maquette validation).
- Actions : soumettre, valider en lot, rejeter en lot, verrouiller module.
- Policies + scopes par rôle.
- Notifications in-app + email.
- Audit log automatique via `owen-it/laravel-auditing`.

### Phase 6 — Calcul & délibération (1 session)

- Service `GradeCalculator` : calcul moyennes module / semestre / annuelle.
- Service `DeliberationService` : prépare les jurys, applique les décisions.
- Mentions + décisions du jury.
- Gestion session de rattrapage.

### Phase 7 — Exports & rapports (1 session)

- Page « Exportation » (maquette exportation).
- Génération PDF bulletin + relevé + PV via DomPDF.
- Export Excel des notes consolidées.
- Historique des exports.
- Hash SHA-256 des documents officiels.

### Phase 8 — Tableau de bord & alertes (1 session)

- Dashboard par rôle (maquettes tableau\_de\_bord\_1 et 2).
- KPI : feuilles scannées, modules actifs, validations requises, alertes.
- Alertes système : fichier corrompu, moyenne critique, doublons, incohérences.
- Activité récente temps réel.

### Phase 9 — Archives & recherche (0.5 session)

- Page archives par année académique.
- Recherche avancée (étudiant, filière, module, département, période).
- Verrouillage après clôture d'année.

### Phase 10 — Portail étudiant (0.5 session)

- Vue simplifiée : mes notes par semestre, téléchargement bulletin si verrouillé.

### Phase 11 — Hardening & tests (1 session)

- Quelques tests Pest sur les calculs de moyennes, la compensation et le workflow (clé pour la soutenance).
- Seeder de démo riche : 1 admin, 2 enseignants, 1 chef de filière, 1 scolarité, 20 étudiants, 5 modules, notes partiellement saisies à différents états.
- `README.md` avec instructions d'installation locale : clone → `composer install` → `npm install && npm run build` → copier `.env.example` en `.env` → `php artisan key:generate` → `php artisan migrate --seed` → `php artisan serve`.
- Commande artisan `php artisan gradesafe:demo` : `migrate:fresh --seed` + message de bienvenue avec les identifiants de démo.
- Export de la base MySQL en `.sql` sauvegardé dans `database/demo.sql` pour recharger rapidement la veille de la soutenance.

### Estimation totale

Environ **11-13 sessions de dev** (1 session ≈ 2-4h). Pour une soutenance, on peut aussi couper après la Phase 7 avec un dashboard minimal, ce qui donne une démo cohérente et complète.

## Prompt initial pour Claude Code

Pour démarrer rapidement, crée un fichier `CLAUDE.md` à la racine du projet avec ce contenu (il sert de mémoire persistante pour Claude Code sur ce projet). Ensuite, ouvre Claude Code dans le dossier du projet et lance Phase 0.

### Contenu suggéré pour `CLAUDE.md`

```markdown
# GradeSafe — Mémoire projet

## Produit
Plateforme Laravel de numérisation, validation et archivage des notes académiques.
**Projet étudiant qui tourne en LOCAL sur ma machine Windows** (XAMPP ou Laragon).
Pas de cloud, pas de prod, pas de CI/CD, pas de Docker.
Nom officiel: **GradeSafe** (ignorer EduSecure, GradeScanner, GradeSecure dans les maquettes).

## Stack
- PHP 8.3, Laravel 11.x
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
```

### Premier prompt à taper dans Claude Code

Dans le dossier `gradesafe` fraîchement créé, tape :

> Lis `CLAUDE.md` puis attaque **Phase 0** : installe Laravel 11, Tailwind, Livewire 3, puis configure MySQL en local via `.env`. Crée la structure de dossiers `app/Actions`, `app/Enums`, `app/Services/{Ocr,Grading,Export}`. Prépare un layout `resources/views/layouts/app.blade.php` avec une sidebar fixe à gauche et une topbar, dans le style des maquettes fournies (regarde `tableau_de_bord_2/code.html` comme référence). Termine par un commit initial.

### Rappel de la suite

Ensuite, enchaine Phase 1, Phase 2, etc. en demandant une phase à la fois. Avant chaque phase, relance Claude Code sur `CLAUDE.md` pour qu'il ait le contexte, puis dis simplement « passe à la Phase N ».

### Documents à partager avec Claude Code

Mets dans le dossier du projet, en plus des maquettes existantes :

- `CLAUDE.md` (contenu ci-dessus).
- Ce document, exporté en Markdown (bouton télécharger du doc, format `.md`), rangé dans `docs/analyse.md`.
- `docs/cahier_des_charges_original.pdf` (le PDF fourni).
