public function getBusinesses(array $filters = []): array
{
    $sql = "
        SELECT
            b.*,
            c.name AS category_name,
            u.fullname AS owner_name
        FROM businesses b
        LEFT JOIN categories c
            ON c.id = b.category_id
        LEFT JOIN users u
            ON u.id = b.owner_id
        WHERE 1=1
    ";

    $params = [];

    if (!empty($filters['status'])) {
        $sql .= " AND b.status = ?";
        $params[] = $filters['status'];
    }

    if (!empty($filters['category'])) {
        $sql .= " AND b.category_id = ?";
        $params[] = $filters['category'];
    }

    if (!empty($filters['county'])) {
        $sql .= " AND b.county = ?";
        $params[] = $filters['county'];
    }

    if (!empty($filters['keyword'])) {

        $sql .= "
            AND
            (
                b.business_name LIKE ?
                OR u.fullname LIKE ?
            )
        ";

        $keyword = "%{$filters['keyword']}%";

        $params[] = $keyword;
        $params[] = $keyword;
    }

    $sql .= "
        ORDER BY
            b.created_at DESC
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function approveBusiness(int $id): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE businesses
        SET status='approved'
        WHERE id=?
    ");

    return $stmt->execute([$id]);
}
public function rejectBusiness(int $id): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE businesses
        SET status='rejected'
        WHERE id=?
    ");

    return $stmt->execute([$id]);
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
public function featureBusiness(int $id): bool
{
    $stmt = $this->pdo->prepare("
        UPDATE businesses
        SET featured=1
        WHERE id=?
    ");

    return $stmt->execute([$id]);
}
public function deleteBusiness(int $id): bool
{
    $stmt = $this->pdo->prepare("
        DELETE FROM businesses
        WHERE id=?
    ");

    return $stmt->execute([$id]);
}