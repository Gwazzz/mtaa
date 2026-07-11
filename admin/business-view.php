$business = $businessService->findById($id);

$hours = $businessService->getHours($id);

$services = $businessService->getServices($id);

$gallery = $businessService->getGallery($id);

$payments = $businessService->getPayments($id);

$amenities = $businessService->getAmenities($id);

$reviews = $businessService->getReviews($id);

$analytics = $businessService->getAnalytics($id);