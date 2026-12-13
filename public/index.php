<?php

use App\Controllers\TicketController;
use App\Entities\Account;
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
$ticket = null;
try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $controller->submit($_POST);
        redirect($id ? 'index.php?id=' . $id : 'index.php');
    }
    if (isset($_GET['id'])) {
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        [$ticket, $rights] = $controller->show($id ?: 0);
    }
} catch (TicketException $e) {
    http_response_code($e->getCode() === 403 ? 403 : 422);
    $error = $e->getMessage();
}
$tickets = $controller->index();
require __DIR__ . '/../views/tickets.php';
