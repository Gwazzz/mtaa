<?php

namespace App\Services;

use PDO;

class DashboardService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Dashboard statistics
     */
    public function getStats(int $ownerId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                COUNT(*) AS businesses,
                COALESCE(SUM(views),0) AS total_views,
                COALESCE(AVG(rating),0) AS average_rating
            FROM businesses
            WHERE owner_id = ?
        ");

        $stmt->execute([$ownerId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Latest businesses
     */
    public function getRecentBusinesses(
        int $ownerId,
        int $limit = 5
    ): array
    {
        $stmt = $this->pdo->prepare("
            SELECT *
            FROM businesses
            WHERE owner_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");

        $stmt->bindValue(1, $ownerId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}