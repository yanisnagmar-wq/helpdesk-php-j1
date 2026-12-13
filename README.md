# Helpdesk — Jour 4

## Démarrage local

Avec PHP 8.0 ou supérieur, PDO MySQL et MySQL en marche, importer database/schema.sql depuis phpMyAdmin. Utiliser une base de TP dédiée. Le script ne remplace pas des tables existantes.

Depuis la racine du projet, lancer dans PowerShell les commandes suivantes.

```powershell
php tests/connexion.php
php tests/jour4.php
php database/seed.php
php -S 127.0.0.1:8000 -t public
```

Ouvrir http://127.0.0.1:8000/login.php et utiliser les identifiants générés par seed.php. Conserver les mots de passe localement. Chaque mot de passe est affiché une seule fois à la création, puis seul son hash est enregistré. Un compte existant reste inchangé.

## Configuration d’exemple

Les valeurs locales par défaut sont DB_HOST=127.0.0.1, DB_PORT=3306, DB_NAME=helpdesk, DB_USER=root et DB_PASSWORD vide. Pour les changer, définir les variables dans le terminal avant les commandes PHP. Exemple pour un port différent, uniquement si nécessaire.
```powershell
$env:DB_PORT = '3307'
```
Utiliser un compte MySQL dédié avec les droits de lecture et d’écriture sur helpdesk pour toute installation partagée. Garder les secrets hors du dépôt. Le serveur PHP intégré est réservé aux essais locaux.

## Données

users.id et tickets.id sont les clés primaires auto-incrémentées. L’adresse unique permet d’identifier un compte sans ambiguïté lors de la connexion. Un utilisateur peut créer plusieurs tickets. Chaque ticket a exactement un auteur car tickets.user_id est obligatoire et référence users.id. ON DELETE RESTRICT empêche la suppression d’un utilisateur qui possède encore des tickets. Les dates sont gérées par MySQL. Les index facilitent le filtrage par statut, auteur et date.

[Capture de la structure](docs/structure.png) · [Résultats des tests](docs/tests-j4.txt)

## Parcours et permissions

Se connecter avec alice@example.com, créer un ticket avec une description de dix caractères ou plus, puis modifier son titre. Le statut initial est open. Se déconnecter et vérifier avec luc@example.com que le ticket reste privé. Le compte lea@example.com peut changer le statut. Le compte sam@example.com peut supprimer le ticket.

| Rôle | Lecture | Modification du contenu | Statut | Suppression |
|---|---|---|---|---|
| Utilisateur | Ses tickets | Ses tickets | Non | Non |
| Technicien | File commune | Ses tickets | Tous | Non |
| Administrateur | Tous | Tous | Tous | Oui |

Tous peuvent créer une demande en leur nom. La file de support est commune car le schéma ne contient pas de colonne d’affectation. Les droits sont contrôlés par TicketService pour chaque action. La session ne contient ni mot de passe ni hash. Les formulaires utilisent POST avec jeton CSRF. Les vues échappent les données avec htmlspecialchars. Les dépôts utilisent des requêtes préparées pour les valeurs variables.

## Organisation

Le code conserve src et autoload.php. Le contrôleur transmet les actions au service. TicketRepository convertit les lignes MySQL en objets Ticket. Database partage la connexion PDO dans le processus. La branche du jour 4 utilise les valeurs anglaises du schéma. Les classes MemoryTicketService et MemoryTicketController conservent le scénario en mémoire du jour 3, exécutable avec php demos/jour3.php. Les anciennes démonstrations restent disponibles dans demos et examples.

Le test tests/jour4.php exécute ses écritures dans une transaction annulée en fin de test. Les identifiants automatiques peuvent donc présenter des écarts. Les comptes générés par database/seed.php restent enregistrés.
