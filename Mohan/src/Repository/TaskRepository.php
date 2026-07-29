<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\Task;
use PDO;

/**
 * Solely responsible for talking to the tasks table via PDO Prepared Statements
 * (replacement for JpaRepository<Task, Integer>).
 */
class TaskRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * @return Task[]
     */
    public function findAll(?int $userId = null): array
    {
        if ($userId !== null) {
            $stmt = $this->db->prepare('SELECT * FROM tasks WHERE user_id = :user_id ORDER BY created_at DESC');
            $stmt->execute(['user_id' => $userId]);
        } else {
            $stmt = $this->db->query('SELECT * FROM tasks ORDER BY created_at DESC');
        }

        return array_map(
            fn (array $row) => new Task($row),
            $stmt->fetchAll()
        );
    }

    public function find(int $id): ?Task
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? new Task($row) : null;
    }

    /**
     * Looks up a task with the same title for the same user (used by TaskService to prevent duplicates).
     */
    public function findByTitleForUser(string $title, ?int $userId, ?int $excludeId = null): ?Task
    {
        $sql = 'SELECT * FROM tasks WHERE title = :title AND (user_id <=> :user_id)';
        $params = ['title' => $title, 'user_id' => $userId];

        if ($excludeId !== null) {
            $sql .= ' AND id != :exclude_id';
            $params['exclude_id'] = $excludeId;
        }

        $sql .= ' LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        return $row ? new Task($row) : null;
    }

    /**
     * Creates or updates the task depending on whether id is set, and returns the final id.
     */
    public function save(Task $task): int
    {
        if ($task->id) {
            $stmt = $this->db->prepare(
                'UPDATE tasks SET title = :title, description = :description, status = :status, priority = :priority WHERE id = :id'
            );
            $stmt->execute([
                'title' => $task->title,
                'description' => $task->description,
                'status' => $task->status,
                'priority' => $task->priority,
                'id' => $task->id,
            ]);

            return $task->id;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description, status, priority) VALUES (:user_id, :title, :description, :status, :priority)'
        );
        $stmt->execute([
            'user_id' => $task->userId,
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status,
            'priority' => $task->priority,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
