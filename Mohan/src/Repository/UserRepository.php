<?php

namespace App\Repository;

use App\Core\Database;
use App\Entity\User;
use PDO;

/**
 * Solely responsible for talking to the users table via PDO Prepared Statements.
 */
class UserRepository
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function find(int $id): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? new User($row) : null;
    }

    public function findByUsername(string $username): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
        $stmt->execute(['username' => $username]);
        $row = $stmt->fetch();

        return $row ? new User($row) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        return $row ? new User($row) : null;
    }

    public function save(User $user): int
    {
        if ($user->id) {
            $stmt = $this->db->prepare(
                'UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id'
            );
            $stmt->execute([
                'username' => $user->username,
                'email' => $user->email,
                'password' => $user->password,
                'id' => $user->id,
            ]);

            return $user->id;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)'
        );
        $stmt->execute([
            'username' => $user->username,
            'email' => $user->email,
            'password' => $user->password,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
