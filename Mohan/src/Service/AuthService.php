<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use InvalidArgumentException;

/**
 * Business rules for registration and login (replacement for a security-focused @Service).
 */
class AuthService
{
    private UserRepository $repository;

    public function __construct(?UserRepository $repository = null)
    {
        $this->repository = $repository ?? new UserRepository();
    }

    public function register(string $username, string $email, string $password, string $passwordConfirm): User
    {
        $username = trim($username);
        $email = trim($email);

        if (mb_strlen($username) < 3) {
            throw new InvalidArgumentException('Username must be at least 3 characters.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address.');
        }

        if (mb_strlen($password) < 6) {
            throw new InvalidArgumentException('Password must be at least 6 characters.');
        }

        if ($password !== $passwordConfirm) {
            throw new InvalidArgumentException('Passwords do not match.');
        }

        if ($this->repository->findByUsername($username)) {
            throw new InvalidArgumentException('This username is already taken.');
        }

        if ($this->repository->findByEmail($email)) {
            throw new InvalidArgumentException('This email is already registered.');
        }

        $user = new User();
        $user->username = $username;
        $user->email = $email;
        $user->password = password_hash($password, PASSWORD_DEFAULT);

        $user->id = $this->repository->save($user);

        return $user;
    }

    public function attempt(string $usernameOrEmail, string $password): User
    {
        $usernameOrEmail = trim($usernameOrEmail);

        $user = $this->repository->findByUsername($usernameOrEmail)
            ?? $this->repository->findByEmail($usernameOrEmail);

        if (!$user || !password_verify($password, $user->password)) {
            throw new InvalidArgumentException('Invalid username or password.');
        }

        return $user;
    }
}
