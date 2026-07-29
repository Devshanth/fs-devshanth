<?php

namespace App\Service;

use App\Entity\Task;
use App\Repository\TaskRepository;
use InvalidArgumentException;

/**
 * Business rules for tasks. Knows nothing about HTTP or HTML (replacement for @Service).
 */
class TaskService
{
    private const STATUSES = ['todo', 'in_progress', 'done'];
    private const PRIORITIES = ['low', 'medium', 'high'];

    /** Status transition order for the "toggle status" action: todo -> in_progress -> done -> todo */
    private const NEXT_STATUS = [
        'todo' => 'in_progress',
        'in_progress' => 'done',
        'done' => 'todo',
    ];

    private TaskRepository $repository;

    public function __construct(?TaskRepository $repository = null)
    {
        $this->repository = $repository ?? new TaskRepository();
    }

    /**
     * @return Task[]
     */
    public function getAllTasks(?int $userId): array
    {
        return $this->repository->findAll($userId);
    }

    public function getTask(int $id): ?Task
    {
        return $this->repository->find($id);
    }

    public function createTask(?int $userId, string $title, string $description, string $priority): Task
    {
        $title = $this->validateTitle($title);
        $priority = $this->validatePriority($priority);

        if ($this->repository->findByTitleForUser($title, $userId)) {
            throw new InvalidArgumentException('A task with this title already exists.');
        }

        $task = new Task();
        $task->userId = $userId;
        $task->title = $title;
        $task->description = trim($description);
        $task->status = 'todo';
        $task->priority = $priority;

        $task->id = $this->repository->save($task);

        return $task;
    }

    public function updateTask(int $id, string $title, string $description, string $priority, string $status): Task
    {
        $task = $this->repository->find($id);
        if (!$task) {
            throw new InvalidArgumentException('Task not found.');
        }

        $title = $this->validateTitle($title);
        $priority = $this->validatePriority($priority);
        $status = $this->validateStatus($status);

        $duplicate = $this->repository->findByTitleForUser($title, $task->userId, $task->id);
        if ($duplicate) {
            throw new InvalidArgumentException('A task with this title already exists.');
        }

        $task->title = $title;
        $task->description = trim($description);
        $task->priority = $priority;
        $task->status = $status;

        $this->repository->save($task);

        return $task;
    }

    public function deleteTask(int $id): void
    {
        if (!$this->repository->find($id)) {
            throw new InvalidArgumentException('Task not found.');
        }

        $this->repository->delete($id);
    }

    /**
     * Applies the status cycle: todo -> in_progress -> done -> todo
     */
    public function toggleStatus(int $id): Task
    {
        $task = $this->repository->find($id);
        if (!$task) {
            throw new InvalidArgumentException('Task not found.');
        }

        $task->status = self::NEXT_STATUS[$task->status] ?? 'todo';
        $this->repository->save($task);

        return $task;
    }

    private function validateTitle(string $title): string
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException('Title is required.');
        }

        if (mb_strlen($title) > 255) {
            throw new InvalidArgumentException('Title is too long (255 characters max).');
        }

        return $title;
    }

    private function validatePriority(string $priority): string
    {
        return in_array($priority, self::PRIORITIES, true) ? $priority : 'medium';
    }

    private function validateStatus(string $status): string
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid status.');
        }

        return $status;
    }
}
