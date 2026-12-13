<?php

use App\Repositories\UserRepository;
use App\Services\AuthService;

require __DIR__ . '/session.php';
protect(false, ['GET', 'POST']);
if (isset($_SESSION['user'])) {
    redirect('index.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthService(new UserRepository());
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $user = is_string($email) && is_string($password) ? $auth->authenticate($email, $password) : null;
    if ($user) {
        session_regenerate_id(true);
        $_SESSION = ['user' => $user];
        redirect('index.php');
    }
    $error = 'Adresse e-mail ou mot de passe incorrect.';
}
?>
<!doctype html>
<html lang="fr"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Connexion · Helpdesk</title><link rel="stylesheet" href="bootstrap.min.css"><link rel="stylesheet" href="style.css">
<main class="login panel pad"><small>HELPDESK / ASSISTANCE</small><h1>Connexion</h1>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif ?>
<form method="post">
<?php csrf() ?>
<label>Adresse e-mail<input type="email" name="email" autocomplete="username" required></label>
<label>Mot de passe<input type="password" name="password" autocomplete="current-password" required></label>
<button>Se connecter</button></form></main></html>
