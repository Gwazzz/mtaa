<?php

namespace App\Services;

use PDO;

class GalleryService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | Get all images for a business
    |--------------------------------------------------------------------------
    */

    public function all(int $businessId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM business_gallery
            WHERE business_id = ?
            ORDER BY id DESC
        ");

        $stmt->execute([$businessId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Find one image
    |--------------------------------------------------------------------------
    */

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM business_gallery
            WHERE id=?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $image = $stmt->fetch(PDO::FETCH_ASSOC);

        return $image ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Add Image
    |--------------------------------------------------------------------------
    */

    public function create(
        int $businessId,
        string $filename,
        string $caption = ''
    ): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO business_gallery
            (
                business_id,
                image,
                caption
            )
            VALUES
            (
                ?, ?, ?
            )
        ");

        return $stmt->execute([
            $businessId,
            $filename,
            $caption
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Caption
    |--------------------------------------------------------------------------
    */

    public function updateCaption(
        int $id,
        string $caption
    ): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE business_gallery
            SET caption=?
            WHERE id=?
        ");

        return $stmt->execute([
            $caption,
            $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Image Record
    |--------------------------------------------------------------------------
    */

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            DELETE
            FROM business_gallery
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Count Images
    |--------------------------------------------------------------------------
    */

    public function count(int $businessId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM business_gallery
            WHERE business_id=?
        ");

        $stmt->execute([$businessId]);

        return (int)$stmt->fetchColumn();
    }

    /*
    |--------------------------------------------------------------------------
    | Latest Images
    |--------------------------------------------------------------------------
    */

    public function latest(
        int $limit = 20
    ): array
    {
        $stmt = $this->pdo->query("
            SELECT *
            FROM business_gallery
            ORDER BY id DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Delete All Business Images
    |--------------------------------------------------------------------------
    */

    public function deleteBusinessImages(
        int $businessId
    ): bool
    {
        $stmt = $this->pdo->prepare("
            DELETE
            FROM business_gallery
            WHERE business_id=?
        ");

        return $stmt->execute([$businessId]);
    }
}