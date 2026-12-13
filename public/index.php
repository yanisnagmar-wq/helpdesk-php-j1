<?php

use App\Controllers\TicketController;
use App\Entities\Account;
use App\Exceptions\FieldException;
use App\Exceptions\TicketException;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

require __DIR__ . '/session.php';
protect(true, ['GET', 'POST']);
$users = new UserRepository();
$row = $users->findById((int) $_SESSION['user']['id']);
if (!$row) {
    $_SESSION = [];
    session_destroy();
    redirect('login.php');
}
$actor = new Account($row);
$controller = new TicketController(new TicketService(new TicketRepository(), $users, $actor));
$error = '';
$fields = [];
$ticket = null;
$notice = $_SESSION['notice'] ?? '';
unset($_SESSION['notice']);
$new = isset($_GET['new']);
$target = $_GET['id'] ?? null;
$input = fn(string $key) => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $id = $controller->submit($_POST);
            $_SESSION['notice'] = match ($input('action')) {
                'create' => "Ticket #$id créé.",
                'edit' => 'Modifications enregistrées.',
                'status' => 'Statut mis à jour.',
                'delete' => 'Ticket supprimé.'
            };
            redirect($id ? 'index.php?id=' . $id : 'index.php');
        } catch (FieldException $e) {
            http_response_code(422);
            $fields[$e->field] = $e->getMessage();
            $new = $input('action') === 'create';
            $target = $new ? null : $input('id');
        }
    }
    if ($target !== null) {
        $id = filter_var($target, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        [$ticket, $rights] = $controller->show($id ?: 0);
        $new = false;
    }
} catch (TicketException $e) {
    http_response_code($e->getCode() === 403 ? 403 : 422);
    $error = $e->getMessage();
    $new = false;
}
$tickets = $controller->index();
require __DIR__ . '/../views/tickets.php';
