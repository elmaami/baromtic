# BAROMTIC — Plateforme

Baromètre de satisfaction des utilisateurs de services de télécommunications mobiles au Sénégal.

Application **Laravel 11** (PHP 8.3+) avec **PostgreSQL**, authentification **Laravel Breeze** et gestion des rôles via **spatie/laravel-permission**.

---

## 1. Prérequis

- PHP **8.3** ou supérieur, avec les extensions : `pdo_pgsql`, `mbstring`, `xml`, `curl`, `zip`, `bcmath`, `intl`, `tokenizer`, `openssl`
- **Composer** 2.x
- **Node.js** 18+ et **npm**
- **PostgreSQL** 14+

---

## 2. Installation locale (première fois)

Ce dépôt contient le code source du projet, **mais pas le dossier `vendor/`** (dépendances PHP) ni `node_modules/` (dépendances JS). Il faut les installer :

```bash
# 1. Installer les dépendances PHP (crée le dossier vendor/)
composer install

# 2. Installer les dépendances JavaScript
npm install

# 3. Copier le fichier d'environnement (déjà fait si .env existe)
cp .env.example .env

# 4. Générer la clé d'application
php artisan key:generate
```

### Configurer la base de données

Créez une base PostgreSQL puis renseignez les identifiants dans `.env` :

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=baromtic
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe
```

Création de la base (exemple) :

```bash
createdb baromtic
# ou via psql :
# psql -U postgres -c "CREATE DATABASE baromtic;"
```

### Finaliser l'authentification (Laravel Breeze)

Le projet **déclare** Breeze mais ne l'a pas encore « scaffoldé » (les vues de login/register). Après `composer install` :

```bash
php artisan breeze:install blade
```

> Breeze générera les vues d'authentification et écrasera `routes/auth.php` avec les vraies routes. Répondez « oui » si l'on vous propose d'installer les tests.

### Migrer et peupler la base

```bash
php artisan migrate --seed
```

Cela crée toutes les tables et insère :
- les **4 rôles** (admin, enquêteur, opérateur, public),
- les **14 régions** du Sénégal,
- les **3 opérateurs** (Orange/Sonatel, Yas, Expresso),
- les **définitions de KPI** (satisfaction, NPS, etc.),
- un **compte administrateur** : `admin@baromtic.sn` / `password` *(à changer immédiatement)*.

### Lancer le serveur de développement

```bash
# Terminal 1 — serveur PHP
php artisan serve

# Terminal 2 — assets front (Vite)
npm run dev
```

Application accessible sur **http://localhost:8000**.

---

## 3. Intégration du thème ThemeForest

Le projet est préparé pour recevoir votre thème :

1. Copiez les fichiers du thème dans `public/assets/theme/` (sous-dossiers `css/`, `js/`, `images/`, `fonts/`…).
2. Ouvrez `resources/views/layouts/app.blade.php` : des emplacements commentés indiquent où référencer les CSS et JS du thème.
3. Remplacez le contenu de `resources/views/layouts/partials/header.blade.php` et `footer.blade.php` par le header/footer du thème.
4. Adaptez les vues (`resources/views/public/`, `resources/views/dashboard/`) au balisage HTML du thème.

> Astuce : gardez les directives Blade (`@extends`, `@section`, `@yield`, `{{ route(...) }}`) et injectez-y le HTML du thème, plutôt que l'inverse.

---

## 4. Architecture du projet

```
app/
├── Enums/           # Types métier (UserRole, EnqueteStatut, TypeQuestion...)
├── Http/
│   ├── Controllers/ # DashboardController, Public/BarometreController...
│   └── Requests/    # Validation (Form Requests)
├── Jobs/
│   └── CalculKpiJob.php   # Calcul mensuel des indicateurs (planifié)
├── Models/          # 15 modèles Eloquent (diagramme de classes du mémoire)
└── Providers/

database/
├── migrations/      # 18 migrations (tables du diagramme UML)
├── seeders/         # Régions, opérateurs, KPI, rôles, admin
└── factories/

routes/
├── web.php          # Routes publiques + dashboard + admin
└── console.php      # Planification du CalculKpiJob (mensuel)
```

### Modèle de données (résumé)

`Region → Commune → SiteRadio → KpiQos` (volet réseau/QoS)
`Enquete → Questionnaire → Question → Reponse` (volet collecte)
`User → PanelMembre` (panel rotatif) · `User → Reponse` · `User → Reclamation`
`KpiDefinition → KpiValeur` (indicateurs calculés, ventilés par opérateur/région)

Le **CalculKpiJob** agrège les `reponses` d'une période (mois) pour produire les `kpi_valeurs` publiées sur le tableau de bord — conformément au diagramme de séquence du mémoire.

---

## 5. Commandes utiles

```bash
php artisan migrate:fresh --seed   # Réinitialise et repeuple la base
php artisan queue:work             # Traite les jobs en file (calcul KPI)
php artisan schedule:work          # Lance le planificateur en local
php artisan tinker                 # Console interactive
./vendor/bin/pint                  # Formatage du code (style Laravel)
php artisan test                   # Lance les tests
```

Pour déclencher manuellement le calcul des indicateurs d'un mois :

```bash
php artisan tinker
>>> App\Jobs\CalculKpiJob::dispatch('2027-01');
```

---

## 6. Publier ce projet sur GitHub

Le dépôt Git est déjà initialisé avec un premier commit. Pour le pousser :

```bash
# 1. Créez un dépôt VIDE sur github.com (sans README, sans .gitignore)
#    Exemple : https://github.com/VOTRE-COMPTE/baromtic

# 2. Reliez votre dépôt local au dépôt distant
git remote add origin https://github.com/VOTRE-COMPTE/baromtic.git

# 3. Poussez le code
git branch -M main
git push -u origin main
```

Ensuite, dans VS Code + Claude Code, vous pourrez continuer le développement (contrôleurs de ressources, intégration du thème, formulaires de collecte, tableaux de bord Metabase, etc.).

---

## 7. Sécurité — à faire avant toute mise en ligne

- [ ] Changer le mot de passe du compte `admin@baromtic.sn`
- [ ] Mettre `APP_DEBUG=false` et `APP_ENV=production` en production
- [ ] Générer une nouvelle `APP_KEY` en production
- [ ] Configurer HTTPS et les sauvegardes de la base
- [ ] Renseigner un vrai service mail (`MAIL_*`)

---

*Projet généré comme squelette de départ pour le mémoire BAROMTIC. Licence MIT.*
