<?php

namespace App\Services;

use PDO;

class UserService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /*
    |--------------------------------------------------------------------------
    | Get Paginated Users
    |--------------------------------------------------------------------------
    */

    public function getPaginated(
        int $page = 1,
        int $perPage = 20,
        string $search = ''
    ): array
    {
        $offset = ($page - 1) * $perPage;

        $sql = "
            SELECT *
            FROM users
            WHERE 1=1
        ";

        $params = [];

        if ($search !== '') {

            $sql .= "
                AND (
                    fullname LIKE ?
                    OR email LIKE ?
                    OR phone LIKE ?
                )
            ";

            $like = "%{$search}%";

            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= "
            ORDER BY created_at DESC
            LIMIT :offset,:perPage
        ";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $i => $value) {
            $stmt->bindValue($i + 1, $value);
        }

        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Count Users
    |--------------------------------------------------------------------------
    */

    public function count(string $search = ''): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM users
            WHERE 1=1
        ";

        $params = [];

        if ($search !== '') {

            $sql .= "
                AND (
                    fullname LIKE ?
                    OR email LIKE ?
                    OR phone LIKE ?
                )
            ";

            $like = "%{$search}%";

            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute($params);

        return (int)$stmt->fetchColumn();
    }

    /*
    |--------------------------------------------------------------------------
    | Find User
    |--------------------------------------------------------------------------
    */

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM users
            WHERE id=?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    /*
    |--------------------------------------------------------------------------
    | Suspend
    |--------------------------------------------------------------------------
    */

    public function suspend(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET status='inactive'
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Activate
    |--------------------------------------------------------------------------
    */

    public function activate(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET status='active'
            WHERE id=?
        ");

        return $stmt->execute([$id]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update
    |--------------------------------------------------------------------------
    */

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE users
            SET
                fullname=?,
                email=?,
                phone=?,
                role=?,
                status=?
            WHERE id=?
        ");

        return $stmt->execute([
            $data['fullname'],
            $data['email'],
            $data['phone'],
            $data['role'],
            $data['status'],
            $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Stats
    |--------------------------------------------------------------------------
    */

    public function stats(): array
    {
        return [

            'total' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM users")
                ->fetchColumn(),

            'owners' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM users WHERE role='owner'")
                ->fetchColumn(),

            'admins' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM users WHERE role='admin'")
                ->fetchColumn(),

            'inactive' => (int)$this->pdo
                ->query("SELECT COUNT(*) FROM users WHERE status='inactive'")
                ->fetchColumn()

        ];
    }
	public function getBusinesses(int $userId): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            id,
            business_name,
            status,
            created_at
        FROM businesses
        WHERE owner_id = ?
        ORDER BY created_at DESC
    ");

    $stmt->execute([$userId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}