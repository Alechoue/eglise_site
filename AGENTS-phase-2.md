# Administration du site, fiabilisation et préparation de la mise en ligne

## 1. Mission

Le site vitrine (tâches 1 à 9 du premier guide) est terminé. Cette phase fait trois choses :

1. **Fiabiliser** ce qui existe (bloc A).
2. **Construire l'administration** pour que des personnes non développeuses puissent mettre à jour quasiment tout le site sans toucher au code (bloc B). C'est le cœur de la phase.
3. **Préparer la mise en ligne** sur un hébergement mutualisé gratuit, sans SSH, dont la racine web est un dossier imposé, puis la passation du site (blocs C et D).

L'hébergeur n'est pas encore définitivement choisi : ne code rien de spécifique à un fournisseur.

## 2. Décisions déjà prises par le propriétaire

Ces points sont arrêtés. Ne les remets pas en cause, mais signale-moi toute difficulté technique qu'ils posent.

- Le propriétaire du projet **ne sera pas l'administrateur** du site. L'administrateur est une personne non développeuse.
- L'administration doit permettre de modifier **quasiment tout** sans code, y compris les textes et les réglages. Restent **dans le code** : couleurs, mise en page, routes.
- Un compte administrateur de base nommé **« Dev »** existe, **ne peut pas être supprimé**, et peut créer d'autres utilisateurs en choisissant ce que chacun a le droit de faire. La création des comptes se fait **par l'interface**.
- Profils de départ : **Responsable** (tout le contenu et la gestion des utilisateurs), **Éditeur** (événements, annonces, prédications), **Photographe** (albums et photos). Les droits de chaque compte restent ajustables.
- Outil retenu : **Filament**, sous réserve de l'extension PHP `intl` (voir B0).

## 3. Règles de travail

Toutes les règles des sections 3, 4 et 12 du guide initial restent valables (stack imposée, une tâche à la fois, aucune dépendance sans accord, aucun code de paiement, aucun secret dans le dépôt, `APP_DEBUG=false` en production). En plus :

1. **Ne déploie rien** et ne te connecte à aucun serveur distant.
2. **Ne touche jamais à la base de développement pendant les tests** : toute base de test a un nom distinct (voir A1). Avant toute commande qui peut vider des tables, affiche la base ciblée et demande confirmation.
3. **Dépendances à faire valider avant installation** : `filament/filament` et `spatie/laravel-permission`. Pour chacune, explique en deux phrases pourquoi, quelle version tu comptes installer, et attends l'accord. N'ajoute rien d'autre.
4. **Documentation officielle d'abord** : pour Filament et Spatie, base-toi sur la documentation de la version réellement installée, pas sur ta mémoire. Si une fonctionnalité que ce guide suppose (double authentification, par exemple) n'existe pas dans la version installée, dis-le et propose une alternative au lieu d'improviser.
5. Les contenus restent fictifs. N'invente aucune information réelle sur l'église.
6. Tu travailles dans le chemin actuel du projet : ne le déplace pas, ne le renomme pas.
7. À la fin de chaque tâche : tests, critère d'acceptation, message de commit proposé, puis attends l'accord avant de continuer.
8. Si un point demande une décision, pose **une** question courte et attends la réponse.

## 4. Bloc A : fiabilisation (prérequis de l'administration)

**A1. Tests sur MySQL.** Les tests tournent sur SQLite, le site sur MySQL. Configure une base MySQL de test **séparée** (par exemple `eglise_test`) via `.env.testing` ou `phpunit.xml`, jamais la base de développement. Lance toute la suite dessus et corrige les différences.
*Acceptation* : `php artisan test` passe sur MySQL, et tu as confirmé par écrit le nom de la base utilisée.

**A2. Tests manquants.** Vérifie que la suite contient ces tests, sinon écris-les : `PhotoStorage` produit une image WebP de largeur au plus 1600 px avec sa miniature ; un message de contact avec le honeypot rempli est rejeté ; un événement non publié ou passé n'apparaît pas dans la liste.
*Acceptation* : ces trois comportements sont couverts par des tests nommés explicitement.

**A3. Repli JPEG.** L'hébergeur peut avoir GD sans WebP. Dans `PhotoStorage`, isole la vérification de la capacité (`function_exists('imagewebp')`, confirmée par `gd_info()`) et, si WebP est absent, enregistre en JPEG (qualité 82) sans erreur. L'extension et le champ `path` suivent le format réellement produit.
*Acceptation* : un test couvre chaque chemin ; l'envoi d'une photo ne provoque jamais d'erreur 500 pour cette raison.

## 5. Bloc B : administration

### B0. Prérequis et accord

1. Vérifie que l'extension `intl` est active dans le PHP local (`php -m`). Si elle manque, indique comment l'activer en local.
2. Rappelle au propriétaire que `intl` doit **aussi** exister sur l'hébergeur de production : c'est vérifié plus tard avec le script du bloc C. Si l'hébergeur ne l'a pas, le plan change (voir la section « Plan de repli » à la fin du bloc B).
3. Demande l'accord pour installer `filament/filament` et `spatie/laravel-permission` (règle 3).
4. Confirme la liste des sections et des profils (B4).

*Acceptation* : `intl` actif en local, accord écrit du propriétaire pour les deux dépendances.

### B1. Rendre les contenus modifiables

Aujourd'hui, une partie du contenu est écrite dans le code. Il faut la déplacer dans la base, avec les valeurs actuelles comme valeurs par défaut.

- **Table `settings`** (réglages du site) : informations de l'église (nom, slogan, adresse, ville, téléphone, e-mail), horaires (liste modifiable), liens de réseaux sociaux, lien de don, lien de carte, textes d'accueil, textes de « À propos ». Prévois aussi le logo et le favicon (images envoyées par l'administrateur).
- **Table `sermons`** : titre, date, lien ou identifiant de la vidéo, publié oui/non. La page Prédications lit cette table et n'affiche plus d'identifiant écrit dans la vue.
- Un service d'accès aux réglages (par exemple une classe `SiteSettings` ou un helper) qui lit la base, retombe sur `config/church.php` si une valeur est absente, et met le résultat en cache (cache fichier). Le cache est invalidé à chaque enregistrement.
- Toutes les vues lisent ce service, plus `config('church.xxx')` directement.
- Mets à jour les seeders fictifs et les tests existants.

*Acceptation* : modifier une valeur en base (par `tinker`) la change sur le site après invalidation du cache ; avec une table vide, le site s'affiche encore avec les valeurs par défaut ; les 25 tests existants passent toujours.

### B2. Installer le panneau Filament

- Installe Filament après l'accord. Crée le panneau accessible sur `/admin` (chemin facile à changer dans un seul fichier de configuration).
- Interface en **français** (langue de l'application et traductions de Filament).
- **Connexion par e-mail et mot de passe.** Aucune inscription publique, aucun lien vers l'administration sur le site public.
- Marque du panneau : nom de l'église tiré des réglages.
- Les ressources publiées par Filament dans `public/` (CSS et JS) doivent faire partie du dépôt ou du build, pour être envoyées sur un hébergeur sans SSH. Pas de `storage:link`.
- Ajoute `noindex` sur les pages d'administration et interdis `/admin` dans `robots.txt`.

*Acceptation* : `/admin` affiche la page de connexion en français ; un visiteur non connecté est refusé partout ailleurs ; `npm run build` réussit toujours.

### B3. Ressources de contenu

Crée l'administration de :

- **Événements** (titre, description, date et heure, lieu, publié) ;
- **Annonces** ;
- **Prédications** ;
- **Albums** et **photos** (relation : on ajoute les photos depuis la fiche de l'album) ;
- **Réglages du site**, présentés en sections claires (« Informations de l'église », « Horaires », « Textes », « Réseaux et liens », « Identité visuelle »).

Exigences :

- Libellés, aides et messages en français, formulaires courts et lisibles.
- Case ou bouton **Brouillon / Publié** là où le modèle le prévoit.
- **Photos** : tout envoi passe par `PhotoStorage` (redimensionnement, WebP ou JPEG selon le repli, miniature, disque `uploads`), jamais par le stockage par défaut de Filament. Supprimer une photo supprime aussi ses fichiers.
- Validation stricte des fichiers envoyés (type image, taille maximale).
- **Textes avec mise en forme** : utilise du Markdown ou un éditeur limité (gras, listes, liens), et **assainis le contenu avant affichage** sur le site public. Aucun HTML brut saisi par un utilisateur ne doit atteindre les visiteurs.
- Dates affichées et saisies en format français.

*Acceptation* : une personne non développeuse peut ajouter un événement, publier une annonce, créer un album avec photos, changer un horaire et un texte d'accueil, et voir le résultat sur le site public.

### B4. Utilisateurs, profils et droits

**Sections et actions.** Pour chacune des sections suivantes, quatre droits : voir, créer, modifier, supprimer.

| Section | Droits |
| --- | --- |
| Événements | `events.*` |
| Annonces | `announcements.*` |
| Prédications | `sermons.*` |
| Albums | `albums.*` |
| Photos | `photos.*` |
| Réglages du site | `settings.*` |
| Utilisateurs | `users.*` |

**Profils de départ** (rôles créés par un seeder, droits ajustables par compte) :

- **Dev** : tous les droits, plus la protection décrite plus bas.
- **Responsable** : toutes les sections de contenu, les réglages et la gestion des utilisateurs, mais il ne peut ni voir ni modifier le compte Dev.
- **Éditeur** : événements, annonces, prédications.
- **Photographe** : albums et photos.

**Gestion des utilisateurs par l'interface** (réservée à qui a les droits `users.*`) :

- Créer un compte : nom, e-mail, profil, ajustement des droits section par section.
- Modifier, désactiver, supprimer un compte (sauf Dev).
- **Mot de passe provisoire** : l'administrateur en saisit un (ou en fait générer un). À la **première connexion**, le nouvel utilisateur est obligé d'en choisir un nouveau avant de faire quoi que ce soit (champ « doit changer son mot de passe » et middleware ou redirection). Ne dépends pas de l'envoi d'e-mail pour créer un compte.
- La récupération de mot de passe par e-mail ne fonctionne que si le SMTP est configuré : documente-le, ne le suppose pas.

**Règles de sécurité des droits** (à imposer côté serveur, par des politiques d'autorisation, pas seulement en cachant des boutons) :

1. **Le compte Dev est protégé.** Il est créé par une commande Artisan (B5) et ne peut pas être supprimé, désactivé, ni voir son profil ou ses droits réduits par un autre compte, même par une requête directe. Seul Dev peut modifier le compte Dev.
2. **Pas d'escalade.** Un utilisateur ne peut attribuer à un autre (ni à lui-même) que des droits qu'il possède déjà. Seul Dev peut attribuer le profil Dev. Personne ne peut modifier ses propres droits.
3. Les ressources Filament vérifient les politiques à chaque action (voir, créer, modifier, supprimer), y compris sur les actions groupées.
4. Un utilisateur sans droit sur une section ne la voit pas dans le menu et reçoit un refus s'il tape l'adresse.
5. Un compte désactivé ne peut plus se connecter, même avec une session déjà ouverte.

*Acceptation* : les règles 1 à 5 sont couvertes par des tests (voir B7).

### B5. Compte Dev et jeu de données de production

Comme l'hébergeur n'a pas de SSH, on ne pourra pas lancer de commande Artisan en production. Il faut préparer une base propre **en local**, qu'on exporte ensuite.

- **Commande `church:create-dev`** : crée le compte « Dev » (nom `Dev`, e-mail saisi au clavier, mot de passe saisi de façon masquée, longueur minimale imposée). Elle refuse de s'exécuter si le compte existe déjà. Aucun mot de passe par défaut dans le code, les seeders ou le dépôt.
- **`ProductionSeeder`** : crée uniquement les rôles, les droits et les réglages par défaut (valeurs neutres, pas les données de démonstration).
- Documente la procédure dans `DEPLOY.md` : créer une base locale vide, lancer les migrations, le `ProductionSeeder`, `church:create-dev`, exporter le fichier SQL, l'importer chez l'hébergeur par phpMyAdmin. Le `DatabaseSeeder` de démonstration ne s'exécute toujours que dans les environnements `local` et `testing`.
- Documente la **récupération du compte Dev** en cas de mot de passe perdu : générer un nouveau hachage en local (`tinker`) et le coller dans phpMyAdmin. Précise que c'est une opération sensible, réservée au référent technique.
- **Double authentification** sur le compte Dev : active-la si la version de Filament installée la propose, sinon dis-le.

*Acceptation* : à partir d'une base locale vide, la procédure produit un fichier SQL contenant les rôles, les droits, les réglages par défaut et le compte Dev, sans donnée de démonstration ni secret en clair.

### B6. Sécurité de l'administration

- Limitation des tentatives de connexion (message neutre, sans révéler si l'e-mail existe).
- Cookies de session sécurisés quand l'application est en HTTPS (valeurs de production dans `.env.production.example`).
- Toute saisie est validée et échappée ; aucune sortie `{!! !!}` sur du contenu saisi sans assainissement.
- Pas d'informations sensibles dans les messages d'erreur ni dans les journaux.
- Optionnel, **à proposer plus tard seulement** : un journal des modifications (qui a changé ou supprimé quoi). Ne le construis pas sans accord.

### B7. Tests de l'administration

Écris des tests pour chaque point suivant :

- Un visiteur non connecté est redirigé vers la connexion pour chaque page d'administration.
- Chaque profil (Responsable, Éditeur, Photographe) voit et utilise **seulement** ses sections ; les autres répondent par un refus (403 ou équivalent), y compris par requête directe.
- Anti-escalade : un utilisateur ne peut pas s'attribuer un droit qu'il n'a pas, ni en donner à un autre ; le profil Dev ne peut être attribué que par Dev.
- Protection de Dev : suppression, désactivation et réduction de droits refusées pour tout autre compte, même Responsable.
- Un nouveau compte avec mot de passe provisoire est redirigé vers le changement de mot de passe avant tout accès.
- Un compte désactivé ne peut pas se connecter.
- Une modification de réglage depuis l'administration est visible sur le site public.
- L'envoi d'une photo par l'administration passe par `PhotoStorage` et produit un fichier au format attendu.
- Un texte contenant du HTML ou un script saisi dans l'administration est neutralisé à l'affichage public.
- `ProductionSeeder` est idempotent (le lancer deux fois ne duplique rien).

*Acceptation* : `php artisan test` passe sur MySQL avec tous ces tests.

### B8. Mode d'emploi de l'administrateur

Rédige `docs/ADMIN-MODE-EMPLOI.md`, en français simple, pour quelqu'un qui ne programme pas, avec des emplacements marqués `[capture d'écran à insérer]` :

1. Se connecter et changer son mot de passe.
2. Ajouter, modifier, supprimer un événement ; masquer une annonce (brouillon).
3. Créer un album et envoyer des photos (conseils : taille, droit à l'image, pas de nom complet d'enfant).
4. Ajouter une prédication.
5. Changer les horaires, les coordonnées, les textes de l'accueil et de « À propos ».
6. Créer un compte, choisir un profil, ajuster les droits ; désactiver un compte.
7. Que faire en cas de problème : à qui s'adresser, quelles informations donner.

Crée aussi `docs/PASSATION.md` : modèle à remplir (sans aucun mot de passe) listant les comptes importants (domaine, hébergement, e-mail, dépôt du code), qui les détient, qui est le référent technique, qui fait les sauvegardes et à quel rythme.

### Plan de repli si `intl` manque sur l'hébergeur

Si le script de diagnostic (C3) montre que `intl` n'est pas disponible en production, **arrête-toi** avant d'aller plus loin, explique la situation au propriétaire et propose deux options chiffrées (temps estimé, risques) : (1) un autre hébergeur ; (2) une administration plus simple écrite à la main avec les mêmes règles de droits (B4). Ne choisis pas à sa place.

## 6. Bloc C : préparation du déploiement (racine imposée, sans SSH)

Contexte : la racine web est un dossier fixe (par exemple `htdocs`) qu'on ne peut pas faire pointer vers `public/` ; pas de lien symbolique, pas de tâches planifiées, pas de worker de queue ; les e-mails passent par un fournisseur SMTP externe ; les fichiers PHP de plus de 1 Mo peuvent être refusés silencieusement.

**C1. Dépendances de développement.** Vérifie dans `composer.json` que Pest, Pint, Sail, Pail, Collision, Mockery, Faker, Tinker et Laravel Boost sont dans `require-dev`. Dans une **copie temporaire**, lance `composer install --no-dev --optimize-autoloader` et confirme que l'application démarre et que chaque page publique, ainsi que la page de connexion de l'administration, répondent. Supprime la copie ensuite.
*Acceptation* : l'application et l'administration fonctionnent sans les dépendances de développement.

**C2. Fichiers d'environnement.** Mets à jour `.env.example` (`SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, `MAIL_MAILER=log`). Crée `.env.production.example` (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`, bloc `DB_*` d'exemple, `MAIL_MAILER=smtp` avec ses variables d'exemple, cookies de session sécurisés). Aucun vrai identifiant.
*Acceptation* : les deux fichiers existent, sont commentés en français, sans secret.

**C3. Script de diagnostic de l'hébergeur.** Crée `deploy/check-env.php`, un script **autonome** (sans Laravel) à envoyer temporairement sur l'hébergeur. Il affiche en texte simple : la version de PHP ; l'état des extensions `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `intl`, `gd` ; le support WebP et JPEG de GD (`gd_info()`) ; l'accès en écriture à `storage` et `bootstrap/cache` (chemins configurables en haut du fichier) ; et une phrase en gras demandant de **supprimer le fichier aussitôt après usage**. Il n'affiche jamais de variables d'environnement ni d'identifiants. Il n'est pas dans `public/`.
*Acceptation* : le script s'exécute en local et produit un rapport lisible, avec un verdict clair pour `intl` et pour GD/WebP.

**C4. Règles de réécriture à la racine.** Crée `deploy/htaccess-root.txt` (à renommer `.htaccess` sur le serveur) pour le cas où toute l'application est placée dans la racine web : il redirige vers `public/` et **interdit l'accès** à tout le reste (`.env`, `vendor/`, `storage/`, `app/`, `config/`, `composer.json`, `artisan`, fichiers cachés). Commente chaque règle. Fournis la liste des tests manuels à faire après envoi : `/.env`, `/vendor/autoload.php`, `/composer.json`, `/storage/logs/laravel.log` et `/artisan` doivent être refusés ; `/`, `/galerie`, `/build/...` et `/admin` doivent fonctionner. Précise que tu n'as pas pu tester sur le vrai serveur.

**C5. Script de construction.** Crée `deploy/build.ps1` (le propriétaire travaille sous Windows). Il : copie le projet dans un dossier temporaire propre en excluant `.git`, `node_modules`, `tests`, `.env`, le contenu de `storage/logs` et de `storage/framework/cache|sessions|views`, et les fichiers `bootstrap/cache/*.php` ; y lance `composer install --no-dev --optimize-autoloader`, puis `npm ci` et `npm run build` ; ne lance **pas** `config:cache` ni `route:cache` ; liste tout fichier `.php` de plus de 1 Mo avec un avertissement ; produit `eglise-site-deploy.zip` hors du dépôt et affiche sa taille. Pas de chemin personnel en dur ; échec propre avec message clair si PHP, Composer ou Node est introuvable.
*Acceptation* : le script produit un zip sans `.env` ni `node_modules`, contenant les ressources de Filament.

**C6. `DEPLOY.md`.** Réécris-le en procédure numérotée, sans aucune étape SSH, pour un lecteur qui ne connaît pas le projet : diagnostic avec `deploy/check-env.php` (puis le supprimer) ; préparation de la base propre et export SQL (B5) ; création de la base chez l'hébergeur et import ; `build.ps1`, envoi du zip, extraction ; placement des règles de réécriture ; création du `.env` de production ; droits d'écriture ; tests de chaque page, de l'administration, du formulaire de contact avec un vrai SMTP, de l'envoi d'une photo ; tests de refus de C4 ; limites connues (pas de tâches planifiées, pas de queue, e-mail via fournisseur externe) ; marche à suivre en cas d'erreur 500 (lire `storage/logs/laravel.log`).

## 7. Bloc D : recette et récapitulatif

**D1. Fiche de recette.** Crée `CHECKLIST-RECETTE.md`, liste à cocher à remplir à la main : affichage à 360, 768 et 1280 px (chaque page publique **et** l'administration), navigation au clavier, contrastes, formulaire de contact invalide puis valide, pages 404, aperçu d'un lien partagé, temps de chargement de la galerie, parcours complet de chaque profil (Responsable, Éditeur, Photographe) et vérification de ce qu'il ne peut pas faire.

**D2. Récapitulatif.** Ajoute à `RECAP.md` une section « Phase 2 » au même format que les précédentes : chronologie, écarts et décisions, dépendances ajoutées (versions comprises), résultats de vérification (sorties de `php artisan test` et `npm run build`), problèmes connus, et tout ce que tu n'as pas pu vérifier sans l'hébergeur réel.

## 8. Ordre d'exécution

A1, A2, A3, puis B0 à B8 dans l'ordre, puis C1 à C6, puis D1 et D2. Le bloc B est le plus long : fais-le en trois temps, avec accord à chaque temps : (1) B0 à B3 (données modifiables et contenu), (2) B4 à B6 (utilisateurs et sécurité), (3) B7 et B8 (tests et documentation).

## 9. Définition de « terminé »

- [ ] `php artisan test` passe sur MySQL, base de test distincte confirmée
- [ ] Repli JPEG fonctionnel et testé
- [ ] Contenus du site modifiables depuis l'administration, avec valeurs par défaut si la base est vide
- [ ] Compte Dev protégé, rôles Responsable, Éditeur et Photographe fonctionnels, anti-escalade testée
- [ ] Création de compte par l'interface avec mot de passe provisoire et changement obligatoire
- [ ] Procédure de production sans SSH documentée : base propre exportée, compte Dev créé, récupération du compte Dev
- [ ] Application et administration démarrées sans dépendances de développement
- [ ] `.env.example` et `.env.production.example` à jour, sans secret
- [ ] `deploy/check-env.php`, `deploy/htaccess-root.txt`, `deploy/build.ps1` créés et testés localement
- [ ] `DEPLOY.md` réécrit, `docs/ADMIN-MODE-EMPLOI.md` et `docs/PASSATION.md` rédigés
- [ ] `CHECKLIST-RECETTE.md` créé, `RECAP.md` mis à jour
- [ ] Liste écrite de ce qui n'a pas pu être vérifié sans l'hébergeur réel
