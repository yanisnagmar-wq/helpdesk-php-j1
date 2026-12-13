<?php

ini_set('display_errors', '0');
set_exception_handler(function (Throwable $e): void {
    error_log(get_class($e) . ' ' . $e->getCode());
    http_response_code(500);
    exit('Service indisponible. Vérifiez la configuration locale.');
});
require_once __DIR__ . '/../autoload.php';
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");
ini_set('session.use_strict_mode', '1');
session_name('HELPDESKJ4');
session_set_cookie_params([
    'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/',
    'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();

function redirect(string $url): void
{
    header("Location: $url", true, 303);
    exit;
}

function h(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf(): void
{
    echo '<input type="hidden" name="csrf_token" value="' . h($_SESSION['csrf_token']) . '">';
}

function protect(bool $private, array $methods): void
{
    $method = $_SERVER['REQUEST_METHOD'];
    if (!in_array($method, $methods, true)) {
        header('Allow: ' . implode(', ', $methods));
        http_response_code(405);
        exit('Méthode refusée.');
    }
    if ($private && !isset($_SESSION['user'])) {
        redirect('login.php');
    }
    if ($method === 'POST') {
        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            exit('Formulaire expiré ou non autorisé.');
        }
    }
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}
