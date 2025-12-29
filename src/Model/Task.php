<?php

namespace App\Model;

class Task
{
    private ?int $id;
    private string $title;
    private bool $completed;
    private ?string $createdAt;

    public function __construct(string $title, bool $completed = false, ?int $id = null, ?string $createdAt = null)
    {
        $this->id = $id;
        $this->title = $title;
        $this->completed = $completed;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function isCompleted(): bool { return $this->completed; }
    public function getCreatedAt(): ?string { return $this->createdAt; }

    public function setTitle(string $title): void { $this->title = $title; }
    public function setCompleted(bool $completed): void { $this->completed = $completed; }
}