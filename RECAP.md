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
