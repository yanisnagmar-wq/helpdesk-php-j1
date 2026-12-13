<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;

class Comment implements NotifiableInterface
{
    public function __construct(
        private User $author,
        private string $message
    ) {
    }

    public function getAuthor(): User
    {
        return $this->author;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getNotificationMessage(): string
    {
        return 'Nouveau commentaire de ' . $this->author->getName()
            . ' : ' . $this->message;
    }
}
