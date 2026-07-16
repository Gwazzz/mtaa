<?php

namespace App\Services;

use PDO;
use Exception;
class BusinessService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Create a complete business
     */
	 
	 public function getLocations(): array
{
    $stmt = $this->pdo->query("
        SELECT
    county,
    city,
    COUNT(*) AS total
FROM businesses
WHERE status = 'approved'
    AND county IS NOT NULL
    AND county <> ''
    AND city IS NOT NULL
    AND city <> ''
GROUP BY county, city
ORDER BY county ASC, city ASC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
	 public function search(
    string $keyword = '',
    int $category = 0,
    string $county = ''
): array
{
    $sql = "
        SELECT *
        FROM businesses
        WHERE status='approved'
    ";

    $params = [];

    if ($keyword !== '') {
        $sql .= " AND business_name LIKE ?";
        $params[] = "%{$keyword}%";
    }

    if ($category > 0) {
        $sql .= " AND category_id = ?";
        $params[] = $category;
    }

    if ($county !== '') {
        $sql .= " AND county = ?";
        $params[] = $county;
    }

    $sql .= "
        ORDER BY
            featured DESC,
            verified DESC,
            rating DESC,
            business_name ASC
    ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getPaginated(
    int $page = 1,
    int $perPage = 20,
    string $search = '',
    int $category = 0,
    string $county = '',
    string $status = ''
): array
{
    $offset = ($page - 1) * $perPage;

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

    if ($search !== '') {
        $sql .= " AND (
            b.business_name LIKE ?
            OR u.fullname LIKE ?
            OR b.city LIKE ?
        )";

        $like = "%{$search}%";

        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    if ($category > 0) {
        $sql .= " AND b.category_id=?";
        $params[] = $category;
    }

    if ($county !== '') {
        $sql .= " AND b.county=?";
        $params[] = $county;
    }

    if ($status !== '') {
        $sql .= " AND b.status=?";
        $params[] = $status;
    }

    $sql .= "
    ORDER BY b.created_at DESC
    LIMIT :offset, :perPage
";

$stmt = $this->pdo->prepare($sql);

foreach ($params as $index => $value) {
    $stmt->bindValue($index + 1, $value);
}

$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);

$stmt->execute();

return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function countBusinesses(
    string $search = '',
    int $category = 0,
    string $county = '',
    string $status = ''
): int
{
    $sql = "
        SELECT COUNT(*)
        FROM businesses
        WHERE 1=1
    ";

    $params = [];

    if ($search !== '') {
        $sql .= " AND business_name LIKE ?";
        $params[] = "%{$search}%";
    }

    if ($category > 0) {
        $sql .= " AND category_id=?";
        $params[] = $category;
    }

    if ($county !== '') {
        $sql .= " AND county=?";
        $params[] = $county;
    }

    if ($status !== '') {
        $sql .= " AND status=?";
        $params[] = $status;
    }

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute($params);

    return (int)$stmt->fetchColumn();
}
	 public function incrementViews(int $id): void
{
    $stmt = $this->pdo->prepare("
        UPDATE businesses
        SET views = views + 1
        WHERE id = ?
    ");

    $stmt->execute([$id]);
}
	public function findBySlug(string $slug): ?array
{
    $stmt = $this->pdo->prepare("
        SELECT
            b.*,
            c.name AS category_name,
            u.fullname AS owner_name
        FROM businesses b

        LEFT JOIN categories c
            ON c.id = b.category_id

        LEFT JOIN users u
            ON u.id = b.owner_id

        WHERE b.slug = ?
        LIMIT 1
    ");

    $stmt->execute([$slug]);

    $business = $stmt->fetch(PDO::FETCH_ASSOC);

    return $business ?: null;
}
	
    public function create(array $data): int
    {
        $this->pdo->beginTransaction();

        try {

            // Insert business
            $businessId = $this->insertBusiness($data);

            // Opening hours
            if (!empty($data['hours'])) {
                $this->saveHours($businessId, $data['hours']);
            }

            // Services
            if (!empty($data['services'])) {
                $this->saveServices($businessId, $data['services']);
            }

            // Payment methods
            if (!empty($data['payments'])) {
                $this->savePayments($businessId, $data['payments']);
            }

            // Amenities
            if (!empty($data['amenities'])) {
                $this->saveAmenities($businessId, $data['amenities']);
            }

            // Gallery
            if (!empty($data['gallery'])) {
                $this->saveGallery($businessId, $data['gallery']);
            }

            // Analytics
            $this->createAnalytics($businessId);

            $this->pdo->commit();

            return $businessId;

        } catch (Exception $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }
	private function insertBusiness(array $data): int
{
    $sql = "
    INSERT INTO businesses
    (
        owner_id,
        category_id,
        business_name,
        slug,
        description,
        logo,
        cover_image,
        phone,
        whatsapp,
        email,
        website,
        address,
        city,
        county,
        area,
        latitude,
        longitude,
        rating,
        views,
        verified,
        featured,
        status
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,
        ?,0,0,0,0,'pending'
    )
    ";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        $data['owner_id'],
        $data['category_id'],
        $data['business_name'],
        $data['slug'],
        $data['description'],
        $data['logo'],
        $data['cover_image'],
        $data['phone'],
        $data['whatsapp'],
        $data['email'],
        $data['website'],
        $data['address'],
        $data['city'],
        $data['county'],
        $data['area'],
        $data['latitude'],
        $data['longitude']
    ]);

return (int) $this->pdo->lastInsertId();
}
public function getByCategory(int $categoryId): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            b.*,
            c.name AS category_name
        FROM businesses b
        JOIN categories c
            ON c.id = b.category_id
        WHERE
            b.category_id = ?
            AND b.status = 'approved'
        ORDER BY
            b.featured DESC,
            b.verified DESC,
            b.business_name ASC
    ");

    $stmt->execute([$categoryId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
private function saveHours(int $businessId, array $hours): void
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_hours
        (
            business_id,
            day,
            opens,
            closes,
            closed
        )
        VALUES
        (
            ?, ?, ?, ?, ?
        )
    ");

    foreach ($hours as $day => $info) {

        $stmt->execute([
            $businessId,
            $day,
            $info['opens'] ?? null,
            $info['closes'] ?? null,
            isset($info['open']) ? 0 : 1
        ]);
    }
}

private function saveServices(int $businessId, array $services): void
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_services
        (
            business_id,
            service_name,
            description,
            price
        )
        VALUES
        (
            ?, ?, ?, ?
        )
    ");

    foreach ($services as $service) {

        if (empty(trim($service['name'] ?? ''))) {
            continue;
        }

        $stmt->execute([
            $businessId,
            trim($service['name']),
            trim($service['description'] ?? ''),
            $service['price'] !== '' ? $service['price'] : null
        ]);
    }
}

private function savePayments(int $businessId, array $payments): void
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_payment_methods
        (
            business_id,
            payment_method
        )
        VALUES
        (
            ?, ?
        )
    ");

    foreach ($payments as $payment) {

        if (trim($payment) === '') {
            continue;
        }

        $stmt->execute([

            $businessId,

            trim($payment)

        ]);
    }
}

private function saveAmenities(int $businessId, array $amenities): void
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_amenities
        (
            business_id,
            amenity
        )
        VALUES
        (
            ?, ?
        )
    ");

    foreach ($amenities as $amenity) {

        if (trim($amenity) === '') {
            continue;
        }

        $stmt->execute([

            $businessId,

            trim($amenity)

        ]);
    }
}

private function saveGallery(int $businessId, array $gallery): void
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_gallery
        (
            business_id,
            image
        )
        VALUES
        (
            ?, ?
        )
    ");

    foreach ($gallery as $image) {

        if (trim($image) === '') {
            continue;
        }

        $stmt->execute([

            $businessId,

            trim($image)

        ]);
    }
}

private function createAnalytics($id)
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_analytics (business_id)
        VALUES (?)
    ");

    $stmt->execute([$id]);
}
public function findById(int $id): ?array
{
    $stmt = $this->pdo->prepare("
        SELECT
            b.*,
            c.name AS category_name,
            u.fullname,
            u.email AS owner_email,
            u.phone AS owner_phone
        FROM businesses b

        LEFT JOIN categories c
            ON c.id=b.category_id

        LEFT JOIN users u
            ON u.id=b.owner_id

        WHERE b.id=?

        LIMIT 1
    ");

    $stmt->execute([$id]);

    $business = $stmt->fetch(PDO::FETCH_ASSOC);

    return $business ?: null;
}
public function getHours(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM business_hours
        WHERE business_id=?
        ORDER BY id
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getServices(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM business_services
        WHERE business_id=?
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getGallery(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM business_gallery
        WHERE business_id=?
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getAmenities(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT a.*
        FROM amenities a

        INNER JOIN business_amenities ba

        ON ba.amenity_id=a.id

        WHERE ba.business_id=?
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getPayments(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT p.*
        FROM payment_methods p

        INNER JOIN business_payments bp

        ON bp.payment_id=p.id

        WHERE bp.business_id=?
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getReviews(int $businessId): array
{
    $stmt = $this->pdo->prepare("
        SELECT
            r.*,
            u.fullname
        FROM reviews r

        INNER JOIN users u

        ON u.id=r.user_id

        WHERE business_id=?

        ORDER BY created_at DESC
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getAnalytics(int $businessId): ?array
{
    $stmt = $this->pdo->prepare("
        SELECT *
        FROM business_analytics
        WHERE business_id=?
        LIMIT 1
    ");

    $stmt->execute([$businessId]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function getAll(): array
{
    $stmt = $this->pdo->query("
        SELECT
            b.*,
            c.name AS category_name
        FROM businesses b
        LEFT JOIN categories c
            ON b.category_id = c.id
        ORDER BY b.id DESC
    ");

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}