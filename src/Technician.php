<?php

require_once __DIR__ . '/User.php';

class Technician extends User
{
    public function __construct(
        int $id,
        string $name,
        string $email,
        private string $speciality
    ) {
        parent::__construct($id, $name, $email);
    }

    public function getSpeciality(): string
    {
        return $this->speciality;
    }

    public function getRole(): string
    {
        return 'Technicien';
    }
}
