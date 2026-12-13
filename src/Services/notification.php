<?php

namespace App\Services;

use App\Contract\NotifiableInterface;

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}
