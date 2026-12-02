# Fiche de recette manuelle

À remplir pendant la recette, sur une copie de test ou sur le site de préproduction. Ne faites pas ces essais sur des données de production à conserver. Utilisez des comptes et des contenus de test ; supprimez-les à la fin si cela est approprié.

## Informations de la recette

- Date : ____________________
- Personne qui effectue la recette : ____________________
- Adresse testée : ____________________
- Navigateur et version : ____________________
- Environnement (local / préproduction / production) : ____________________
- Version ou commit testé : ____________________
- Compte de test utilisé (ne pas noter le mot de passe) : ____________________
- Navigateur avec outils de développement disponible : [ ] oui [ ] non

Résultat à cocher pour chaque contrôle : `[ ] OK` ou `[ ] À corriger`. Décrire les anomalies dans la section « Anomalies et suivi » à la fin.

## 1. Affichage responsive — pages publiques

Dans les outils de développement du navigateur, réglez la largeur de la fenêtre à **360 px**, **768 px** puis **1280 px**. Vérifiez chaque page à chaque largeur : aucun défilement horizontal involontaire, contenu lisible, images cadrées correctement, boutons et liens utilisables.

| Page publique | 360 px | 768 px | 1280 px |
| --- | --- | --- | --- |
| Accueil `/` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| À propos `/a-propos` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Horaires et lieu `/horaires-et-lieu` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Liste des événements `/evenements` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Détail d'un événement `/evenements/{id}` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Annonces `/annonces` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Albums `/galerie` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Photos d'un album `/galerie/{slug}` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Prédications `/predications` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Contact `/contact` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Don `/don` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Page introuvable (URL inconnue) | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |

Pour les pages de détail, créez un événement et un album de test au besoin. Notez les URL effectivement vérifiées :

- Détail d'événement : ____________________
- Album : ____________________

## 2. Affichage responsive — administration

Connectez-vous avec un compte de test autorisé. À **360 px**, **768 px** et **1280 px**, vérifiez les lignes ci-dessous. Contrôlez les tableaux, menus, formulaires, fenêtres de confirmation et messages ; aucun élément ne doit devenir inaccessible ou déborder de l'écran.

| Page ou parcours d'administration | 360 px | 768 px | 1280 px |
| --- | --- | --- | --- |
| Connexion `/admin` | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Tableau de bord | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Événements : liste, création et modification | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Annonces : liste, création et modification | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Prédications : liste, création et modification | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Albums : liste, création et modification | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Photos : ajout depuis un album et aperçu | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Réglages du site : consultation et modification | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Utilisateurs : liste, création et modification (compte autorisé) | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |
| Profil et changement de mot de passe | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger | [ ] OK [ ] À corriger |

## 3. Navigation au clavier et accessibilité

- [ ] Toutes les commandes principales peuvent être atteintes avec `Tab` et `Maj+Tab`.
- [ ] L'ordre de tabulation est logique ; aucun contrôle ne piège le focus.
- [ ] Les liens et boutons s'activent avec les touches appropriées (`Entrée` ou `Espace`).
- [ ] Le menu mobile peut être ouvert, parcouru et refermé au clavier.
- [ ] Les fenêtres de dialogue et menus rendent le focus visible et le restituent correctement à la fermeture.
- [ ] Le focus est toujours clairement visible sur le site public et dans l'administration.
- [ ] Les images informatives ont un texte alternatif pertinent ; les images décoratives ne répètent pas inutilement le contenu.
- [ ] Les titres suivent un ordre cohérent et chaque page a un titre principal identifiable.
- [ ] Les champs de formulaire ont des libellés compréhensibles ; les erreurs sont associées aux champs concernés.
- [ ] Les contrastes du texte, des liens, des boutons et des états de focus restent lisibles sur chaque thème utilisé.

Outil ou méthode de vérification des contrastes : ____________________

Résultat / anomalies : ____________________________________________________________

## 4. Formulaire de contact

Effectuez les essais avec des données fictives et une boîte de réception de test contrôlée.

- [ ] Envoyer le formulaire vide affiche les erreurs attendues sans erreur serveur.
- [ ] Envoyer une adresse e-mail invalide est refusé avec un message compréhensible.
- [ ] Après une validation échouée, les champs autorisés conservent leur saisie ; le champ honeypot n'est pas exposé aux visiteurs.
- [ ] Envoyer un message valide affiche la confirmation attendue.
- [ ] Avec le SMTP configuré, le message arrive dans la boîte de test (vérifier aussi les courriers indésirables).
- [ ] Une soumission avec le honeypot rempli est rejetée ou ignorée conformément au comportement prévu.
- [ ] Le jeton CSRF est présent et une soumission sans jeton valide n'est pas acceptée.

Adresse de test utilisée (sans mot de passe) : ____________________

Résultat de la réception SMTP / heure : ____________________________________________

## 5. Pages d'erreur et liens partagés

- [ ] Une URL publique inconnue affiche la page 404 personnalisée, avec une navigation de retour utile.
- [ ] Un événement inexistant affiche une réponse 404.
- [ ] Un album inexistant affiche une réponse 404.
- [ ] La page d'accueil et une page de contenu ont un titre et une description de partage cohérents.
- [ ] Les balises Open Graph (`og:title`, `og:description`, `og:url` et image lorsqu'elle est configurée) correspondent à la page.
- [ ] L'aperçu du lien partagé est lisible et ne révèle aucun contenu privé.

URL testée pour l'aperçu : ____________________

Destination / outil d'aperçu : ____________________

Résultat / capture à conserver : __________________________________________________

## 6. Galerie et chargement

Effectuez la mesure dans des conditions notées, sur la page des albums puis sur un album contenant plusieurs images. Répétez si le résultat varie nettement. N'inventez pas de seuil : inscrivez l'objectif de chargement convenu avec le propriétaire.

- [ ] La liste des albums s'affiche et les images prévues se chargent.
- [ ] Un album s'ouvre et toutes ses miniatures s'affichent correctement.
- [ ] Les images ont un texte alternatif et ne déforment pas la mise en page.
- [ ] Le chargement différé des images ne laisse pas de zone vide bloquée lorsqu'on fait défiler la page.
- [ ] Les liens de fichiers d'image fonctionnent et ne révèlent pas de chemin de stockage privé.
- [ ] La galerie reste utilisable à 360 px, 768 px et 1280 px.

| Mesure | Résultat |
| --- | --- |
| Navigateur / appareil | ____________________ |
| Connexion ou conditions de test | ____________________ |
| Objectif convenu | ____________________ |
| Temps pour `/galerie` | ____________________ |
| Temps pour un album | ____________________ |
| Nombre d'images de l'album | ____________________ |
| Taille totale transférée, si mesurée | ____________________ |

## 7. Parcours des profils d'administration

Utilisez un compte distinct pour chaque profil. Pour chaque refus, essayez aussi l'URL directe de la page ou de l'action : masquer un lien du menu ne suffit pas. Employez uniquement des contenus de test.

### Responsable

- [ ] Peut consulter et gérer les événements, annonces, prédications, albums, photos, réglages et utilisateurs autorisés.
- [ ] Peut créer un utilisateur de test et lui attribuer uniquement les droits autorisés.
- [ ] Ne peut ni voir ni modifier le profil ou les droits du compte Dev.
- [ ] Une tentative directe de supprimer, désactiver ou réduire les droits de Dev est refusée.
- [ ] Ne peut pas s'attribuer des droits qu'il ne possède pas ni modifier ses propres droits.

### Éditeur

- [ ] Voit et peut gérer les événements, annonces et prédications conformément à ses droits.
- [ ] Ne voit pas les albums/photos, réglages du site ni utilisateurs dans son menu.
- [ ] Les accès directs et actions d'écriture sur ces sections non autorisées sont refusés.
- [ ] Ne peut pas s'accorder des droits supplémentaires ni les donner à un autre compte.

### Photographe

- [ ] Voit et peut gérer les albums et les photos conformément à ses droits.
- [ ] Peut ajouter une photo depuis la fiche d'un album et vérifier son affichage public.
- [ ] Ne voit pas les événements, annonces, prédications, réglages du site ni utilisateurs dans son menu.
- [ ] Les accès directs et actions d'écriture sur ces sections non autorisées sont refusés.
- [ ] Ne peut pas s'accorder des droits supplémentaires ni les donner à un autre compte.

### Contrôles complémentaires des comptes

- [ ] Un visiteur non connecté est redirigé vers la connexion pour les pages protégées de l'administration.
- [ ] Un compte avec mot de passe provisoire doit le changer avant d'accéder au panneau.
- [ ] Un compte désactivé ne peut pas se connecter et une session déjà ouverte ne permet plus d'utiliser le panneau.
- [ ] Seul Dev peut attribuer le profil Dev.
- [ ] Le compte Dev ne peut pas être supprimé ou désactivé par un autre compte.
- [ ] Les erreurs d'autorisation n'affichent pas de données sensibles.

Compte de chaque profil (ne noter aucun mot de passe) :

- Responsable : ____________________
- Éditeur : ____________________
- Photographe : ____________________
- Dev, pour le contrôle protégé : ____________________

## 8. Bilan de la recette

- [ ] Tous les contrôles obligatoires sont réussis.
- [ ] Les anomalies bloquantes sont corrigées puis retestées.
- [ ] Les essais ont été effectués sans supprimer ni modifier de données réelles.
- [ ] Les comptes et contenus créés uniquement pour la recette ont été retirés ou identifiés pour nettoyage.

Décision : [ ] Accepté [ ] Accepté avec réserves [ ] Refusé

Commentaires / réserves : _________________________________________________________

________________________________________________________________________________

Nom et date de validation : _______________________________________________________

## Anomalies et suivi

| N° | Page / profil / largeur | Étapes pour reproduire et résultat observé | Gravité / priorité | Responsable | Corrigé et retesté |
| --- | --- | --- | --- | --- | --- |
| 1 | ____________________ | ____________________ | ____________________ | ____________________ | [ ] |
| 2 | ____________________ | ____________________ | ____________________ | ____________________ | [ ] |
| 3 | ____________________ | ____________________ | ____________________ | ____________________ | [ ] |
