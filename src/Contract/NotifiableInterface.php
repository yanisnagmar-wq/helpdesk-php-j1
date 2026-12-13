<?php

namespace App\Contract;

interface NotifiableInterface
{
    public function getNotificationMessage(): string;
}
