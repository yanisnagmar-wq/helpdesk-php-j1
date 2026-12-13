<?php

namespace App\Entities;

use InvalidArgumentException;
use App\Contract\NotifiableInterface;

class Ticket implements NotifiableInterface
{
    private string $title;
    private string $priority;
    private string $status;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        private int $id,
        string $title,
        private string $description,
        string $priority,
        string $status,
        private User $creator
    ) {
        $this->changeTitle($title);
        $this->changePriority($priority);
        $this->changeStatus($status);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDescription(): string
    {
        return $this->description;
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

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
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
        $allowedPriorities = ['basse', 'normale', 'haute', 'critique', 'low', 'normal', 'high', 'urgent'];

        if (!in_array($newPriority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        $this->priority = $newPriority;
    }

    public function changeStatus(string $newStatus): void
    {
        $allowedStatuses = ['ouvert', 'en_cours', 'ferme', 'open', 'in_progress', 'waiting', 'closed'];

        if (!in_array($newStatus, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $this->status = $newStatus;
    }

    public function close(): void
    {
        $this->changeStatus(in_array($this->status, ['ouvert', 'en_cours', 'ferme'], true) ? 'ferme' : 'closed');
    }

    public function display(): void
    {
        $technicianName = $this->assignedTechnician?->getName() ?? 'Aucun';

        echo 'Identifiant : ' . $this->id . PHP_EOL;
        echo 'Titre : ' . $this->title . PHP_EOL;
        echo 'Description : ' . $this->description . PHP_EOL;
        echo 'Priorité : ' . $this->priority . PHP_EOL;
        echo 'Statut : ' . $this->status . PHP_EOL;
        echo 'Créateur : ' . $this->creator->getName() . PHP_EOL;
        echo 'Technicien : ' . $technicianName . PHP_EOL;
        echo 'Commentaires : ' . count($this->comments) . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo '- ' . $comment->getAuthor()->getName()
                . ' : ' . $comment->getMessage() . PHP_EOL;
        }
    }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' "' . $this->title
            . '" a pour état ' . $this->status . '.';
    }
}
