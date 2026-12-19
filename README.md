# GradeSafe

**Plateforme Laravel de numérisation, validation et archivage des notes académiques.**

Un enseignant scanne une feuille de notes → l'OCR en extrait les valeurs → le chef de filière valide → la scolarité verrouille → le jury délibère → l'étudiant télécharge son bulletin PDF. Tout est tracé, immuable une fois verrouillé, et conforme aux règles de calcul UAHB (compensation, mentions, décisions jury).

Projet d'atelier Backend II — tourne en local sur Windows avec XAMPP.

> 🚀 **Nouvelle contributrice ou nouveau contributeur ?** Commence par le [guide d'installation détaillé (INSTALL.md)](INSTALL.md) — prérequis, pas à pas et pièges fréquents.

---

## Stack

| Couche | Choix |
|---|---|
| Langage | PHP 8.3 |
| Framework | Laravel 13.x |
| Base de données | MySQL 8 (via XAMPP) |
| UI | Blade + Livewire 3 + TailwindCSS |
| Auth | Laravel Breeze (Livewire) |
| Rôles & permissions | Spatie Laravel Permission |
| OCR | Tesseract + `thiagoalessio/tesseract_ocr` (avec fallback Mock) |
| Exports | DomPDF (`barryvdh/laravel-dompdf`) + Excel (`maatwebsite/excel`) |
| Audit log | `owen-it/laravel-auditing` |
| Queue | driver `database` (pas de Redis) |
| Tests | Pest 4 — 54 tests, 135 assertions |

---

## Rôles et parcours

Six rôles définis par CLAUDE.md, chacun avec sa propre sidebar et ses permissions :

| Rôle | Peut faire |
|---|---|
| **Admin** | Tout (y compris gestion utilisateurs, audit log) |
| **ChefDepartement** | Gérer filières, modules, départements |
| **ChefFiliere** | Valider / verrouiller les notes, délibérer en jury |
| **Scolarite** | Importer étudiants, gérer scans, exporter bulletins et Excel brut |
| **Enseignant** | Scanner une feuille, corriger l'OCR, soumettre ses notes |
| **Etudiant** | Consulter ses notes verrouillées, télécharger son bulletin PDF |

---

## Workflow métier

```
┌──────────┐    ┌──────────┐    ┌──────────┐    ┌──────────────┐    ┌───────────┐
│ Upload   │───▶│ OCR auto │───▶│ Brouillon│───▶│    Soumis    │───▶│  Validé   │
│ PDF/img  │    │ (queue)  │    │  (ensei- │    │ (enseignant) │    │  filière  │
└──────────┘    └──────────┘    │  gnant)  │    └──────────────┘    │(chef fil.)│
                                └──────────┘                        └─────┬─────┘
                                                                          │
                                                                          ▼
┌──────────┐    ┌──────────────┐    ┌──────────────┐    ┌───────────────────┐
│ Bulletin │◀───│   Exports    │◀───│ Délibération │◀───│    Verrouillé     │
│   PDF    │    │ PDF / Excel  │    │     jury     │    │   (immuable —     │
│ étudiant │    │ (scolarité)  │    │ (chef fil.)  │    │  observer global) │
└──────────┘    └──────────────┘    └──────────────┘    └───────────────────┘
```

**Règles de calcul** (CLAUDE.md) :
- Note module = CC × 0.4 + Exam × 0.6 (poids configurable par module)
- Moyenne semestre = Σ(note × coeff) / Σ(coeff)
- Max(Normale, Rattrapage) retenu
- Compensation : moyenne ≥ 10 + modules entre 7 et 10 autorisés
- Note éliminatoire → Ajourné automatique
- Mentions : Passable (10), AB (12), B (14), TB (16)
- Décisions : Admis, Admis par compensation, Admis en dette, Ajourné, Redouble

---

## Démarrage local

**Prérequis** : PHP 8.3, Composer, Node.js 18+, XAMPP (MySQL) ou Laragon, MySQL 8.

```powershell
# 1. Cloner et installer
composer install
npm install
cp .env.example .env
php artisan key:generate

# 2. Démarrer MySQL dans XAMPP, puis créer la base
# (via phpMyAdmin ou en CLI : CREATE DATABASE gradesafe CHARACTER SET utf8mb4;)

# 3. Migrations + données de démo
php artisan migrate:fresh --seed
php artisan storage:link
npm run build

# 4. Lancer (2 terminaux)
php artisan serve           # Terminal 1 — HTTP sur http://127.0.0.1:8000
php artisan queue:work      # Terminal 2 — queue OCR
```

---

## Identifiants de démo

Seedés par `AdminUserSeeder`, `AcademicDemoSeeder` et `DemoUsersSeeder` :

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | `admin@gradesafe.local` | `password` |
| Chef de Département | `kone@gradesafe.local` | `password` |
| Chef de Filière | `diallo@gradesafe.local` | `password` |
| Scolarité | `scolarite@gradesafe.local` | `password` |
| Enseignant | `benali@gradesafe.local` | `password` |
| Enseignant | `mansouri@gradesafe.local` | `password` |
| Étudiant | `etudiant@gradesafe.local` | `password` |
| Étudiant | `etudiant2@gradesafe.local` | `password` |
| Étudiant | `etudiant3@gradesafe.local` | `password` |

Données seedées : 1 année 2026-2027, 5 niveaux (L1→M2), 2 départements (SI, SM), 3 filières (GI, GL, MA), 9 promotions, 10 modules, 18 sessions, 20 étudiants, 24 notes réparties sur les 6 statuts, 12 délibérations.

Les trois comptes étudiants sont automatiquement reliés aux trois étudiants qui ont le plus de notes verrouillées : chacun a des données propres à voir dans son portail « Mes notes », ce qui permet de démontrer l'isolation (un étudiant ne voit jamais les notes des autres).

---

## Scénario de démo pour la soutenance

Workflow complet **Brouillon → Soumis → Validé filière → Verrouillé → Portail étudiant** à jouer en 5 minutes :

1. **Benali (Enseignant)** se connecte avec `benali@gradesafe.local` → menu **Consultation & Validation**.
   - Repérer une note de ses modules (INF-101, INF-102, INF-201, INF-205) au statut **Brouillon**.
   - Cliquer **Soumettre** → la note passe en **Soumis**.
   - Montrer que Benali n'a aucun bouton « Valider » (séparation des rôles).

2. **Diallo (Chef de Filière)** se connecte avec `diallo@gradesafe.local` → menu **Consultation & Validation**.
   - Retrouver la note en **Soumis**.
   - Cliquer **Valider** → la note passe en **Validé filière**.
   - Cliquer **Verrouiller** → la note passe en **Verrouillé** (immuable).

3. **Preuve d'immuabilité** : depuis l'admin ou le menu notes, tenter de modifier une note verrouillée → l'observer bloque avec le message *« Note verrouillée : toute modification est interdite. »* (couvert par `NoteObserverTest`).

4. **Portail étudiant** : se connecter avec `etudiant@gradesafe.local` → menu **Mes notes**.
   - La note tout juste verrouillée s'affiche, à côté des autres notes verrouillées et des délibérations.
   - Télécharger le bulletin PDF depuis **Exports & Rapports**.

5. **(Bonus) Jury & délibération** : avec `diallo@gradesafe.local` → menu **Jurys & Délibération**, choisir une promotion + un semestre → **Délibérer tout** → tableau des décisions (Admis / Admis par compensation / Ajourné…) alimenté par `GradingService` (couvert par 8 tests Pest).

---

## Démo OCR sans Tesseract

Si Tesseract n'est pas installé sur la machine, `OcrFactory` bascule automatiquement sur `MockOcrService` qui lit le fichier en texte brut. Pour tester le pipeline complet :

1. Créer un fichier `demo.txt` :
   ```
   ETU000001;14;12
   ETU000002;10;8
   ETU000003;16;17
   ```
2. Login → **Importation / Scan** → choisir un module + une session → uploader `demo.txt`
3. Le job queue parse, crée les notes en Brouillon, confiance = 100

---

## Tests

```powershell
php artisan test                      # suite complète (~14 s)
php artisan test --testsuite=Unit     # tests purs (<1 s)
php artisan test --filter=Grading     # juste GradingService
```

**54 tests / 135 assertions — tous verts :**
- `OcrResultParserTest` (9 cas : séparateurs, virgule décimale, clamp 0-20…)
- `MentionJuryTest` (6 cas : seuils 10/12/14/16)
- `NoteObserverTest` (7 cas : verrouillage immuable + recalcul moyenne)
- `GradingServiceTest` (8 cas : arbre de décision complet)
- Tests Breeze standards (auth, profil, register, logout)

---

## Structure du projet

```
app/
├── Enums/              # 7 enums métier (Role, Permission, StatutNote…)
├── Exports/            # Classes XLSX (NotesRawExport)
├── Http/Controllers/   # Export, Scan (fichier binaire auth)
├── Jobs/               # ProcessOcrJob (queue)
├── Livewire/           # Academic, Admin, Exports, Jurys, Notes, Portal, Scan, Students
├── Models/             # Noms FR (Etudiant, Module, Filiere, Note…)
├── Observers/          # NoteObserver (verrouillage bloquant)
├── Policies/           # NotePolicy (transitions autorisées)
└── Services/           # Grading, Ocr (driver Tesseract + Mock), Export (PDF)

database/
├── migrations/         # 16 tables métier + audits
├── seeders/            # RolePermission + AdminUser + AcademicDemo + StudentsDemo
│                       # + NotesDemo + DeliberationsDemo
└── factories/          # Factory par entité

resources/views/
├── layouts/            # app.blade.php + sidebar + topbar + toasts
├── livewire/           # Toutes les pages Livewire
├── pdf/                # Templates Blade pour DomPDF (_shared, bulletin, pv)
└── pages/auth/         # Breeze (relookées GradeSafe)

tests/
├── Feature/            # NoteObserver, GradingService, auth, profile
└── Unit/               # OcrResultParser, MentionJury
```

---

## Hors scope (volontairement)

CLAUDE.md précise ce que GradeSafe **ne fait pas** :

- Pas de Docker, pas de CI/CD, pas de cloud — le projet tourne en local
- Pas de 2FA ni de biométrie (évolution future)
- Pas d'intégration SIS, pas d'API externe, pas d'IA de prédiction
- Pas de Redis (queue sur DB), pas de S3 (storage local)

Ces limitations sont **des choix explicites** du cahier des charges, pas des oublis.

---

## Documentation complémentaire

- `CLAUDE.md` — mémoire projet, règles métier, conventions
- `docs/analyse.md` — cahier des charges révisé, architecture, modèle de données, roadmap
- `maquettes/` — 7 maquettes HTML sources

---

## Licence

Projet académique UAHB — atelier Backend II.
