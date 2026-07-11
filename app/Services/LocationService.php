<?php

namespace App\Services;

use PDO;

class LocationService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | Counties
    |--------------------------------------------------------------------------
    */

    public function counties(): array
    {
        $stmt = $this->pdo->query("
            SELECT DISTINCT county
            FROM businesses
            WHERE county IS NOT NULL
            AND county <> ''
            ORDER BY county
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /*
    |--------------------------------------------------------------------------
    | Towns by County
    |--------------------------------------------------------------------------
    */

    public function towns(?string $county = null): array
    {
        if ($county) {

            $stmt = $this->pdo->prepare("
                SELECT DISTINCT city
                FROM businesses
                WHERE county=?
                ORDER BY city
            ");

            $stmt->execute([$county]);

        } else {

            $stmt = $this->pdo->query("
                SELECT DISTINCT city
                FROM businesses
                ORDER BY city
            ");

        }

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /*
    |--------------------------------------------------------------------------
    | Areas
    |--------------------------------------------------------------------------
    */

    public function areas(?string $city = null): array
    {
        if ($city) {

            $stmt = $this->pdo->prepare("
                SELECT DISTINCT area
                FROM businesses
                WHERE city=?
                ORDER BY area
            ");

            $stmt->execute([$city]);

        } else {

            $stmt = $this->pdo->query("
                SELECT DISTINCT area
                FROM businesses
                ORDER BY area
            ");

        }

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /*
    |--------------------------------------------------------------------------
    | Business Coordinates
    |--------------------------------------------------------------------------
    */

    public function coordinates(int $businessId): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                latitude,
                longitude
            FROM businesses
            WHERE id=?
        ");

        $stmt->execute([$businessId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Businesses With Coordinates
    |--------------------------------------------------------------------------
    */

    public function mapBusinesses(): array
    {
        $stmt = $this->pdo->query("
            SELECT

                id,
                business_name,
                slug,
                latitude,
                longitude,
                county,
                city

            FROM businesses

            WHERE status='approved'

            AND latitude IS NOT NULL

            AND longitude IS NOT NULL
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Nearby Businesses
    |--------------------------------------------------------------------------
    */

    public function nearby(
        float $latitude,
        float $longitude,
        float $distanceKm = 10
    ): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                *,
                (
                    6371 *
                    acos(
                        cos(radians(?))
                        *
                        cos(radians(latitude))
                        *
                        cos(
                            radians(longitude)
                            -
                            radians(?)
                        )
                        +
                        sin(radians(?))
                        *
                        sin(radians(latitude))
                    )
                ) AS distance

            FROM businesses

            WHERE status='approved'

            HAVING distance <= ?

            ORDER BY distance
        ");

        $stmt->execute([
            $latitude,
            $longitude,
            $latitude,
            $distanceKm
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Count Businesses Per County
    |--------------------------------------------------------------------------
    */

    public function countyStatistics(): array
    {
        $stmt = $this->pdo->query("
            SELECT

                county,

                COUNT(*) AS total

            FROM businesses

            WHERE status='approved'

            GROUP BY county

            ORDER BY total DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}