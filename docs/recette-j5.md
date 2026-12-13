# Recette fonctionnelle du Helpdesk

Essai isolé sous PHP 8.4.28, MariaDB 11.8.9 avec PDO MySQL et Chromium. Le schéma a été importé sur une instance vide, puis les quatre comptes fictifs créés par seed.php. Les identifiants ci-dessous dépendent du jeu de données. Les captures proviennent de cet essai, pas du poste WampServer.

| ID | Action | Attendu | Observé | Statut | Preuve |
|---|---|---|---|---|---|
| REC-01 | Ouvrir / sans session | Accueil accessible, données protégées | Redirection puis formulaire HTTP 200 | PASS | [Connexion](captures/connexion.png) |
| REC-02 | Revenir à la liste après quatre créations | Retrouver les demandes d’Alice | Quatre titres, identifiants, priorités et statuts visibles | PASS | [Liste](captures/liste.png) |
| REC-03 | Créer « Écran noir au démarrage » avec priorité haute | Ticket identifiable et enregistré | Ticket #1, titre exact, high et open relus dans tickets | PASS | [Formulaire](captures/creation.png) · [Détail](captures/detail.png) |
| REC-04 | Saisir une espace insécable comme seul titre | Refus avec indication du champ | Message sous Titre, nombre de lignes inchangé | PASS | [Refus](captures/invalide.png) |
| REC-05 | Sélectionner le premier ticket après modification | Ouvrir le bon détail | URL id=1, ajout « Câble vérifié. » retrouvé dans la description et en base | PASS | [Contrôles](resultats-j5.txt) |
| REC-06 | Ouvrir index.php?id=999999 | Réponse contrôlée | HTTP 403 et message générique sans trace technique | PASS | [Absent](captures/absent.png) |
| REC-07 | Avec Léa, passer le ticket #1 en cours | État persistant | in_progress relu en base et sélectionné dans la page | PASS | [Statut](captures/statut.png) |
| REC-08 | Sortir puis ouvrir le ticket avec Luc | Aucun accès au contenu d’Alice | Sans session, retour à la connexion. Avec Luc, HTTP 403 et titre absent | PASS | [Refus](captures/refus.png) |

## Anomalies reproduites sur le jour 4

1. **Haute priorité, service.** Créer un ticket dont le titre contient seulement U+00A0 avec une description valide. Avant correction, l’insertion réussissait (ticket #5 de la première base d’essai). Le service nettoie désormais les séparateurs Unicode avant validation. REC-04 confirme le refus et REC-03 confirme la création valide.
2. **Priorité moyenne, contrôleur et vue.** Modifier le titre de « Clavier » avec trois espaces, en conservant une description valide. Après le refus, la page affichait « Nouveau ticket » et une description vide. Le traitement conserve le ticket, les valeurs saisies et le champ concerné. Le nouvel essai garde le titre initial en base, puis accepte une modification valide. [Formulaire corrigé](captures/correction.png).

## Navigation et limites

Tab passe du titre à la description. Le parcours liste, création, détail et retour est fonctionnel. Pas de débordement horizontal constaté sur ces trois écrans à 375 px. [Liste mobile](captures/mobile.png).

Aucun blocage constaté sur ces scénarios. Vérification limitée à Chromium et MariaDB, sans test de charge ni de modifications simultanées. Voir la [revue de sécurité](revue-securite-j5.md).
