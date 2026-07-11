<?php

namespace App\Services;

use PDO;

class CategoryService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all active categories
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM categories
            WHERE status = 'active'
            ORDER BY
                CASE
                    WHEN sort_order = 0 THEN 9999
                    ELSE sort_order
                END,
                name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get categories for the homepage
     */
    public function getFeatured(int $limit = 8): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            c.*,
            COUNT(b.id) AS business_count
        FROM categories c
        LEFT JOIN businesses b
            ON b.category_id = c.id
            AND b.status = 'approved'
        WHERE c.status = 'active'
        GROUP BY c.id
        ORDER BY
            CASE
                WHEN c.sort_order = 0 THEN 9999
                ELSE c.sort_order
            END,
            c.name ASC
        LIMIT ?
    ");

    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    /**
     * Find category by ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM categories
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }

    /**
     * Find category by slug
     */
    public function findBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM categories
            WHERE slug = ?
            LIMIT 1
        ");

        $stmt->execute([$slug]);

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }

    /**
     * Count approved businesses in a category
     */
    public function getBusinessCount(int $categoryId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM businesses
            WHERE
                category_id = ?
                AND status = 'approved'
        ");

        $stmt->execute([$categoryId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Get all categories with business counts
     */
    public function getAllWithCounts(): array
    {
        $stmt = $this->pdo->query("
            SELECT
                c.*,
                COUNT(b.id) AS business_count
            FROM categories c
            LEFT JOIN businesses b
                ON b.category_id = c.id
                AND b.status = 'approved'
            WHERE c.status = 'active'
            GROUP BY c.id
            ORDER BY
                CASE
                    WHEN c.sort_order = 0 THEN 9999
                    ELSE c.sort_order
                END,
                c.name ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}