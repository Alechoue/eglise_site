# Récapitulatif du projet

État vérifié depuis le dépôt le 28 novembre 2026. La branche est `main`, en avance de 8 commits sur `origin/main`. Aucun fichier n'était modifié avant la création de ce récapitulatif.

## 1. Chronologie

**Tâche 1 — Fondations.** Commit `b54052e`. Configuration française et fuseau configurés, identité centralisée dans `config/church.php`, layout `<x-layouts.app>`, en-tête, menu mobile, pied de page et accueil initial. Fichiers principaux : `config/app.php`, `config/church.php`, `resources/views/components/layouts/app.blade.php`, `resources/views/components/header.blade.php`, `resources/views/components/footer.blade.php`, `resources/views/pages/home.blade.php`, `routes/web.php`.

**Tâche 2 — Design.** Commit `64bd53e`. Jetons bleu-violet/doré dans `resources/css/app.css` et composants `button`, `section-title`, `card`, `alert`.

**Tâche 3 — Pages statiques.** Commit `967c2f5`. Pages accueil, à propos, horaires et lieu, prédications et don mises en place avec menu. Fichiers principaux : `resources/views/pages/*.blade.php` et `routes/web.php`.

**Tâche 4 — Événements et annonces.** Commit `7afc022`. Ajout des migrations, modèles, factories, seeders, contrôleurs, vues, pagination, filtres publié/à venir et affichage des dates en français. Fichiers principaux : `database/migrations/2026_11_26_164523_create_events_table.php`, `...164524_create_announcements_table.php`, `app/Models/{Event,Announcement}.php`, `app/Http/Controllers/{Event,Announcement,Page}Controller.php`, dossiers `resources/views/events/` et `resources/views/announcements/`.

**Tâche 5 — Galerie.** Commit `8f8bdff`. Ajout des albums/photos, de leurs factories, migrations, contrôleur, grille lazy, disque `uploads` et service `PhotoStorage` redimensionnant en WebP avec miniature. Fichiers principaux : `app/Services/PhotoStorage.php`, `config/filesystems.php`, migrations et modèles d'album/photo, `database/seeders/AlbumSeeder.php`, vues `resources/views/gallery/`.

**Tâche 6 — Contact.** Commit `ece4c63`. Ajout de `ContactController`, `ContactRequest`, mailable et vue. Validation, champ honeypot, CSRF, `throttle:5,1`, confirmation et écriture possible dans les logs. Fichiers principaux : `app/Http/Controllers/ContactController.php`, `app/Http/Requests/ContactRequest.php`, `app/Mail/ContactMessage.php`, `resources/views/contact/show.blade.php`, `resources/views/emails/contact.blade.php`, `tests/Feature/ContactTest.php`.

**Tâche 7 — SEO.** Commit `4ca81d7`. Titres et descriptions uniques, Open Graph, favicon existant référencé, robots avec sitemap, page 404 et sitemap `/sitemap.xml`. Fichiers principaux : `resources/views/components/layouts/app.blade.php`, `resources/views/errors/404.blade.php`, `resources/views/sitemap.blade.php`, `public/robots.txt`, `routes/web.php`.

**Tâche 8 — Tests.** Commit `0fb5dd2`. Complément des tests publics pour les routes restantes, le sitemap et une URL inconnue. Suite couvrant les modèles, pages, événements, annonces, galerie, photos, contact et seeders.

**Tâche 9 — Déploiement.** Commit `10ff96e`. Guide de mise en ligne créé dans `DEPLOY.md`, sans déploiement ni secret ajouté au dépôt.

## 2. Écarts et décisions

- Aucune dépendance application supplémentaire n'a été ajoutée : aucun paquet Intervention Image n'a été installé. Le redimensionnement est réalisé avec les fonctions PHP GD.
- Les extensions locales `pdo_sqlite` et `gd` ont été activées dans l'environnement PHP local pour exécuter les tests. Ces modifications sont locales au PHP installé, pas au dépôt.
- Le sitemap est retourné par une fermeture dans `routes/web.php` plutôt que par un contrôleur dédié ; cette solution reste légère et correspond au caractère statique du plan.
- Les images fictives de galerie sont des SVG locaux générés par `AlbumSeeder`, tandis que les uploads réels sont traités en WebP par `PhotoStorage`.
- Le contact est synchrone avec `MAIL_MAILER=log` en développement/test. Le honeypot porte le nom `website` et est traité comme champ interdit.
- `public/favicon.ico` était déjà présent et a été référencé par le layout ; aucun nouveau logo ou favicon fictif n'a été créé.
- Les données de démonstration sont limitées aux environnements `local` et `testing` dans `DatabaseSeeder`.
- Aucun lien symbolique `storage:link` n'a été créé ; le disque `uploads` pointe directement vers `public/uploads`.

## 3. Dépendances

**Composer direct actuellement installé :** Laravel Framework `12.70.1`, Tinker `2.11.1`, Pest `3.8.7`, Pest Laravel Plugin `3.2.0`, Faker `1.24.1`, Pint `1.30.4`, Sail `1.69.0`, Collision `8.9.5`, Mockery `1.6.15`, Pail `1.2.7` et Laravel Boost `2.10.3`. Aucun ajout Composer spécifique aux tâches 1 à 9 n'a été identifié après l'installation initiale du projet.

**npm direct :** Vite `7.3.8`, Tailwind CSS `4.3.5`, `@tailwindcss/vite` `4.3.5`, laravel-vite-plugin `2.1.0`, Axios `1.21.1` et concurrently `9.2.5`.

## 4. Base de données

Tables métier : `events`, `announcements`, `albums`, `photos`. Les migrations créent aussi les tables Laravel déjà présentes `users`, `cache` et `jobs`. `photos.album_id` supprime ses photos en cascade.

Seeders : `DatabaseSeeder`, `EventSeeder`, `AnnouncementSeeder`, `AlbumSeeder`. Le seeder fictif crée 4 événements, 3 annonces, 2 albums et 6 photos SVG. Les événements sont relatifs à la date courante, les annonces sont datées des 1 à 3 derniers jours et les données sont fictives.

## 5. Contenu fictif à remplacer

- `config/church.php` : `name`, `short_name`, `tagline`, `address`, `city`, `phone`, `email`, chaque entrée de `schedules`, `socials.facebook`, `socials.youtube`, `donation_url`, `map_url`.
- `resources/views/pages/home.blade.php` : titre « Bienvenue chez nous » et textes d'accueil.
- `resources/views/pages/about.blade.php` : histoire « fondée il y a vingt ans… » et textes de vision.
- `resources/views/pages/sermons.blade.php` : identifiant `VIDEO_ID`.
- `database/seeders/EventSeeder.php` : quatre événements et leurs descriptions.
- `database/seeders/AnnouncementSeeder.php` : trois annonces.
- `database/seeders/AlbumSeeder.php` : titres et légendes de « Fête de l'été » et « Journée solidaire ».
- `resources/css/app.css` : palette `brand`/`accent`.
- `public/favicon.ico` : remplacer l'icône actuelle par le vrai favicon.

## 6. Résultats de vérification

`php artisan test` : **25 tests réussis, 129 assertions**, en 2.63 secondes lors de la dernière exécution.

`npm run build` : réussi avec Vite `7.3.8`, 61 modules transformés ; manifest et assets générés dans `public/build/`.

`php artisan migrate:status` : les 7 migrations affichées sont toutes exécutées (3 migrations système + 4 migrations métier).

La vue de sitemap et une URL inconnue ont été vérifiées localement par HTTP : sitemap 200, 404 personnalisée obtenue.

## 7. Problèmes connus et limites

- Aucun hébergement réel n'a été testé ; les droits FTP, PHP, MySQL et la configuration de racine restent à valider chez le fournisseur.
- La lisibilité mobile 360 px, tablette 768 px et bureau 1280 px n'a pas été vérifiée par capture automatisée complète. Les classes sont responsive, mais cette partie reste une vérification manuelle.
- Le mail SMTP réel n'a pas été vérifié : le mode log/array a été testé, pas un serveur SMTP de production.
- Les illustrations de démonstration sont les fichiers SVG générés par le seeder, pas de vraies photos.
- Le favicon fourni n'a pas été remplacé par l'identité finale.
- L'état de déploiement ne doit pas lancer les seeders en production.

## 8. Commandes utiles

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run dev
php artisan serve
php artisan test
npm run build
php artisan migrate:status
```

Pour le déploiement détaillé, consulter `DEPLOY.md`.

## 9. Phase 2 — fiabilisation, administration et préparation de la mise en ligne

État vérifié le 2 décembre 2026. La phase 2 suit `AGENTS-phase-2.md`. La checklist de recette est préparée mais n'a pas encore été remplie. Aucun hébergeur réel n'a été utilisé.

### Chronologie

**A1 — Tests MySQL isolés.** Commit `f5127be`. `phpunit.xml` configure MySQL et la base de test distincte `eglise_site_test`, séparée de la base de développement `eglise_site`.

**A2 — Régressions explicites.** Commit `3fda2f4`. Les tests des événements futurs/publiés, du honeypot et du traitement d'images sont nommés explicitement.

**A3 — Repli JPEG.** Commit `59b00a1`. `PhotoStorage` utilise WebP si GD le permet, sinon JPEG ; les tests couvrent les deux chemins.

**B1 — Réglages et prédications en base.** Commit `61e2d37`. Ajout des réglages modifiables, du service de lecture avec valeurs de repli et cache, et des prédications gérées par données.

**B2 — Panneau Filament.** Commit `22b4222`. Panneau d'administration sur `/admin`, authentification et interface en français.

**B3 — Ressources de contenu.** Commit `78b9021`. Administration des événements, annonces, prédications, albums/photos et réglages du site.

**B4 — Rôles et permissions.** Commit `5b3da5d`. Profils Dev, Responsable, Éditeur et Photographe, permissions par section et politiques d'accès.

**B5 — Production et compte Dev.** Commit `18539a8`. Commande `church:create-dev`, `ProductionSeeder` sans contenu de démonstration et procédure de récupération de compte.

**B6 — Sécurité de l'administration.** Commit `742a9ef`. Protections des comptes, sessions et accès du panneau renforcées.

**B7 — Tests de l'administration.** Commit `c4e5728`. Tests des rôles, de l'anti-escalade, du compte Dev, des réglages, des photos et de l'assainissement du contenu.

**B8 — Documentation administrateur.** Commit `bfb10d1`. Guides dans `docs/ADMIN-MODE-EMPLOI.md` et `docs/PASSATION.md`.

**C1 — Dépendances sans outils de développement.** En attente. Les paquets de développement sont déclarés dans `require-dev`, mais l'installation sans dépendances de développement dans une copie temporaire et la vérification des pages publiques et de connexion ne sont pas encore documentées comme effectuées.

**C2 — Environnements.** Commit `48a1007`. Mise à jour de `.env.example` et création de `.env.production.example` sans identifiants réels.

**C3 — Diagnostic d'hébergement.** Commit `3725dc2`. Script autonome `deploy/check-env.php`.

**C4 — Réécriture à la racine web.** Commit `b8a3717`. Règles dans `deploy/htaccess-root.txt` et liste de contrôles d'accès.

**C5 — Construction Windows.** Commit `35acf89`. Script `deploy/build.ps1` pour préparer et valider l'archive de déploiement.

**C6 — Guide de déploiement sans SSH.** Commit `2222990`. `DEPLOY.md` réécrit en procédure numérotée, de la préparation de la base aux vérifications et au dépannage.

**D1 — Fiche de recette.** Commit `f867a6c`. `CHECKLIST-RECETTE.md` couvre les largeurs 360, 768 et 1280 px pour les pages publiques et les écrans d'administration, ainsi que l'accessibilité, les formulaires, la galerie et les profils. La fiche reste à remplir manuellement.

**D2 — Récapitulatif.** La présente section.

### Écarts et décisions

- Dépendances ajoutées pour l'administration : Filament `5.12.0` et `spatie/laravel-permission` `6.25.0`. Aucune dépendance Intervention Image n'a été ajoutée ; le traitement utilise GD.
- Les données de démonstration et la base de production sont séparées : `ProductionSeeder` prépare les réglages, rôles et permissions sans créer de contenu fictif.
- La suite utilise la base MySQL `eglise_site_test` configurée dans `phpunit.xml` ; aucun fichier `.env.testing` n'est présent. La base de développement est `eglise_site`.
- Lors de la validation D2, les dépendances de développement n'étaient pas présentes dans `vendor/` et la première commande `php artisan test` n'était donc pas disponible. Elles ont été restaurées depuis le lockfile sans modifier les manifests ; après `php artisan package:discover`, la suite complète a pu être exécutée.
- La validation D2 n'a pas exécuté `deploy/build.ps1` ni les tests manuels de la checklist. Le build Vite mentionné ci-dessous est `npm run build`, pas une validation complète de l'archive de déploiement.

### Dépendances et environnement relevés

Versions observées au moment de la validation : PHP `8.2.21`, Laravel `12.74.0`, Filament `5.12.0`, Spatie Permission `6.25.0` et Pest `3.8.7`. Les dépendances de développement restent dans `require-dev` : Pest, plugin Laravel de Pest, Faker, Pint, Sail, Pail, Collision, Mockery et Laravel Boost.

Le build front-end utilise Vite `7.3.8`, Tailwind CSS et `@tailwindcss/vite` `4.3.5`, laravel-vite-plugin `2.1.0`, Axios `1.21.1` et concurrently `9.2.5`. L'extension PHP `intl` a été confirmée active en local ; sa présence chez un hébergeur reste à vérifier avec le diagnostic.

### Résultats de vérification

- `php artisan test` : **50 tests réussis, 273 assertions**, en `30.23s`. La base ciblée était `eglise_site_test` (MySQL), conformément à `phpunit.xml`.
- `npm run build` : réussi avec Vite `7.3.8`, **61 modules transformés** ; CSS `49.48 kB` (`10.94 kB` gzippé), JavaScript `59.92 kB` (`22.51 kB` gzippé), terminé en `733 ms`.
- `php artisan about` : Laravel `12.74.0`, PHP `8.2.21`, environnement local, timezone `Africa/Porto-Novo`, locale `fr`, cache/session fichier et queue synchrone.
- `php artisan migrate:status` : **13 migrations exécutées**, comprenant les tables système, le contenu public, réglages/prédications et permissions/champs d'accès.
- La fiche D1 est contrôlée comme document (`git diff --check`) ; les vérifications visuelles et parcours qu'elle contient ne sont pas encore réalisés.

### Problèmes connus et vérifications restantes

- **C1 reste à faire** : dans une copie temporaire, exécuter `composer install --no-dev --optimize-autoloader` et vérifier que l'application et chaque page publique ainsi que la connexion `/admin` fonctionnent sans dépendances de développement.
- Le script `deploy/build.ps1` et l'archive produite doivent encore être exécutés/inspectés selon leur critère d'acceptation ; la réussite de `npm run build` seule ne valide pas cette étape.
- `CHECKLIST-RECETTE.md` doit être remplie manuellement : affichage aux trois largeurs, navigation clavier, contrastes, formulaire invalide puis valide, aperçu partagé, temps de chargement de la galerie et parcours des profils.
- L'hébergeur n'étant pas choisi, le script de diagnostic, les règles `.htaccess`, les droits d'écriture, l'import SQL, le SMTP et les uploads n'ont pas été vérifiés sur un serveur réel.
- Le SMTP de production, la réception effective des messages et la disponibilité de `intl` en production restent à confirmer. Si `intl` manque, arrêter la mise en place Filament et demander au propriétaire de choisir une option de repli.
- La base préparée et l'export SQL de production, le compte Dev définitif et les véritables contenus ne sont pas créés ici. Ne pas importer de données fictives en production.
- La présentation visuelle réelle et le temps de chargement dépendent de l'hébergement, des navigateurs, des appareils et des contenus finaux ; ils ne sont pas attestés par les tests automatisés.
