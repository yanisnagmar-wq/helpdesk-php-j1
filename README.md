# Helpdesk — Jour 3

Lancer les commandes à la racine du projet avec PHP 8.0 ou supérieur.

```sh
php public/index.php
```

La démonstration crée deux tickets pour Yanis, affiche la liste et consulte le premier ticket. Après fermeture, « Écran noir au démarrage » est fermé et « Problème de messagerie » reste ouvert. Le refus de la deuxième fermeture confirme que le service applique la règle métier.

## Organisation

- src/Entities regroupe Ticket et User.
- src/Repositories stocke les tickets en mémoire pendant une exécution.
- src/Services valide les demandes et gère le cycle de vie des tickets.
- src/Exceptions contient TicketException pour signaler les erreurs métier.
- src/Controllers transmet les demandes au service et renvoie la liste, le ticket ou le message d’erreur.
- autoload.php associe le préfixe App\\ au dossier src/ selon PSR-4.

## Tests

```sh
php demos/repository.php
php demos/service.php
php demos/controller.php
```

Chaque script repart avec un stockage vide. Les 25 contrôles affichent OK en cas de réussite. Une erreur interrompt le script concerné.

Les exemples et tests des deux premiers jours restent accessibles dans examples/ et tests/. Le point d’entrée du jour 3 est public/index.php. Les données sont réinitialisées à chaque lancement.
