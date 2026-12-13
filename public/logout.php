<?php

require __DIR__ . '/session.php';
protect(true, ['POST']);
$_SESSION = [];
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], true);
session_destroy();
redirect('login.php');
