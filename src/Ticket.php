<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function display(): void
    {
        echo 'Identifiant : ' . $this->id . PHP_EOL;
        echo 'Titre : ' . $this->title . PHP_EOL;
        echo 'Description : ' . $this->description . PHP_EOL;
        echo 'Priorité : ' . $this->priority . PHP_EOL;
        echo 'Statut : ' . $this->status . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        $newTitle = trim($newTitle);

        if ($newTitle === '') {
            throw new InvalidArgumentException('Le titre ne peut pas être vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        $allowedPriorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($newPriority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        $this->priority = $newPriority;
    }

    public function changeStatus(string $newStatus): void
    {
        $allowedStatuses = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $this->status = $newStatus;
    }

    public function close(): void
    {
        $this->changeStatus('ferme');
    }
}
