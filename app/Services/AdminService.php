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
/*
|--------------------------------------------------------------------------
| Users
|--------------------------------------------------------------------------
*/

public function getUsers(
    int $limit = 20,
    int $offset = 0
): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            u.*,
            COUNT(b.id) AS businesses
        FROM users u
        LEFT JOIN businesses b
            ON b.owner_id = u.id
        GROUP BY u.id
        ORDER BY u.created_at DESC
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(
        ':limit',
        $limit,
        PDO::PARAM_INT
    );

    $stmt->bindValue(
        ':offset',
        $offset,
        PDO::PARAM_INT
    );

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getUserCount(): int
{
    return (int)$this->pdo
        ->query("SELECT COUNT(*) FROM users")
        ->fetchColumn();
}
public function getUserStats(): array
{
    return [

        'total' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users")
            ->fetchColumn(),

        'admins' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE role='admin'")
            ->fetchColumn(),

        'owners' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE role='owner'")
            ->fetchColumn(),

        'users' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE role='user'")
            ->fetchColumn(),

        'active' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE status='active'")
            ->fetchColumn(),

        'inactive' => (int)$this->pdo
            ->query("SELECT COUNT(*) FROM users WHERE status='inactive'")
            ->fetchColumn(),

    ];
}

public function getUser(int $id): ?array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM users
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

public function updateUserRole(int $id, string $role): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE users
        SET role = ?
        WHERE id = ?
    ");

    return $stmt->execute([$role, $id]);
}

public function suspendUser(int $id): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE users
        SET status = 'inactive'
        WHERE id = ?
    ");

    return $stmt->execute([$id]);
}

public function activateUser(int $id): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE users
        SET status = 'active'
        WHERE id = ?
    ");

    return $stmt->execute([$id]);
}
public function updateUser(array $data): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE users
        SET
            fullname = ?,
            phone = ?,
            role = ?,
            status = ?
        WHERE id = ?
    ");

    return $stmt->execute([
        $data['fullname'],
        $data['phone'],
        $data['role'],
        $data['status'],
        $data['id']
    ]);
}
public function deleteUser(int $id): bool
{
    $stmt = $this->pdo->prepare("
        SELECT COUNT(*)
        FROM businesses
        WHERE owner_id = ?
    ");

    $stmt->execute([$id]);

    if ((int)$stmt->fetchColumn() > 0) {
        return false;
    }

    $stmt = $this->pdo->prepare("
        DELETE
        FROM users
        WHERE id = ?
    ");

    return $stmt->execute([$id]);
}
public function getDashboardData(): array
{
    return [

        'stats' => $this->getDashboardStats(),

        'recentBusinesses' => $this->getRecentBusinesses(),

        'recentUsers' => $this->getRecentUsers()

    ];
}
public function getRecentBusinesses(int $limit = 5): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            b.*,
            c.name AS category_name,
            u.fullname
        FROM businesses b
        LEFT JOIN categories c
            ON c.id = b.category_id
        LEFT JOIN users u
            ON u.id = b.owner_id
        ORDER BY b.created_at DESC
        LIMIT ?
    ");

    $stmt->bindValue(1, $limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getRecentUsers(int $limit = 5): array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM users
        ORDER BY created_at DESC
        LIMIT ?
    ");

    $stmt->bindValue(1, $limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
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
            b.*,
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