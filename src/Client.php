<?php

require_once __DIR__ . '/User.php';

class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}