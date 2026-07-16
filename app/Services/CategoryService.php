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

    /*
    |--------------------------------------------------------------------------
    | Get All Categories
    |--------------------------------------------------------------------------
    */

    public function getAll(): array
    {
        $sql = "
            SELECT
                c.*,
                COUNT(b.id) AS business_count
            FROM categories c
            LEFT JOIN businesses b
                ON b.category_id = c.id
            GROUP BY c.id
            ORDER BY c.sort_order ASC, c.name ASC
        ";

        return $this->pdo
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Get One Category
    |--------------------------------------------------------------------------
    */

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM categories
            WHERE id=?
        ");

        $stmt->execute([$id]);

        $category = $stmt->fetch(PDO::FETCH_ASSOC);

        return $category ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Generate Slug
    |--------------------------------------------------------------------------
    */

    public function generateSlug(string $name): string
    {
        $slug = strtolower(trim($name));

        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

        return trim($slug, '-');
    }

    /*
    |--------------------------------------------------------------------------
    | Slug Exists
    |--------------------------------------------------------------------------
    */

    public function slugExists(string $slug, ?int $ignore = null): bool
    {
        if ($ignore) {

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM categories
                WHERE slug=?
                AND id!=?
            ");

            $stmt->execute([$slug, $ignore]);

        } else {

            $stmt = $this->pdo->prepare("
                SELECT COUNT(*)
                FROM categories
                WHERE slug=?
            ");

            $stmt->execute([$slug]);
        }

        return (bool)$stmt->fetchColumn();
    }

    /*
    |--------------------------------------------------------------------------
    | Business Count
    |--------------------------------------------------------------------------
    */

    public function businessCount(int $categoryId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM businesses
            WHERE category_id=?
        ");

        $stmt->execute([$categoryId]);

        return (int)$stmt->fetchColumn();
    }
	/*
|--------------------------------------------------------------------------
| Create Category
|--------------------------------------------------------------------------
*/

public function create(array $data): bool
{
    $sql = "
        INSERT INTO categories
        (
            name,
            slug,
            icon,
            image,
            description,
            sort_order,
            status
        )
        VALUES
        (
            :name,
            :slug,
            :icon,
            :image,
            :description,
            :sort_order,
            :status
        )
    ";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $data['name'],
        ':slug' => $data['slug'],
        ':icon' => $data['icon'],
        ':image' => $data['image'] ?? null,
        ':description' => $data['description'],
        ':sort_order' => $data['sort_order'],
        ':status' => $data['status']
    ]);
}
/*
|--------------------------------------------------------------------------
| Update Category
|--------------------------------------------------------------------------
*/

public function update(int $id, array $data): bool
{
    $sql = "
        UPDATE categories
        SET
            name = :name,
            slug = :slug,
            icon = :icon,
            image = :image,
            description = :description,
            sort_order = :sort_order,
            status = :status
        WHERE id = :id
    ";

    $stmt = $this->pdo->prepare($sql);

    return $stmt->execute([
        ':name' => $data['name'],
        ':slug' => $data['slug'],
        ':icon' => $data['icon'],
        ':image' => $data['image'],
        ':description' => $data['description'],
        ':sort_order' => $data['sort_order'],
        ':status' => $data['status'],
        ':id' => $id
    ]);
}
/*
|--------------------------------------------------------------------------
| Delete Category
|--------------------------------------------------------------------------
*/

public function delete(int $id): bool
{
    if ($this->businessCount($id) > 0) {
        return false;
    }

    $stmt = $this->pdo->prepare("
        DELETE FROM categories
        WHERE id = ?
    ");

    return $stmt->execute([$id]);
}
/*
|--------------------------------------------------------------------------
| Featured Categories
|--------------------------------------------------------------------------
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
ORDER BY c.sort_order ASC, c.name ASC
LIMIT :limit
    ");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
/*
|--------------------------------------------------------------------------
| Find Category By Slug
|--------------------------------------------------------------------------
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
}