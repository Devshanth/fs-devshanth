<?php

namespace App\Entity;

/**
 * Entity representing a row in the users table (replacement for @Entity User).
 */
class User
{
    public ?int $id;
    public string $username;
    public string $email;
    public string $password;
    public ?string $createdAt;

    public function __construct(array $row = [])
    {
        $this->id = isset($row['id']) ? (int) $row['id'] : null;
        $this->username = $row['username'] ?? '';
        $this->email = $row['email'] ?? '';
        $this->password = $row['password'] ?? '';
        $this->createdAt = $row['created_at'] ?? null;
    }
}
