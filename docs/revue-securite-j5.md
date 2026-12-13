# Revue de sécurité du jour 5

| Contrôle | Constat |
|---|---|
| PDO | Les paramètres variables passent par prepare et execute. Les fragments SQL de filtrage sont fixes et internes au dépôt. Émulation désactivée. |
| Affichage | La fonction h applique htmlspecialchars avec ENT_QUOTES et UTF-8. Le titre L’écran avec apostrophe et balises b est restitué littéralement, sans élément b dans le titre. |
| Champs obligatoires | Le service valide les longueurs et retire les espaces Unicode en bordure. Le titre vide, l’espace insécable et la description courte sont refusés. |
| Listes autorisées | Les valeurs hors liste de priorité et de statut ont renvoyé HTTP 422. Les anciennes valeurs françaises restent réservées aux démonstrations en mémoire. |
| Erreurs | Une connexion avec un nom de base inexistant a renvoyé HTTP 500 et « Service indisponible. Vérifiez la configuration locale. » sans requête ni identifiant. |
| Configuration | Les paramètres viennent de l’environnement. Aucun mot de passe réel identifié dans les fichiers du projet. Les valeurs de repli du TP sont locales. Le fichier .gitignore exclut les configurations locales et journaux courants. |
| Authentification | password_hash à la création, password_verify à la connexion, renouvellement de session et destruction à la sortie. Le compte est relu en base. Les droits sont contrôlés par TicketService. REC-08 confirme le cloisonnement. |
| Formulaires | Écritures par POST et comparaison du jeton avec hash_equals. POST sans jeton ou avec jeton invalide refusé (403). Déconnexion par GET refusée (405). |

## Corrections et limites

Le contrôle du titre a été renforcé et les erreurs sont désormais rattachées au champ concerné. Les écritures vérifient le retour du dépôt avant confirmation. [Recette et anomalies](recette-j5.md).

La file est commune aux techniciens. Aucun mécanisme de limitation des tentatives de connexion ni de récupération de mot de passe. Le serveur PHP intégré et les réglages de développement sont réservés au poste local. Utiliser uniquement public comme racine web. Ne jamais publier les sorties de seed.php ni un fichier contenant des secrets. Cette revue porte sur la version livrée localement, sans audit de l’historique GitHub.
