<?php

namespace App\Services;

use PDO;

class StatisticsService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL COUNTS
    |--------------------------------------------------------------------------
    */

    public function totalBusinesses(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM businesses")
            ->fetchColumn();
    }

    public function totalUsers(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users")
            ->fetchColumn();
    }

    public function totalCategories(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM categories")
            ->fetchColumn();
    }

    public function pendingBusinesses(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM businesses WHERE status='pending'")
            ->fetchColumn();
    }

    public function approvedBusinesses(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM businesses WHERE status='approved'")
            ->fetchColumn();
    }

    public function featuredBusinesses(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM businesses WHERE featured=1")
            ->fetchColumn();
    }

    public function verifiedBusinesses(): int
    {
        return (int)$this->pdo
            ->query("SELECT COUNT(*) FROM businesses WHERE verified=1")
            ->fetchColumn();
    }

    /*
    |--------------------------------------------------------------------------
    | OWNER STATISTICS
    |--------------------------------------------------------------------------
    */

    public function ownerBusinesses(int $ownerId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*)
            FROM businesses
            WHERE owner_id=?
        ");

        $stmt->execute([$ownerId]);

        return (int)$stmt->fetchColumn();
    }

    public function ownerViews(int $ownerId): int
    {
        $stmt = $this->pdo->prepare("
            SELECT SUM(views)
            FROM businesses
            WHERE owner_id=?
        ");

        $stmt->execute([$ownerId]);

        return (int)$stmt->fetchColumn();
    }

    /*
    |--------------------------------------------------------------------------
    | RECENT BUSINESSES
    |--------------------------------------------------------------------------
    */

    public function recentBusinesses(int $limit = 10): array
    {
        $stmt = $this->pdo->query("
            SELECT
                id,
                business_name,
                county,
                status,
                created_at
            FROM businesses
            ORDER BY created_at DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | MOST VIEWED BUSINESSES
    |--------------------------------------------------------------------------
    */

    public function topViewedBusinesses(int $limit = 10): array
    {
        $stmt = $this->pdo->query("
            SELECT
                business_name,
                views
            FROM businesses
            ORDER BY views DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | LATEST USERS
    |--------------------------------------------------------------------------
    */

    public function latestUsers(int $limit = 10): array
    {
        $stmt = $this->pdo->query("
            SELECT
                fullname,
                email,
                role,
                created_at
            FROM users
            ORDER BY created_at DESC
            LIMIT {$limit}
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | MONTHLY REGISTRATIONS
    |--------------------------------------------------------------------------
    */

    public function monthlyBusinessRegistrations(): array
    {
        $stmt = $this->pdo->query("
            SELECT

                MONTH(created_at) AS month,

                COUNT(*) AS total

            FROM businesses

            GROUP BY MONTH(created_at)

            ORDER BY MONTH(created_at)
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | CATEGORY DISTRIBUTION
    |--------------------------------------------------------------------------
    */

    public function categoryDistribution(): array
    {
        $stmt = $this->pdo->query("
            SELECT

                c.name,

                COUNT(b.id) AS total

            FROM categories c

            LEFT JOIN businesses b

                ON b.category_id=c.id

            GROUP BY c.id

            ORDER BY total DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | ADMIN DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function dashboard(): array
    {
        return [

            'businesses' => $this->totalBusinesses(),

            'pending' => $this->pendingBusinesses(),

            'approved' => $this->approvedBusinesses(),

            'featured' => $this->featuredBusinesses(),

            'verified' => $this->verifiedBusinesses(),

            'categories' => $this->totalCategories(),

            'users' => $this->totalUsers()

        ];
    }
}