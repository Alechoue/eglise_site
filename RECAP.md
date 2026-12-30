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

**C1 — Dépendances sans outils de développement.** Vérifié le 4 décembre 2026 dans une copie temporaire avec `composer install --no-dev --optimize-autoloader`. Les pages publiques testées et `/admin/login` ont toutes répondu HTTP 200. La copie temporaire a été supprimée. Écart de manifeste : `laravel/tinker` figure dans `require`, pas dans `require-dev`.

**C2 — Environnements.** Commit `48a1007`. Mise à jour de `.env.example` et création de `.env.production.example` sans identifiants réels.

**C3 — Diagnostic d'hébergement.** Commit `3725dc2`. Script autonome `deploy/check-env.php`.

**C4 — Réécriture à la racine web.** Commit `b8a3717`. Règles dans `deploy/htaccess-root.txt` et liste de contrôles d'accès.

**C5 — Construction Windows.** Commit `35acf89`. Script `deploy/build.ps1` exécuté le 4 décembre 2026 ; archive inspectée puis supprimée après validation, sans remplacer l'archive de déploiement préexistante.

**C6 — Guide de déploiement sans SSH.** Commit `2222990`. `DEPLOY.md` réécrit en procédure numérotée, de la préparation de la base aux vérifications et au dépannage.

**D1 — Fiche de recette.** Commit `f867a6c`. `CHECKLIST-RECETTE.md` couvre les largeurs 360, 768 et 1280 px pour les pages publiques et les écrans d'administration, ainsi que l'accessibilité, les formulaires, la galerie et les profils. La fiche reste à remplir manuellement.

**D2 — Récapitulatif.** La présente section.

### Écarts et décisions

- Dépendances ajoutées pour l'administration : Filament `5.12.0` et `spatie/laravel-permission` `6.25.0`. Aucune dépendance Intervention Image n'a été ajoutée ; le traitement utilise GD.
- Les données de démonstration et la base de production sont séparées : `ProductionSeeder` prépare les réglages, rôles et permissions sans créer de contenu fictif.
- La suite utilise la base MySQL `eglise_site_test` configurée dans `phpunit.xml` ; aucun fichier `.env.testing` n'est présent. La base de développement est `eglise_site`.
- `laravel/tinker` est dans `require` et non dans `require-dev`, contrairement à la liste précise de C1. Le retrait des dépendances de développement fonctionne néanmoins ; Tinker reste installé comme dépendance de production.
- Lors de la validation D2, les dépendances de développement n'étaient pas présentes dans `vendor/` et la première commande `php artisan test` n'était donc pas disponible. Elles ont été restaurées depuis le lockfile sans modifier les manifests ; après `php artisan package:discover`, la suite complète a pu être exécutée.
- La fiche D1 reste une recette manuelle ; les contrôles visuels et les parcours utilisateur ne sont pas couverts par la compilation Vite.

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

- **B5 n'est pas terminé** : le prompt caché de `church:create-dev` ne peut pas recevoir d'entrée via le processus PowerShell non interactif utilisé. La commande a échoué avec `validation.required`; aucun export SQL ni import n'a été lancé.
- La recette C4 sur Apache et les essais de refus `/.env`, `/vendor/autoload.php`, `/composer.json`, `/storage/logs/laravel.log` et `/artisan` restent à effectuer sur l'hébergement réel.
- `CHECKLIST-RECETTE.md` doit être remplie manuellement : affichage aux trois largeurs, navigation clavier, contrastes, formulaire invalide puis valide, aperçu partagé, temps de chargement de la galerie et parcours des profils.
- L'hébergeur n'étant pas choisi, les droits d'écriture, l'import SQL, le SMTP et les uploads n'ont pas été vérifiés sur un serveur réel.
- Le SMTP de production, la réception effective des messages et la disponibilité de `intl` en production restent à confirmer. Si `intl` manque, arrêter la mise en place Filament et demander au propriétaire de choisir une option de repli.
- La base préparée et l'export SQL de production, le compte Dev définitif et les véritables contenus ne sont pas créés ici. Ne pas importer de données fictives en production.
- La présentation visuelle réelle et le temps de chargement dépendent de l'hébergement, des navigateurs, des appareils et des contenus finaux ; ils ne sont pas attestés par les tests automatisés.

### Clôture de la phase 2 — vérifications du 4 décembre 2026

#### C1, C3 et C5

- **C1 — sans dépendances de développement :** `composer install --no-dev --optimize-autoloader` a réussi dans une copie temporaire. HTTP 200 a été obtenu pour `/`, `/a-propos`, `/horaires-et-lieu`, `/predications`, `/don`, `/evenements`, `/annonces`, `/galerie`, `/contact`, `/sitemap.xml`, `/robots.txt` et `/admin/login`. La copie et son serveur local ont ensuite été supprimés. La vérification de réponse ne constitue pas une recette visuelle.
- **C3 — diagnostic local :** `php deploy/check-env.php` a affiché PHP `8.2.21`; `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `intl` et `gd` à `OK`; GD WebP et JPEG à `OK`; `storage` et `bootstrap/cache` accessibles en écriture. Verdict local `intl OK` et `GD WebP disponible`. Cela ne prouve pas les extensions de l'hébergeur.
- **C5 — build :** `deploy/build.ps1` a terminé avec succès, sans fichier PHP de plus de 1 Mo. Le ZIP de vérification faisait `20,03 Mo` et contenait `15 166` entrées. Racine observée : `.claude`, `.editorconfig`, `.env.example`, `.env.production.example`, `.gitattributes`, `.gitignore`, `AGENTS.md`, `AGENTS-phase-2.md`, `app/`, `artisan`, `boost.json`, `bootstrap/`, `CHECKLIST-RECETTE.md`, `composer.json`, `composer.lock`, `config/`, `database/`, `deploy/`, `DEPLOY.md`, `docs/`, `package.json`, `package-lock.json`, `phpunit.xml`, `public/`, `README.md`, `RECAP.md`, `resources/`, `routes/`, `storage/`, `vendor/` et `vite.config.js`. Les chemins Filament `public/css/filament/filament/app.css` et `public/js/filament/filament/app.js` étaient présents ; `.env`, `node_modules/` et `tests/` étaient absents. Aucune entrée PHP supérieure à 1 Mo n'a été signalée. Le ZIP préexistant a été restauré à l'identique (SHA-256 `1CDAA7F2E78BE5DABC20A55E8ED16DDF81E724060735CCB6B4D7AD131B05FA51`), le ZIP de vérification a été supprimé.

#### B5 — résultat du test à blanc

Les bases dédiées `eglise_phase2_export_20261204` et `eglise_phase2_import_20261204` étaient absentes avant le test et ont été créées sans toucher à `eglise_site` ni à `eglise_site_test`. Les 13 migrations se sont exécutées sur la première base et `ProductionSeeder` a réussi. Le lancement non interactif de `php artisan church:create-dev` a affiché les prompts, mais n'a pas consommé les réponses redirigées ; la validation a échoué avec `validation.required` (code de sortie 1). Aucun compte Dev n'a été créé par cette tentative ; l'export SQL, son contrôle et l'import dans la seconde base n'ont donc pas été exécutés. Les deux bases partielles sont conservées et ne doivent pas être réutilisées comme si B5 était achevé. Aucun fichier SQL ni mot de passe de test n'a été conservé dans le dépôt. Correction à effectuer séparément : reprendre la procédure dans un vrai terminal interactif, puis continuer l'export/import ; cette correction n'a pas été appliquée.

#### Double authentification de Filament

La version installée est Filament `5.12.0` (`composer show filament/filament`). Le code installé expose `multiFactorAuthentication()` dans `vendor/filament/filament/src/Panel/Concerns/HasAuth.php`, avec les fournisseurs, une page d'enrôlement par défaut et l'option `isRequired` (booléen ou closure). Le profil est activé dans `AdminPanelProvider`; `User` implémente `HasAppAuthentication` et `HasAppAuthenticationRecovery`, et utilise leurs traits d'interaction. Le fournisseur `AppAuthentication` est configuré en mode récupérable. La migration `2026_12_01_152931_add_mfa_fields_to_users_table.php` ajoute les champs nécessaires. Lors de la clôture du 4 décembre, l'enrôlement d'un compte Dev réel n'avait pas été effectué.

#### Diagnostic et correctif MFA — 22 décembre 2026

`church:create-dev` crée bien le compte avec `is_dev => true`; le cast booléen de `User` expose ensuite cette valeur comme `true`. Le défaut venait du callback `isRequired: fn () => auth()->check() && ...` : dans Filament 5.12.0, l'option est évaluée pendant l'enregistrement des routes, avant qu'une requête authentifiée n'existe. Le callback renvoyait donc `false`, ce qui omettait le middleware MFA et la route d'enrôlement obligatoire.

La configuration enregistre maintenant les routes MFA et leur affecte `EnsureDevHasMultiFactorAuthentication`. Ce middleware, exécuté pendant la requête authentifiée, ne bloque que les comptes `is_dev` sans fournisseur MFA activé et les redirige vers `/admin/multi-factor-authentication/set-up`. Les autres rôles gardent l'accès au profil et peuvent démarrer volontairement l'activation par application; le fournisseur récupérable produit et stocke les codes de récupération. Aucun changement de comportement au-delà des exigences du guide n'est voulu. Les tests de régression couvrent les pages admin, l'accès après activation, le profil des trois rôles et les codes de récupération.

#### Tableau — définition de « terminé »

| Case | État | Preuve |
| --- | --- | --- |
| Tests MySQL sur une base distincte | Partiel | Résultat historique de cette section : `php artisan test`, 50 tests/273 assertions sur `eglise_site_test`; non relancé pendant cette clôture. |
| Repli JPEG fonctionnel et testé | Preuve historique | `tests/Feature/Services/PhotoStorageTest.php`, test `stores JPEG images and a JPEG thumbnail when WebP is unavailable`; suite historique rapportée réussie. |
| Contenus modifiables depuis l'administration, avec valeurs par défaut | Partiel | `tests/Feature/Services/SiteSettingsTest.php` (valeurs par défaut et cache) et `tests/Feature/AdminAuthorizationTest.php` (réglage visible sur le site); toutes les sections/contenus n'ont pas été recettés manuellement ici. |
| Dev protégé, profils et anti-escalade | Partiel | `tests/Feature/AdminAuthorizationTest.php`; certains accès directs et rôles sont couverts, mais toutes les actions de désactivation, réduction de droits et escalade ne sont pas démontrées par ces cas. |
| Création de comptes par interface et changement obligatoire du mot de passe provisoire | Partiel | `tests/Feature/AdminAuthorizationTest.php`, test `a provisional password redirects to the profile before administration`; le parcours complet d'interface/changement n'a pas été recetté. |
| Procédure de production sans SSH, base exportée, Dev et récupération | Non vérifié | `DEPLOY.md` documente la procédure, mais l'export/import B5 et le compte Dev n'ont pas été achevés dans ce test. |
| Application et administration sans dépendances de développement | Vérifié pour les routes testées | C1 : installation `--no-dev`; les 12 URL énumérées ci-dessus ont répondu HTTP 200 dans la copie temporaire. |
| `.env.example` et `.env.production.example` sans secret | Vérifié par inspection | Fichiers présents; exemples d'identifiants vides ou fictifs; `APP_DEBUG=false` dans `.env.production.example`. |
| Scripts de déploiement créés et testés localement | Partiel | C3 `deploy/check-env.php` et C5 `deploy/build.ps1` réussis. `deploy/htaccess-root.txt` existe, mais n'a pas été testé sur Apache ni sur l'hébergement. |
| `DEPLOY.md`, manuel administrateur et passation | Présents | `DEPLOY.md`, `docs/ADMIN-MODE-EMPLOI.md` et `docs/PASSATION.md`; les opérations d'hébergement restent à valider en conditions réelles. |
| Checklist et récapitulatif | Présents, checklist non remplie | `CHECKLIST-RECETTE.md` est créée; `RECAP.md` est mis à jour. La checklist visuelle demeure à remplir manuellement. |

#### Tableau — points B7

Les tests ci-dessous existent dans le dépôt. Leur dernière exécution globale rapportée est celle du 2 décembre (`50 tests, 273 assertions`); aucun `php artisan test` n'a été relancé pendant cette clôture.

| Point B7 | État | Preuve / limite |
| --- | --- | --- |
| Visiteur non connecté redirigé pour chaque page d'administration | Test présent | `tests/Feature/FilamentPanelTest.php`, `guests are redirected to login for every admin page`; la liste de routes est explicite dans le test. |
| Responsable, Éditeur et Photographe limités à leurs sections, y compris par URL directe | Partiel | `tests/Feature/AdminAuthorizationTest.php`, `responsable has all content and user permissions`, `editeur and photographe see only their sections` et tests d'accès direct; pas chaque action de chaque ressource. |
| Anti-escalade pour soi-même, les autres utilisateurs et le rôle Dev | Partiel | `anti escalation forbids granting an owned permission and the Dev role`; pas de preuve complète de chaque combinaison « donner à un autre / droit non possédé ». |
| Protection de Dev contre suppression, désactivation et réduction de droits | Partiel | `another account cannot view update or delete a Dev account`; la désactivation et la réduction de droits ne sont pas toutes exercées dans ce test. |
| Mot de passe provisoire et changement avant accès | Partiel | `a provisional password redirects to the profile before administration`; parcours complet de modification non vérifié. |
| Compte désactivé incapable de se connecter | Partiel | `a disabled account cannot use an existing session`; tentative de nouvelle connexion non vérifiée par ce cas. |
| Réglage modifié dans l'administration visible au public | Test présent | `a setting changed in the admin page is visible on the public site`. |
| Envoi admin de photo passant par `PhotoStorage` | Partiel | `the admin photo pipeline stores a valid light image on the uploads disk` et `PhotoStorageTest`; le test admin appelle le service, sans simuler l'action Filament complète. |
| HTML/script neutralisé à l'affichage public | Test présent | `HTML and script content in public text is neutralized`. |
| `ProductionSeeder` idempotent sans données de démonstration | Test présent | `tests/Feature/Console/CreateChurchDevTest.php`, `production seeder creates clean data without demonstration records`; le seeder est appelé deux fois dans le test. |

#### Écarts constatés par rapport au guide

1. C1 : `laravel/tinker` est déclaré dans `require` au lieu de `require-dev`, même si l'application démarre avec `--no-dev`.
2. B5 : les migrations et le `ProductionSeeder` ont réussi, mais la création interactive de Dev n'a pas fonctionné via l'entrée redirigée; aucun export/import SQL n'a été produit.
3. Les bases temporaires B5 restent présentes : `eglise_phase2_export_20261204` (migrée et seedée, sans compte Dev) et `eglise_phase2_import_20261204` (vide). Leur suppression nécessitera une confirmation car elle détruit des bases.
4. L'enrôlement manuel du compte Dev réel reste à vérifier dans le navigateur; la redirection et le verrouillage jusqu'à activation sont maintenant couverts par un test de fonctionnalité.
5. C4 n'a pas été essayé sur Apache ni sur le serveur; les contrôles de refus et les pages à l'hébergement restent à faire.
6. La recette D1 n'a pas été remplie : affichage 360/768/1280 px, clavier, contrastes, SMTP, uploads et parcours de chacun des profils restent non vérifiés manuellement.
7. `intl`, GD/WebP et les permissions ont été vérifiés uniquement dans le PHP local; l'environnement d'hébergement et le SMTP réel ne sont pas disponibles.

## Clôture finale — 30 décembre 2026

Cette mise à jour complète l'état historique du 4 décembre :

- **Vérifié manuellement par le propriétaire :** procédure B5 complète (base vide, migrations, `ProductionSeeder`, `church:create-dev`, export, import et connexion) ; double authentification du compte Dev dans le navigateur (activation, reconnexion avec code, code de récupération, désactivation puis retour à l'activation).
- **Non vérifié :** hébergeur réel, envoi SMTP réel et recette visuelle (dont les largeurs 360, 768 et 1280 px).
- **Automatisé :** `php artisan test` passe sur `eglise_site_test` : 72 tests, 380 assertions. Les tests de clôture sont dans `tests/Feature/AdminAuthorizationTest.php`.
