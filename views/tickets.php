<?php
$priorities = ['low'=>'Basse', 'normal'=>'Normale', 'high'=>'Haute', 'urgent'=>'Urgente'];
$statuses = ['open'=>'Ouvert', 'in_progress'=>'En cours', 'waiting'=>'En attente', 'closed'=>'Fermé'];
?>
<!doctype html>
<html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tickets · Helpdesk</title><link rel="stylesheet" href="style.css">
<header><strong>HELPDESK</strong><span><?= h($actor->getName()) ?></span>
<form action="logout.php" method="post"><?php csrf() ?><button>Déconnexion</button></form></header>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<div class="grid">
<aside><a href="index.php">+ Nouveau ticket</a><h2>Tickets (<?= count($tickets) ?>)</h2>
<?php if (!$tickets): ?><p>Aucun ticket pour le moment.</p><?php endif ?>
<?php foreach ($tickets as $item): ?>
<a class="item" href="?id=<?= $item->getId() ?>">
<small>#<?= $item->getId() ?> · <?= h($statuses[$item->getStatus()]) ?> · <?= h($priorities[$item->getPriority()]) ?></small>
<?= h($item->getTitle()) ?></a>
<?php endforeach ?></aside>
<main>
<?php if ($ticket): ?>
<small>TICKET #<?= $ticket->getId() ?> · <?= h($statuses[$ticket->getStatus()]) ?></small>
<h1><?= h($ticket->getTitle()) ?></h1>
<p>Par <?= h($ticket->getCreator()->getName()) ?> · Priorité <?= h($priorities[$ticket->getPriority()]) ?></p>
<?php else: ?><h1>Nouveau ticket</h1><?php endif ?>
<?php if (!$ticket || $rights['edit']): ?>
<form method="post">
<?php csrf() ?>
<input type="hidden" name="action" value="<?= $ticket ? 'edit' : 'create' ?>">
<input type="hidden" name="id" value="<?= $ticket?->getId() ?? 0 ?>">
<label>Titre<input name="title" maxlength="180" required value="<?= h($ticket?->getTitle() ?? '') ?>"></label>
<label>Description<textarea name="description" rows="5" minlength="10" required><?= h($ticket?->getDescription() ?? '') ?></textarea></label>
<label>Priorité<select name="priority">
<?php foreach ($priorities as $key => $label): ?>
<option value="<?= h($key) ?>" <?= ($ticket?->getPriority() ?? 'normal') === $key ? 'selected' : '' ?>><?= h($label) ?></option>
<?php endforeach ?></select></label>
<button><?= $ticket ? 'Enregistrer' : 'Créer le ticket' ?></button></form>
<?php else: ?><p><?= nl2br(h($ticket->getDescription())) ?></p><?php endif ?>
<?php if ($ticket && $rights['status']): ?>
<hr><form method="post"><?php csrf() ?>
<input type="hidden" name="id" value="<?= $ticket->getId() ?>">
<label>Statut<select name="status">
<?php foreach ($statuses as $key => $label): ?>
<option value="<?= h($key) ?>" <?= $ticket->getStatus() === $key ? 'selected' : '' ?>><?= h($label) ?></option>
<?php endforeach ?></select></label><button name="action" value="status">Changer le statut</button></form>
<?php endif ?>
<?php if ($ticket && $rights['delete']): ?>
<hr><form method="post"><?php csrf() ?><input type="hidden" name="id" value="<?= $ticket->getId() ?>">
<button class="danger" name="action" value="delete">Supprimer définitivement</button></form>
<?php endif ?>
</main></div></html>
