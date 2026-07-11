<?php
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

private function saveHours($id, array $hours)
{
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

private function savePayments($id, array $payments)
{
}

private function saveAmenities($id, array $amenities)
{
}

private function saveGallery($id, array $gallery)
{
}

private function createAnalytics($id)
{
    $stmt = $this->pdo->prepare("
        INSERT INTO business_analytics (business_id)
        VALUES (?)
    ");

    $stmt->execute([$id]);
}
}