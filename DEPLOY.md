# Déployer le site sur un hébergement mutualisé sans SSH

Ce guide suppose PHP 8.2+, MySQL/MariaDB, Composer et Node.js disponibles sur votre machine locale. Il ne nécessite aucun accès SSH sur l'hébergement.

## 1. Préparer les fichiers localement

Depuis la racine du projet :

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

La validation finale peut être exécutée avant le build :

```bash
php artisan test
npm run build
```

Le dossier `public/build/` doit exister après `npm run build`.

Ne copiez pas localement les dossiers suivants :

- `.env`
- `.git/`
- `node_modules/`
- `storage/logs/*.log`
- `storage/framework/cache/`
- `storage/framework/sessions/`
- `storage/framework/views/`
- `tests/`

## 2. Construire l'arborescence du serveur

L'application doit être placée sur deux niveaux :

```text
www/ ou dossier racine du compte
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
├── artisan
├── composer.json
└── public/
    ├── index.php
    ├── build/
    ├── favicon.ico
    ├── robots.txt
    └── uploads/
```

Dans un hébergement, seul le contenu du dossier `public/` doit être accessible depuis le navigateur. Deux structures sont courantes :

1. Si le gestionnaire peut configurer la racine web, placez tous les fichiers Laravel hors de la racine publique et configurez sa racine sur `public/`.
2. Sinon, téléversez les dossiers Laravel dans un dossier hors du dossier public du compte (souvent `../`), puis téléversez le contenu de `public/` dans le dossier réellement servi par le navigateur.

Ne copiez jamais l'intégralité du dossier Laravel dans le dossier public.

## 3. Préparer MySQL

Depuis le gestionnaire MySQL de l'hébergement, créez une base et un utilisateur disposant des droits nécessaires sur cette base.

Pour une mise à jour depuis une installation locale déjà migrée :

```bash
mysqldump -u UTILISATEUR_LOCAL -p eglise_site > eglise_site.sql
```

Importez ensuite `eglise_site.sql` avec phpMyAdmin ou l'outil d'import du fournisseur.

Pour une première installation sur une base totalement vide sans terminal PHP, importez les migrations au format SQL exportées depuis une base locale qui contient déjà le schéma. La commande suivante doit être exécutée localement uniquement :

```bash
php artisan migrate --force
```

Puis exportez cette base MySQL locale et importez-la sur l'hébergement.

Ne lancez pas `php artisan db:seed` sur l'hébergement de production. Les données de démonstration doivent être remplacées par les vrais événements, annonces et photos.

## 4. Configurer le fichier `.env`

Créez `.env` à la racine du projet Laravel, avec au minimum :

```dotenv
APP_NAME="Lumière d'Espérance"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://domaine-exemple.org
APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr
APP_TIMEZONE=Africa/Porto-Novo

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eglise_production
DB_USERNAME=utilisateur_production
DB_PASSWORD="mot-de-passe-production"

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false

CACHE_STORE=file
QUEUE_CONNECTION=sync
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.domaine-exemple.org
MAIL_PORT=587
MAIL_USERNAME=contact@domaine-exemple.org
MAIL_PASSWORD="mot-de-passe-mail"
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="contact@domaine-exemple.org"
MAIL_FROM_NAME="Lumière d'Espérance"

VITE_APP_NAME="${APP_NAME}"
```

Remplacez toutes les valeurs fictives ou d'exemple.

Générez `APP_KEY` sur une machine locale :

```bash
php artisan key:generate --show
```

Recopiez la clé affichée dans `APP_KEY=`. Ne générez pas de nouvelle clé après le déploiement si des données chiffrées utilisent déjà cette clé.

Pour un premier test sans serveur SMTP, `MAIL_MAILER=log` peut être utilisé. Les messages seront alors écrits dans `storage/logs/laravel.log`, mais ne seront pas envoyés réellement.

## 5. Configurer les valeurs Laravel

Ne codez pas les informations de l'église dans les vues. Après le remplacement de `config/church.php`, vérifiez notamment :

- nom, adresse, ville, téléphone et e-mail ;
- horaires ;
- lien de don ;
- lien de carte ;
- liens sociaux ;
- URL de production ;
- identifiant `VIDEO_ID` à remplacer.

Réglez `APP_DEBUG=false` dans tous les environnements de production. Ne mettez jamais une vraie clé ou un mot de passe dans Git.

## 6. Droits d'écriture

Depuis le gestionnaire de fichiers de l'hébergement, donnez les droits d'écriture appropriés à :

- `storage/`
- `bootstrap/cache/`
- `public/uploads/`

Commencez avec les permissions disponibles dans le panneau d'administration, idéalement via les mécanismes propres à l'hébergeur. Ne donnez pas les droits d'écriture à toute l'arborescence.

Assurez-vous que les dossiers suivants existent :

```text
storage/logs/
storage/framework/cache/
storage/framework/sessions/
storage/framework/views/
bootstrap/cache/
public/uploads/
```

Le disque `uploads` utilise directement `public_path('uploads')`. Il ne faut donc pas exécuter `php artisan storage:link`.

## 7. Téléversement

1. Construisez les dépendances et les assets localement.
2. Importez la base.
3. Téléversez le fichier `.env`.
4. Téléversez les dossiers Laravel hors du dossier public.
5. Téléversez le contenu de `public/` dans le dossier servi par le navigateur.
6. Configurez le domaine pour pointer vers le dossier contenant `public/index.php`.

Pour un hébergement qui fournit un terminal PHP sans SSH, exécutez depuis la racine Laravel :

```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan optimize
```

Si aucune console PHP n'est disponible, supprimez via le gestionnaire de fichiers les fichiers caches présents dans `bootstrap/cache/`, puis téléversez les fichiers directement sans cache pré-généré.

Ne lancez jamais `migrate:fresh`, `db:wipe` ou `db:seed` sur la production.

## 8. Vérification après mise en ligne

Vérifiez avec un navigateur :

1. `/` répond 200.
2. Les pages du menu répondent toutes 200.
3. `/une-url-inconnue` affiche la page 404 personnalisée.
4. `/sitemap.xml` est accessible.
5. `/robots.txt` est accessible.
6. Le formulaire de contact affiche les erreurs de validation.
7. Un envoi valide écrit dans les logs ou arrive par SMTP.
8. Les photos `/uploads/...` sont accessibles.
9. Le site reste lisible en 360, 768 et 1280 pixels.

## 9. Sauvegarde et maintenance

- Exportez régulièrement la base MySQL depuis phpMyAdmin.
- Sauvegardez séparément `public/uploads/` et `.env`.
- Conservez hors du dépôt les sauvegardes de `.env` et de la base.
- Vérifiez régulièrement `storage/logs/laravel.log` si `MAIL_MAILER=log` est utilisé.
- Ne déployez pas `public/storage/` ni les liens symboliques.

