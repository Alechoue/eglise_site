# Fiche de passation

Ce document est à remplir sans jamais y inscrire de mot de passe, code de récupération, clé de chiffrement ou secret SMTP.

## Identité du site

| Élément | À remplir |
| --- | --- |
| Nom de l'église | |
| Nom de domaine | |
| URL publique | |
| Adresse e-mail de contact | |
| Numéro de téléphone | |

## Accès et titulaires

| Ressource | Organisme ou personne | Identifiant ou adresse | Où sont conservés les secrets | Contact |
| --- | --- | --- | --- | --- |
| Nom de domaine | | | Coffre sécurisé : | |
| Hébergement | | | Coffre sécurisé : | |
| Base de données MySQL | | Nom sans secret : | Coffre sécurisé : | |
| Compte FTP/SFTP | | | Coffre sécurisé : | |
| E-mail/SMTP | | | Coffre sécurisé : | |
| Dépôt du code | | | Gestionnaire de mots de passe : | |
| Certificat HTTPS | | | Hébergeur : | |
| Compte administrateur Dev | | Adresse autorisée : | Titulaire seul : | |

Ne donnez pas les mots de passe dans cette fiche. Indiquez uniquement l'emplacement sécurisé où ils sont conservés.

## Références internes

| Rôle | Nom | Téléphone | E-mail | Responsabilités |
| --- | --- | --- | --- | --- |
| Propriétaire du projet | | | | |
| Référent technique | | | | |
| Administrateur Responsable | | | | |
| Responsable éditorial | | | | |
| Référent photos | | | | |

## Comptes importants

| Compte | Profil | Titulaire | Rôle autorisé | Accès désactivable ? |
| --- | --- | --- | --- | --- |
| Dev | Dev | | | Non |
| Responsable principal | Responsable | | | Oui |
| Éditeur principal | Éditeur | | | Oui |
| Photographe principal | Photographe | | | Oui |

## Sauvegardes

| Élément sauvegardé | Responsable | Fréquence | Emplacement | Dernière sauvegarde |
| --- | --- | --- | --- | --- |
| Base de données | | | | |
| Photos publiques | | | | |
| Fichier `.env` | | | | |
| Code du dépôt | | | | |

Vérification à effectuer :

- [ ] sauvegarde de la base réussie ;
- [ ] sauvegarde de `public/uploads/` réussie ;
- [ ] sauvegarde du `.env` conservée hors du dépôt ;
- [ ] restauration testée ;
- [ ] anciens accès retirés après le départ d'une personne.

## Procédures sensibles

- La récupération du compte Dev est réservée au référent technique. Suivre la procédure de `DEPLOY.md`.
- En cas de perte de l'appareil MFA du Dev, essayer d'abord un code de récupération non utilisé. Si aucun n'est disponible, le référent technique sauvegarde la base puis met à `NULL` `users.app_authentication_secret` et `users.app_authentication_recovery_codes` pour l'unique ligne Dev (`is_dev = 1`) via phpMyAdmin ; la prochaine connexion impose un nouvel enrôlement. Les noms correspondent à la migration `2026_12_01_152931_add_mfa_fields_to_users_table.php` ; suivre le SQL détaillé dans `DEPLOY.md`.
- Les suppressions ou mises à jour en masse via le constructeur de requêtes contournent les gardes du modèle Eloquent et sont à éviter, en particulier pour le compte Dev.
- Les mots de passe provisoires sont transmis par un canal séparé de l'adresse e-mail d'identification.
- Les comptes inutilisés doivent être désactivés, puis supprimés après validation.
- Toute modification d'hébergeur, de domaine ou de SMTP doit être testée avant l'annonce publique.
