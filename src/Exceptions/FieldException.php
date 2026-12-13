<?php

namespace App\Exceptions;

class FieldException extends TicketException
{
    public function __construct(public string $field, string $message)
    {
        parent::__construct($message);
    }
}
