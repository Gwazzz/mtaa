<?php

namespace App\Services;

use PDO;

class AdminService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Statistics
    |--------------------------------------------------------------------------
    */

    public function getDashboardStats(): array
    {
        return [

            'businesses' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM businesses")
                ->fetchColumn(),

            'users' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM users")
                ->fetchColumn(),

            'pending' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM businesses WHERE status='pending'")
                ->fetchColumn(),

            'approved' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM businesses WHERE status='approved'")
                ->fetchColumn(),

            'featured' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM businesses WHERE featured=1")
                ->fetchColumn(),

            'verified' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM businesses WHERE verified=1")
                ->fetchColumn(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Pending Businesses
    |--------------------------------------------------------------------------
    */

    

    /*
    |--------------------------------------------------------------------------
    | Single Business
    |--------------------------------------------------------------------------
    */

    public function getBusiness(int $id): ?array
    {
        $sql = "
            SELECT
                b.*,
                u.fullname AS owner_name,
                u.email AS owner_email,
                c.name AS category_name
            FROM businesses b
            INNER JOIN users u
                ON b.owner_id=u.id
            INNER JOIN categories c
                ON b.category_id=c.id
            WHERE b.id=?
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$id]);

        $business = $stmt->fetch(PDO::FETCH_ASSOC);

        return $business ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Approve
    |--------------------------------------------------------------------------
    */

    public function approveBusiness(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE businesses
            SET status='approved'
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reject
    |--------------------------------------------------------------------------
    */

    public function rejectBusiness(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE businesses
            SET status='rejected'
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Suspend
    |--------------------------------------------------------------------------
    */

    public function suspendBusiness(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE businesses
            SET status='suspended'
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Feature
    |--------------------------------------------------------------------------
    */

    public function featureBusiness(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE businesses
            SET featured=1
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Verify
    |--------------------------------------------------------------------------
    */
public function getBusinessesByStatus(string $status): array
{
    $allowed = [
        'pending',
        'approved',
        'rejected',
        'suspended'
    ];

    if (!in_array($status, $allowed, true)) {
        return [];
    }

    $sql = "
        SELECT
            b.id,
            b.business_name,
            b.logo,
            b.city,
            b.county,
            b.created_at,
            b.status,
            b.featured,
            b.verified,
            u.fullname AS owner_name,
            c.name AS category_name
        FROM businesses b
        INNER JOIN users u
            ON b.owner_id = u.id
        INNER JOIN categories c
            ON b.category_id = c.id
        WHERE b.status = ?
        ORDER BY b.created_at DESC
    ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$status]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getPendingCount(): int
{
    return (int)$this->pdo
        ->query("SELECT COUNT(*) FROM businesses WHERE status='pending'")
        ->fetchColumn();
}
    public function verifyBusiness(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE businesses
            SET verified=1
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }
}