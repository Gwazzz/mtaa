<?php

namespace App\Services;

use PDO;
use Exception;

class AuthService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Register a new user
     */
    public function register(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO users
            (
                fullname,
                email,
                phone,
                password,
                role,
                status
            )
            VALUES
            (
                ?, ?, ?, ?, 'owner', 'active'
            )
        ");

        $stmt->execute([
            $data['fullname'],
            $data['email'],
            $data['phone'],
            password_hash($data['password'], PASSWORD_DEFAULT)
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Check whether an email already exists
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        return (bool)$stmt->fetch();
    }

    /**
     * Find user by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM users
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    /**
     * Find user by email
     */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM users
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    /**
     * Login user
     */
    public function login(string $email, string $password): array
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            throw new Exception("Invalid email or password.");
        }

        if (!password_verify($password, $user['password'])) {
            throw new Exception("Invalid email or password.");
        }

        if ($user['status'] !== 'active') {
            throw new Exception("Your account has been deactivated.");
        }

        $stmt = $this->pdo->prepare("
            UPDATE users
            SET last_login = NOW()
            WHERE id = ?
        ");

        $stmt->execute([$user['id']]);

        return $user;
    }

    /**
     * Update profile
     */
    public function updateProfile(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET
                fullname = ?,
                phone = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['fullname'],
            $data['phone'],
            $id
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(
        int $id,
        string $currentPassword,
        string $newPassword
    ): bool {

        $user = $this->findById($id);

        if (!$user) {
            throw new Exception("User not found.");
        }

        if (!password_verify($currentPassword, $user['password'])) {
            throw new Exception("Current password is incorrect.");
        }

        $stmt = $this->pdo->prepare("
            UPDATE users
            SET password = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $id
        ]);
    }
}