# Helpdesk

## Présentation

Une application de support en PHP pour signaler un problème, suivre son traitement et retrouver ses demandes après reconnexion.

[Liste des tickets](docs/captures/liste.png) · [Création](docs/captures/creation.png) · [Détail](docs/captures/detail.png) · [Affichage mobile](docs/captures/mobile.png)

## Fonctionnalités disponibles

Tous les comptes peuvent créer une demande. Le titre contient 1 à 180 caractères et la description au moins 10. Les nouveaux tickets sont ouverts. Les priorités vont de basse à urgente.

| Rôle | Lecture | Modification du contenu | Statut | Suppression |
|---|---|---|---|---|
| Utilisateur | Ses tickets | Ses tickets | Non | Non |
| Technicien | File commune | Ses tickets | Tous | Non |
| Administrateur | Tous | Tous | Tous | Oui |

## Technologies

PHP orienté objet, PDO MySQL, InnoDB, HTML, Bootstrap 5.3.3 inclus localement et CSS. Les entités, dépôts, services et contrôleurs sont dans src. Les vues sont dans views et public contient les pages accessibles.

## Prérequis

PHP 8.0 ou supérieur en ligne de commande avec PDO, pdo_mysql, sessions et PCRE. MySQL 8 ou supérieur avec InnoDB et utf8mb4, ou MariaDB compatible. Essais effectués sous PHP 8.4.28 et MariaDB 11.8.9. Vérifier avec php -v et php -m. Aucun besoin de Composer ou npm.

## Installation

Cloner le dépôt avec Git ou extraire son archive. Ouvrir dans VS Code le dossier contenant autoload.php. Toutes les commandes suivantes partent de ce dossier. Démarrer MySQL dans WampServer.

## Configuration de la base de données

Sur une installation neuve, ouvrir phpMyAdmin sur le serveur MySQL, puis Importer et choisir [database/schema.sql](database/schema.sql). Le script crée et sélectionne helpdesk. Dans le client MySQL lancé depuis la racine du dépôt, on peut aussi utiliser la commande suivante.

```sql
SOURCE database/schema.sql;
```

Vérifier la présence de users et tickets. Chaque clé primaire id est auto-incrémentée. L’adresse e-mail est unique. La clé tickets.user_id référence users.id et interdit la suppression d’un auteur ayant des tickets. Le schéma est inchangé depuis le jour 4. Ne pas supprimer une base existante.

Database lit directement les variables d’environnement. Le fichier [.env.example](.env.example) sert de modèle, il n’est pas chargé automatiquement. Sur un Wamp local avec les réglages du jour 4, aucun changement nécessaire. Sinon, adapter les valeurs dans le même terminal PowerShell avant de lancer PHP.

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_PORT = '3306'
$env:DB_NAME = 'helpdesk'
$env:DB_USER = 'helpdesk_local'
$env:DB_PASSWORD = (Get-Credential -UserName $env:DB_USER -Message 'Compte MySQL local').GetNetworkCredential().Password
```

Utiliser un compte MySQL existant autorisé à lire et écrire dans la base. Ne pas enregistrer de secret dans Git.

## Lancement

```powershell
php tests/connexion.php
php database/seed.php
php -S 127.0.0.1:8000 -t public
```

Ouvrir [la page de connexion](http://127.0.0.1:8000/login.php). Garder le terminal ouvert. Ctrl+C arrête le serveur. En cas d’échec de connexion, vérifier le service MySQL, le port, la base et la présence de pdo_mysql dans php -m.

## Comptes de démonstration

Alice et Luc sont utilisateurs (alice@example.com, luc@example.com), Léa est technicienne (lea@example.com) et Sam administrateur (sam@example.com). Ces identités sont fictives. Le script seed.php affiche un mot de passe aléatoire une seule fois par nouveau compte et stocke uniquement son hash. Conserver les mots de passe en privé. Relancer le script ne modifie aucun compte existant. Les tickets sont créés depuis le formulaire.

## Tests et recette

Dans un second terminal configuré de la même façon, lancer php tests/jour4.php sur une base de test. Les écritures sont annulées après contrôle. Les identifiants peuvent présenter des écarts. La démonstration du jour 3 se lance avec php demos/jour3.php.

[Huit scénarios, résultats et anomalies](docs/recette-j5.md) · [Sécurité](docs/revue-securite-j5.md) · [Livraison](docs/livraison-j5.md)

## Limites connues

File commune aux techniciens, sans affectation individuelle ni pagination. Pas d’envoi d’e-mails ni de réinitialisation de mot de passe. Le serveur intégré est prévu pour une démonstration locale.

## Auteur et contexte pédagogique

Yanis Nagmar — IPSSI, projet Helpdesk de programmation orientée objet en PHP sur cinq journées.
