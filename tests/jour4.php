<?php

use App\Controllers\TicketController;
use App\Database\Database;
use App\Entities\Account;
use App\Exceptions\TicketException;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\TicketService;

if (PHP_SAPI !== 'cli') {
    exit;
}
require __DIR__ . '/../autoload.php';

function check(bool $ok, string $test): void
{
    if (!$ok) {
        throw new RuntimeException("Échec du test $test");
    }
    echo "OK - $test", PHP_EOL;
}

function refuse(callable $action, string $test, int $code = 0): void
{
    try {
        $action();
    } catch (TicketException $e) {
        check($code === 0 && $e->getCode() === 0, $test);
        return;
    } catch (PDOException $e) {
        check($code > 0 && $e->errorInfo[1] === $code, $test);
        return;
    }
    throw new RuntimeException("Refus attendu pour $test");
}

$pdo = Database::getConnection();
$pdo->beginTransaction();
try {
    $users = new UserRepository();
    $tickets = new TicketRepository();
    $auth = new AuthService($users);
    $email = bin2hex(random_bytes(8)) . '@example.com';
    $pass = bin2hex(random_bytes(10));
    $uid = $users->create('Alice', 'Test', $email, $pass, 'user');
    $account = new Account($users->findById($uid));
    $service = new TicketService($tickets, $users, $account);
    $controller = new TicketController($service);
    check($auth->authenticate($email, $pass)['id'] == $uid, 'Authentification');
    check(!$auth->authenticate($email, 'incorrect'), 'Mauvais mot de passe refusé');
    check(!$auth->authenticate('absent-' . $email, $pass), 'Adresse inconnue refusée');
    refuse(fn() => $users->create('Luc', 'Test', $email, $pass, 'user'), 'E-mail unique', 1062);
    refuse(fn() => $pdo->exec("INSERT INTO tickets(title, description, user_id) VALUES ('Test','Test auteur',0)"), 'Clé étrangère', 1452);
    $title = "L'écran <b>test</b> SELECT 1";
    $id = $controller->submit(['action'=>'create','title'=>$title,'description'=>'Écran noir au démarrage','priority'=>'normal']);
    check($id > 0 && $tickets->findById($id)->getTitle() === $title, 'Création et lecture littérale du titre');
    check(count($controller->index()) === 1 && $controller->show($id)[0]->getStatus() === 'open', 'Liste et statut initial');
    check(count($tickets->findAll()) >= 1, 'Liste complète');
    $service->edit($id, 'Écran en panne', 'Nouvelle description', 'high');
    $ticket = $tickets->findById($id);
    check($ticket->getPriority() === 'high' && $ticket->getTitle() === 'Écran en panne'
        && $ticket->getDescription() === 'Nouvelle description', 'Modification relue en base');
    refuse(fn() => $service->createTicket(' ', 'Description', 'low'), 'Titre vide');
    refuse(fn() => $service->createTicket('A', 'court', 'low'), 'Description courte');
    refuse(fn() => $service->createTicket('A', 'Description', 'fausse'), 'Priorité inconnue');
    check($tickets->delete($id) && !$tickets->findById($id), 'Suppression et recherche absente');
    check(!$tickets->delete($id), 'Seconde suppression refusée');
} finally {
    $pdo->rollBack();
}
