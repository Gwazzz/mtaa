<?php

namespace App\Core;

use PDO;

abstract class BaseService
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Return one row.
     */
    protected function first(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    /**
     * Return multiple rows.
     */
    protected function all(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Return a single value.
     */
    protected function value(string $sql, array $params = [])
    {
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return $stmt->fetchColumn();
    }

    /**
     * Execute INSERT/UPDATE/DELETE.
     */
    protected function execute(string $sql, array $params = []): bool
    {
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Last inserted ID.
     */
    protected function lastInsertId(): int
    {
        return (int)$this->pdo->lastInsertId();
    }

    /**
     * Begin transaction.
     */
    protected function begin(): void
    {
        $this->pdo->beginTransaction();
    }

    /**
     * Commit transaction.
     */
    protected function commit(): void
    {
        $this->pdo->commit();
    }

    /**
     * Roll back transaction.
     */
    protected function rollback(): void
    {
        if ($this->pdo->inTransaction()) {
            $this->pdo->rollBack();
        }
    }
}