<?php

namespace App\Entity;

/**
 * Entity representing a row in the tasks table. Contains no SQL logic (replacement for @Entity).
 */
class Task
{
    public ?int $id;
    public ?int $userId;
    public string $title;
    public ?string $description;
    public string $status;
    public string $priority;
    public ?string $createdAt;
    public ?string $updatedAt;

    public function __construct(array $row = [])
    {
        $this->id = isset($row['id']) ? (int) $row['id'] : null;
        $this->userId = isset($row['user_id']) && $row['user_id'] !== null ? (int) $row['user_id'] : null;
        $this->title = $row['title'] ?? '';
        $this->description = $row['description'] ?? '';
        $this->status = $row['status'] ?? 'todo';
        $this->priority = $row['priority'] ?? 'medium';
        $this->createdAt = $row['created_at'] ?? null;
        $this->updatedAt = $row['updated_at'] ?? null;
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'todo' => 'To Do',
            'in_progress' => 'In Progress',
            'done' => 'Done',
            default => $status,
        };
    }

    public static function priorityLabel(string $priority): string
    {
        return match ($priority) {
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            default => $priority,
        };
    }
}
