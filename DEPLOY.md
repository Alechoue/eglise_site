# Déployer le site sans accès SSH

Ce guide décrit une première mise en ligne sur un hébergement mutualisé où la racine web est imposée (par exemple `htdocs`). Il n'utilise aucune commande sur le serveur : les commandes indiquées s'exécutent sur votre ordinateur Windows, et les opérations sur l'hébergement se font avec son gestionnaire de fichiers et phpMyAdmin.

Ne déployez pas avant d'avoir choisi et vérifié l'hébergeur. Les noms de bases, hôtes, chemins et identifiants ci-dessous sont des exemples à remplacer. Ne mettez jamais de secret dans Git ou dans une sauvegarde publique.

## 1. Vérifier l'hébergement

Avec le gestionnaire de fichiers, repérez la racine web et vérifiez que vous pourrez créer les dossiers `storage/` et `bootstrap/cache/`. Pour exécuter le diagnostic avant l'envoi du site, créez aussi ces deux dossiers à la racine de l'application prévue et rendez-les accessibles en écriture pour le compte PHP.

1. Dans le dépôt, faites une copie temporaire de `deploy/check-env.php` vers le dossier public de l'hébergement, sous le nom `check-env.php`. Le script utilise le dossier parent du dossier public pour vérifier `storage/` et `bootstrap/cache/`. Si les chemins de l'hébergeur diffèrent, ajustez les deux variables de chemin en haut de la copie temporaire.
2. Ouvrez `https://votre-domaine/check-env.php` et vérifiez la version PHP, les extensions obligatoires, `intl`, GD et les droits d'écriture. Filament requiert `intl` : **si l'extension manque, arrêtez la procédure** et faites vérifier sa disponibilité par le fournisseur avant de décider de changer d'hébergement ou de revoir l'outil d'administration.
3. Supprimez immédiatement `check-env.php` du dossier public, même si le diagnostic échoue. Ne laissez jamais ce fichier accessible en ligne.

Le diagnostic ne transmet aucune donnée à distance et ne remplace pas les essais fonctionnels à la fin de ce guide. Le serveur doit aussi fournir PHP 8.2 ou ultérieur, MySQL/MariaDB, `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, GD avec JPEG ou WebP, et permettre l'écriture dans les dossiers indiqués.

## 2. Préparer une base de production propre en local

Cette étape produit le schéma et les réglages de départ sans contenu de démonstration. **N'utilisez pas la base de développement.** Dans votre outil MySQL local, créez une base neuve réservée à l'export, par exemple `eglise_production_export`, puis configurez temporairement le `.env` local pour qu'il pointe sur cette base.

Depuis la racine du projet, vérifiez la cible avant toute migration :

```powershell
php artisan about
```

Confirmez que l'environnement et le nom de la base affichés correspondent à cette base neuve dédiée. Si le nom est différent, arrêtez-vous et corrigez la configuration avant de continuer. Lancez ensuite :

```powershell
php artisan migrate
php artisan db:seed --class="Database\Seeders\ProductionSeeder"
php artisan church:create-dev
```

La commande `church:create-dev` demande l'adresse e-mail puis un mot de passe masqué d'au moins 12 caractères. Choisissez un mot de passe unique et conservez-le dans un gestionnaire de mots de passe, jamais dans le dépôt. Le seeder de production crée les rôles, les permissions et les réglages neutres, mais pas de contenu fictif. **N'exécutez pas `DatabaseSeeder` pour préparer cette base.**

Exportez cette base complète en fichier SQL depuis votre outil MySQL local ou avec `mysqldump`. Enregistrez le fichier dans un emplacement privé **hors du dépôt**. Exemple PowerShell à exécuter depuis cet emplacement (le mot de passe est demandé par l'outil) :

```powershell
mysqldump --host=127.0.0.1 --user=UTILISATEUR_LOCAL --password --result-file=eglise-production.sql eglise_production_export
```

Le fichier SQL contient le compte Dev et son mot de passe haché : traitez-le comme un fichier sensible. Transférez-le de manière privée et ne l'incluez jamais dans l'archive du site.

Après l'export, restaurez la copie de votre `.env` local ou rétablissez ses paramètres de développement, puis vérifiez de nouveau la base affichée par `php artisan about`. Ne laissez pas votre environnement de travail pointer par inadvertance vers la base d'export.

## 3. Créer la base chez l'hébergeur et importer le SQL

1. Dans le panneau de l'hébergeur, créez une base MySQL/MariaDB et un utilisateur ayant accès à cette base uniquement. Notez le nom de la base, l'hôte, le nom d'utilisateur et le mot de passe pour le `.env` de production.
2. Ouvrez phpMyAdmin, sélectionnez cette base vide, puis importez `eglise-production.sql`.
3. Vérifiez que les tables sont présentes et que l'import s'est terminé sans erreur. Ne lancez pas de migration, de commande Artisan ou de seeder de démonstration sur le serveur.

## 4. Construire l'archive de déploiement

Sur Windows, depuis la racine du dépôt, lancez le script fourni :

```powershell
.\deploy\build.ps1
```

Le script prépare une copie temporaire, exécute `composer install --no-dev --optimize-autoloader`, `npm ci` et `npm run build`, vérifie l'absence de fichiers interdits et la présence des ressources Filament, puis crée `eglise-site-deploy.zip` **à côté du dépôt**, et non dans celui-ci. Il n'exécute ni `config:cache` ni `route:cache`. Il signale les fichiers PHP de plus de 1 Mo, qui peuvent être refusés par certains hébergeurs.

Si une ancienne archive `eglise-site-deploy.zip` existe déjà à cet emplacement, mettez-la de côté si vous souhaitez la conserver : le script la remplace. Une fois la construction terminée, vérifiez que l'archive existe et que sa taille est raisonnable. Ne l'éditez pas pour y ajouter `.env`, `eglise-production.sql` ou un mot de passe.

## 5. Envoyer les fichiers et installer les règles de réécriture

Cette procédure suppose que l'hébergeur impose sa racine web et que toute l'application doit être extraite à cet emplacement. La protection de la racine est donc indispensable.

1. Avec le gestionnaire de fichiers, envoyez l'archive dans la racine web et extrayez-la à cet emplacement. L'arborescence doit notamment contenir `app/`, `bootstrap/`, `config/`, `public/`, `storage/`, `vendor/` et `artisan` à la racine.
2. Avant d'ouvrir le site, copiez `deploy/htaccess-root.txt` à la racine de l'application et renommez la copie en `.htaccess`. Si un `.htaccess` existe déjà, sauvegardez-le hors de la racine avant de le remplacer.
3. Vérifiez dans le panneau de l'hébergeur que le serveur Apache et `mod_rewrite` sont disponibles. Si ce n'est pas le cas, n'exposez pas l'application avec cette configuration : demandez au fournisseur une configuration sûre qui sert `public/` et bloque l'accès au reste.

Ces règles redirigent les requêtes vers `public/` et refusent les chemins sensibles à la racine. Elles ne rendent pas les fichiers du projet sûrs si le serveur ignore `.htaccess` ; les essais de refus de l'étape 9 sont obligatoires.

## 6. Créer le fichier `.env` de production

À la racine de l'application sur l'hébergement, copiez `.env.production.example` vers `.env` et remplacez toutes les valeurs d'exemple. Le fichier `.env` ne doit pas être placé dans `public/`.

Configurez au minimum :

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://votre-domaine` et `APP_KEY` ;
- les valeurs `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` fournies par l'hébergeur ;
- `SESSION_DRIVER=file`, `SESSION_SECURE_COOKIE=true`, `CACHE_STORE=file` et `QUEUE_CONNECTION=sync` ;
- `MAIL_MAILER=smtp` et les paramètres SMTP fournis par votre service de messagerie.

Générez une clé sur votre ordinateur, depuis le projet :

```powershell
php artisan key:generate --show
```

Copiez la valeur affichée dans le `.env` de production par le gestionnaire de fichiers. Gardez cette clé secrète et sauvegardez-la de façon protégée ; ne la regénérez pas après la mise en service. Remplacez également les valeurs fictives de `config/church.php` avant la construction de l'archive ou modifiez les réglages de l'église depuis l'administration après la première connexion.

N'utilisez jamais `APP_DEBUG=true` en production. Les identifiants SMTP et MySQL doivent rester dans le `.env` du serveur, jamais dans `.env.production.example`, Git ou l'archive publique.

## 7. Régler les droits d'écriture

Dans le gestionnaire de fichiers, donnez au compte PHP les droits d'écriture nécessaires sur :

- `storage/` et ses sous-dossiers `logs/`, `framework/cache/`, `framework/sessions/` et `framework/views/` ;
- `bootstrap/cache/` ;
- `public/uploads/`.

Créez les sous-dossiers manquants si nécessaire. Utilisez les permissions minimales proposées par l'hébergeur ; ne rendez pas toute l'application inscriptible et n'appliquez pas `777` par défaut. Le disque `uploads` écrit directement dans `public/uploads/` : **ne créez pas de lien `storage:link`**.

Les fichiers CSS et JavaScript de Filament doivent être présents dans `public/css/filament/` et `public/js/filament/` dans l'archive. N'exécutez aucune commande Artisan sur l'hébergement.

## 8. Vérifier toutes les pages et les fonctions principales

Avec un navigateur, vérifiez les URLs suivantes. En l'absence de contenu de production, les pages de listes doivent afficher leur état vide sans erreur :

- `/`, `/a-propos`, `/horaires-et-lieu`, `/predications` et `/don` ;
- `/evenements`, `/annonces`, `/galerie` et `/contact` ;
- `/sitemap.xml` et `/robots.txt` ;
- une URL inconnue, qui doit afficher la page 404 personnalisée.

Après connexion à `/admin` avec le compte Dev :

1. Confirmez que la page de connexion est en français et que l'administration fonctionne. Activez la double authentification du compte Dev depuis son profil, puis conservez ses codes de récupération hors du dépôt.
2. Créez un événement, une annonce, une prédication et un album de test ; vérifiez leur affichage public, y compris le détail de l'événement et de l'album, puis retirez ces éléments de test.
3. Envoyez une photo d'essai par l'administration. Vérifiez qu'elle apparaît dans l'album et que ses fichiers sont disponibles sous `/uploads/`.
4. Testez le formulaire de contact avec une saisie invalide, puis avec un message valide. Vérifiez l'arrivée du courriel dans la boîte configurée et dans les indésirables. Un succès à l'écran ne prouve pas à lui seul que le SMTP fonctionne.
5. Vérifiez le site à 360 px, 768 px et 1280 px de largeur et parcourez le menu au clavier.

N'envoyez pas de vrai message de test à des personnes sans leur accord. Si le SMTP n'est pas encore configuré, le formulaire ne pourra pas confirmer l'envoi réel ; terminez sa configuration avec le fournisseur de messagerie avant de considérer ce test comme réussi.

## 9. Vérifier que les fichiers privés sont refusés

Après l'installation des règles `.htaccess`, essayez ces URL dans un navigateur privé. Elles doivent répondre par un refus (403) ou une absence de ressource (404), et ne jamais afficher le contenu :

- `/.env`
- `/vendor/autoload.php`
- `/composer.json`
- `/storage/logs/laravel.log`
- `/artisan`

Vérifiez aussi que `/`, `/galerie`, un chemin d'asset réel sous `/build/...` et `/admin` fonctionnent. Pour `/admin`, la page de connexion doit s'afficher aux visiteurs non connectés ; les autres pages d'administration doivent rester protégées. Ne considérez pas un simple masquage par `robots.txt` comme une protection d'accès.

Ces règles n'ont pas été testées sur le serveur réel. Si un fichier privé s'affiche, rendez le site inaccessible immédiatement, corrigez la configuration avec l'hébergeur et recommencez tous ces essais avant la mise en service.

## 10. Limites et dépannage

- L'application ne dépend d'aucun worker de queue ni d'aucun planificateur : `QUEUE_CONNECTION=sync`. Les traitements s'exécutent pendant la requête ; les tâches planifiées et les traitements en arrière-plan ne sont pas disponibles dans cette configuration.
- Les courriels nécessitent un fournisseur SMTP externe correctement configuré. Le mode `log` n'envoie pas de courriel et ne convient pas à la vérification réelle du formulaire.
- Les photos sont écrites dans `public/uploads/` ; leur accès dépend des droits d'écriture et de lecture configurés par l'hébergeur.
- Sans accès SSH, ne lancez pas Artisan sur le serveur. Pour une évolution du schéma, préparez et vérifiez une base séparée en local, puis organisez l'import SQL avec le référent technique. Ne réimportez jamais une base complète sur une production contenant des données à conserver.

En cas d'erreur 500, ouvrez `storage/logs/laravel.log` depuis le gestionnaire de fichiers de l'hébergeur et relevez l'heure ainsi que le message utile. Ne partagez pas publiquement le journal : il peut contenir des chemins ou des données sensibles. Vérifiez ensuite, avec le fournisseur ou le référent technique, la configuration du `.env`, les paramètres MySQL, la version et les extensions PHP, ainsi que les droits d'écriture de `storage/` et `bootstrap/cache/`. N'activez pas `APP_DEBUG` sur le site en production.

## 11. Sauvegardes et changements ultérieurs

- Faites des sauvegardes régulières de la base avec phpMyAdmin et des fichiers de `public/uploads/`.
- Conservez le `.env`, la clé `APP_KEY`, l'export SQL et les codes de récupération Dev dans un emplacement privé et protégé.
- Testez périodiquement qu'une sauvegarde peut être restaurée dans une base de test distincte.
- Ne déployez pas de contenu de démonstration en production. Les données réelles sont gérées depuis l'administration.
- Après chaque changement de configuration ou mise à jour, refaites les vérifications des pages, du formulaire, des uploads et des refus d'accès de ce guide.

### Perte de l'appareil de double authentification du compte Dev

1. À l'écran de vérification MFA, utiliser un code de récupération non encore utilisé à la place du code de l'application. Chaque code ne sert qu'une fois. Après connexion, enrôler le nouvel appareil et conserver les nouveaux codes de récupération dans un coffre sécurisé.
2. Si aucun code de récupération n'est disponible, le référent technique doit sauvegarder la base puis ouvrir la table `users` dans phpMyAdmin. Vérifier l'adresse du compte Dev et que `is_dev` vaut `1`, puis exécuter cette requête en remplaçant l'adresse d'exemple :

```sql
UPDATE users
SET app_authentication_secret = NULL,
    app_authentication_recovery_codes = NULL
WHERE email = 'ADRESSE_DU_COMPTE_DEV'
  AND is_dev = 1;
```

Les deux colonnes sont celles de la migration `2026_12_01_152931_add_mfa_fields_to_users_table.php`. Vérifier que la requête a modifié exactement une ligne ; si le résultat est différent, arrêter et faire vérifier la base avant toute autre action. Ne modifier ni `is_dev` ni `is_active`.

Après la réinitialisation, le Dev se connecte avec son mot de passe habituel ; la prochaine requête d'administration le redirige vers l'enrôlement MFA. Enrôler le nouvel appareil et conserver ses nouveaux codes de récupération hors du dépôt. Ne jamais copier de secret MFA ni de code de récupération dans un ticket, un journal ou ce document.
