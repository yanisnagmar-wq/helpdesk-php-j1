<?php
$priorities = ['low'=>'Basse', 'normal'=>'Normale', 'high'=>'Haute', 'urgent'=>'Urgente'];
$statuses = ['open'=>'Ouvert', 'in_progress'=>'En cours', 'waiting'=>'En attente', 'closed'=>'Fermé'];
$colors = ['low'=>'light','normal'=>'secondary','high'=>'warning','urgent'=>'danger',
    'open'=>'primary','in_progress'=>'info','waiting'=>'warning','closed'=>'success'];
function badges($item, $statuses, $priorities, $colors): void
{
    foreach ([$item->getStatus(), $item->getPriority()] as $code) {
        $label = $statuses[$code] ?? $priorities[$code];
        echo '<span class="badge text-bg-' . h($colors[$code]) . '">' . h($label) . '</span> ';
    }
}
function warning(array $fields, string $name): void
{
    if (isset($fields[$name])) {
        echo '<p role="alert" id="err-' . h($name) . '">' . h($fields[$name]) . '</p>';
    }
}
$retry = $fields && in_array($input('action'), ['edit', 'create'], true);
$title = $retry ? $input('title') : ($ticket?->getTitle() ?? '');
$description = $retry ? $input('description') : ($ticket?->getDescription() ?? '');
$priority = $retry ? $input('priority') : ($ticket?->getPriority() ?? 'normal');
$page = $ticket ? 'Ticket #' . $ticket->getId() : ($new ? 'Nouveau ticket' : 'Liste des tickets');
?>
<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page) ?> · Helpdesk</title><link rel="stylesheet" href="bootstrap.min.css"><link rel="stylesheet" href="style.css"></head>
<body>
<header><nav><strong>Helpdesk</strong><a href="index.php">Liste des tickets</a>
<span><?= h($actor->getName()) ?></span>
<form action="logout.php" method="post"><?php csrf() ?><button class="quiet">Déconnexion</button></form></nav></header>
<main>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<?php if ($notice): ?><p role="status"><?= h($notice) ?></p><?php endif ?>
<?php if (!$new && !$ticket): ?>
<section class="heading"><h1>Liste des tickets <small><?= count($tickets) ?></small></h1>
<a class="primary" href="?new=1">+ Nouveau ticket</a></section>
<div class="panel">
<?php if (!$tickets): ?><p class="empty">Aucun ticket pour le moment. Utilise « Nouveau ticket » pour décrire ton problème.</p><?php endif ?>
<?php foreach ($tickets as $item): ?>
<a class="item" href="?id=<?= $item->getId() ?>"><small>#<?= $item->getId() ?></small>
<div><b><?= h($item->getTitle()) ?></b><span><?= h($item->getCreator()->getName()) ?></span></div>
<div><?php badges($item, $statuses, $priorities, $colors) ?></div></a>
<?php endforeach ?></div>
<?php else: ?>
<a href="index.php">← Retour à la liste</a>
<section class="heading"><h1><?= h($page) ?></h1>
<?php if ($ticket): ?><div><?php badges($ticket, $statuses, $priorities, $colors) ?></div><?php endif ?></section>
<div class="panel pad">
<?php if ($ticket): ?><h2><?= h($ticket->getTitle()) ?></h2>
<p>Demande de <?= h($ticket->getCreator()->getName()) ?></p><?php endif ?>
<?php if ($new || $rights['edit']): ?>
<form method="post">
<?php csrf() ?>
<input type="hidden" name="action" value="<?= $ticket ? 'edit' : 'create' ?>">
<input type="hidden" name="id" value="<?= $ticket?->getId() ?? 0 ?>">
<label for="title">Titre</label>
<input id="title" name="title" maxlength="180" required value="<?= h($title) ?>">
<?php warning($fields,'title') ?>
<label for="description">Description (10 caractères minimum)</label>
<textarea id="description" name="description" rows="4" minlength="10" required><?= h($description) ?></textarea>
<?php warning($fields,'description') ?>
<label for="priority">Priorité</label><select id="priority" name="priority">
<?php foreach ($priorities as $key => $label): ?>
<option value="<?= h($key) ?>" <?= $priority === $key ? 'selected' : '' ?>><?= h($label) ?></option>
<?php endforeach ?></select>
<?php warning($fields,'priority') ?>
<button><?= $ticket ? 'Enregistrer' : 'Créer le ticket' ?></button></form>
<?php else: ?><p><?= nl2br(h($ticket->getDescription())) ?></p><?php endif ?>
<?php if ($ticket && $rights['status']): ?>
<hr><form method="post"><?php csrf() ?>
<input type="hidden" name="id" value="<?= $ticket->getId() ?>">
<label for="status">Statut</label><select id="status" name="status">
<?php foreach ($statuses as $key => $label): ?>
<option value="<?= h($key) ?>" <?= $ticket->getStatus() === $key ? 'selected' : '' ?>><?= h($label) ?></option>
<?php endforeach ?></select><?php warning($fields,'status') ?>
<button name="action" value="status">Changer le statut</button></form>
<?php endif ?>
<?php if ($ticket && $rights['delete']): ?>
<hr><form method="post"><?php csrf() ?><input type="hidden" name="id" value="<?= $ticket->getId() ?>">
<button class="danger" name="action" value="delete">Supprimer définitivement</button></form>
<?php endif ?></div>
<?php endif ?></main></body></html>
