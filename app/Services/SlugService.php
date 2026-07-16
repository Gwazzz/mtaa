<?php

namespace App\Services;

use PDO;

class SlugService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Generate a unique slug.
     */
    public function generate(
        string $table,
        string $column,
        string $text,
        ?int $ignoreId = null
    ): string
    {
        $slug = strtolower(trim($text));

        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

        $slug = trim($slug, '-');

        $original = $slug;

        $counter = 2;

        while ($this->exists(
            $table,
            $column,
            $slug,
            $ignoreId
        )) {

            $slug = $original . '-' . $counter;

            $counter++;
        }

        return $slug;
    }

    /**
     * Check if slug already exists.
     */
    private function exists(
        string $table,
        string $column,
        string $slug,
        ?int $ignoreId
    ): bool
    {
        if ($ignoreId) {

            $sql = "
                SELECT COUNT(*)
                FROM {$table}
                WHERE {$column}=?
                AND id<>?
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                $slug,
                $ignoreId
            ]);

        } else {

            $sql = "
                SELECT COUNT(*)
                FROM {$table}
                WHERE {$column}=?
            ";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([$slug]);

        }

        return (bool)$stmt->fetchColumn();
    }
}