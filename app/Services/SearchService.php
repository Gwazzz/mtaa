<?php

namespace App\Services;

use PDO;

class SearchService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function search(array $filters): array
    {
        $sql = "
            SELECT
                b.*,
                c.name AS category_name
            FROM businesses b
            LEFT JOIN categories c
                ON c.id = b.category_id
            WHERE b.status = 'approved'
        ";

        $params = [];

        if (!empty($filters['keyword'])) {

            $sql .= "
                AND (
                    b.business_name LIKE ?
                    OR b.description LIKE ?
                    OR c.name LIKE ?
                )
            ";

            $keyword = "%" . $filters['keyword'] . "%";

            $params[] = $keyword;
            $params[] = $keyword;
            $params[] = $keyword;
        }

        if (!empty($filters['county'])) {

            $sql .= " AND b.county = ? ";

            $params[] = $filters['county'];
        }

        if (!empty($filters['city'])) {

            $sql .= " AND b.city = ? ";

            $params[] = $filters['city'];
        }

        if (!empty($filters['category'])) {

            $sql .= " AND b.category_id = ? ";

            $params[] = $filters['category'];
        }

        if (!empty($filters['verified'])) {

            $sql .= " AND b.verified = 1 ";
        }

        if (!empty($filters['featured'])) {

            $sql .= " AND b.featured = 1 ";
        }

        $sql .= "
            ORDER BY
                b.featured DESC,
                b.rating DESC,
                b.views DESC,
                b.business_name ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBusinessesByCategory(int $categoryId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                b.*,
                c.name AS category_name
            FROM businesses b
            INNER JOIN categories c
                ON c.id = b.category_id
            WHERE
                b.category_id = ?
                AND b.status = 'approved'
            ORDER BY
                b.featured DESC,
                b.verified DESC,
                b.rating DESC,
                b.views DESC,
                b.business_name ASC
        ");

        $stmt->execute([$categoryId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategory(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM categories
            WHERE id = ?
            AND status = 'active'
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }
}