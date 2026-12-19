# Guide d'installation — GradeSafe

Ce guide te permet de lancer GradeSafe sur ta machine **Windows** en partant de zéro.
Tout le projet tourne en local, pas de cloud ni de Docker.

---

## 1. Prérequis à installer (une seule fois)

Ouvre chaque lien dans ton navigateur, télécharge et installe. **Dans cet ordre :**

| Outil | Version | Lien |
|---|---|---|
| **XAMPP** (fournit PHP + MySQL + Apache) | PHP 8.3 | https://www.apachefriends.org/download.html |
| **Composer** (gestionnaire de paquets PHP) | dernière | https://getcomposer.org/Composer-Setup.exe |
| **Node.js** (pour les assets Tailwind) | 18 LTS ou plus | https://nodejs.org/ |
| **Git** (pour cloner le dépôt) | dernière | https://git-scm.com/download/win |
| **Tesseract OCR** (lecture des scans) | 5.x | https://github.com/UB-Mannheim/tesseract/wiki |

### Vérifier que tout est bien installé

Ouvre un terminal **PowerShell** et tape les commandes une par une :

```powershell
php --version
composer --version
node --version
git --version
tesseract --version
```

Chaque commande doit afficher un numéro de version. Si l'une d'elles dit « commande inconnue », c'est que l'outil n'est pas dans le PATH Windows → redémarre PowerShell, puis la machine si besoin.

> **Astuce XAMPP** : si `php` n'est pas reconnu, ajoute `C:\xampp\php` au PATH système (Panneau de config → Variables d'environnement → Path → Nouveau).

---

## 2. Cloner le projet

Dans PowerShell, place-toi dans le dossier où tu veux mettre le projet (ex. `C:\Users\<toi>\Desktop`) :

```powershell
cd C:\Users\<toi>\Desktop
git clone https://github.com/AmiNdiaye/projet_gradesafe.git
cd projet_gradesafe
```

Tu es maintenant dans le dossier du projet.

---

## 3. Installer les dépendances

```powershell
composer install
npm install
```

- `composer install` télécharge Laravel, Livewire, Breeze, Spatie Permission, Tesseract wrapper, etc.
  Ça peut prendre 2-3 minutes.
- `npm install` télécharge Tailwind et les outils de build front.

---

## 4. Configurer l'environnement

```powershell
copy .env.example .env
php artisan key:generate
```

- `.env` est le fichier de config local (base de données, secrets). Il ne doit **jamais** partir sur Git.
- `key:generate` crée une clé de chiffrement unique pour ton install.

---

## 5. Créer la base de données

1. Lance **XAMPP Control Panel** → clique **Start** sur la ligne **MySQL**.
2. Clique **Admin** (toujours sur MySQL) → ça ouvre **phpMyAdmin** dans le navigateur.
3. En haut, onglet **SQL** → colle ceci et exécute :
   ```sql
   CREATE DATABASE gradesafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

Ensuite, ouvre `.env` dans un éditeur (VS Code, Notepad++) et vérifie que ces lignes correspondent à ton XAMPP :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gradesafe
DB_USERNAME=root
DB_PASSWORD=
```

> XAMPP utilise `root` sans mot de passe par défaut. Si tu as mis un mot de passe, renseigne-le ici.

---

## 6. Peupler la base + préparer les assets

```powershell
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
```

- `migrate:fresh --seed` crée toutes les tables **et** injecte les données de démo (comptes, étudiants, notes).
- `storage:link` crée le lien symbolique pour que les fichiers uploadés soient accessibles.
- `npm run build` compile Tailwind en CSS final.

---

## 7. Lancer l'application

Tu as besoin de **deux terminaux PowerShell ouverts en même temps**, tous les deux dans le dossier `projet_gradesafe`.

**Terminal 1 — le serveur web :**
```powershell
php artisan serve
```
→ Laravel tourne sur http://127.0.0.1:8000

**Terminal 2 — la queue OCR :**
```powershell
php artisan queue:work
```
→ Ne pas fermer : c'est ce qui traite les scans en arrière-plan.

Ouvre http://127.0.0.1:8000 dans ton navigateur. Tu dois voir la page d'accueil GradeSafe.

---

## 8. Se connecter

Utilise un des comptes de démo (mot de passe `password` pour tous) :

| Rôle | Email |
|---|---|
| Admin | `admin@gradesafe.local` |
| Chef de Département | `kone@gradesafe.local` |
| Chef de Filière | `diallo@gradesafe.local` |
| Scolarité | `scolarite@gradesafe.local` |
| Enseignant | `benali@gradesafe.local` |
| Étudiant | `etudiant@gradesafe.local` |

Pour la démo complète, suis le **scénario de soutenance** décrit dans le [README.md](README.md#scénario-de-démo-pour-la-soutenance).

---

## Pièges fréquents et solutions

### « SQLSTATE[HY000] [2002] No connection could be made »
→ MySQL n'est pas démarré. Va dans XAMPP → clique **Start** sur MySQL.

### « The stream or file could not be opened in append mode »
→ Permissions manquantes sur le dossier `storage/`. Depuis PowerShell :
```powershell
icacls storage /grant Everyone:F /t
icacls bootstrap\cache /grant Everyone:F /t
```

### « Class "Imagick" not found » ou OCR qui ne tourne pas
→ Vérifie que Tesseract est bien dans le PATH : `tesseract --version` doit répondre.
→ Sinon, le projet bascule automatiquement sur un **MockOcrService** qui lit des fichiers `.txt` à la place : upload un fichier texte avec le format `ETU000001;14;12` (une ligne par étudiant).

### « Port 8000 already in use »
→ Un autre process utilise 8000. Lance sur un autre port :
```powershell
php artisan serve --port=8001
```

### Après un `git pull`, l'app plante
Relance :
```powershell
composer install
php artisan migrate
npm run build
```

### Les modifs CSS ne se voient pas
→ Pour développer, utilise `npm run dev` à la place de `npm run build` (mode watch).

---

## Vérifier que tout marche

Depuis le dossier du projet :

```powershell
php artisan test
```

Tu dois voir **54 tests verts, 135 assertions**. Si ça passe, tout est bon.

---

## Pour contribuer

Le dépôt est partagé — tes commits vont directement sur `main`.

```powershell
git pull                       # avant de commencer, récupérer les modifs
# ...tu codes...
git add <fichiers>
git commit -m "feat: ma modif"
git push                       # envoie sur GitHub
```

Conventions de commit (cf. CLAUDE.md) : préfixer par `feat:`, `fix:`, `refactor:`, `docs:`, `test:`.

---

Bon courage ! En cas de blocage, les deux docs de référence sont :
- [README.md](README.md) — vue d'ensemble du projet
- [CLAUDE.md](CLAUDE.md) — règles métier et conventions
