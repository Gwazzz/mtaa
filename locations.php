<?php

require_once 'includes/bootstrap.php';
require_once 'app/Services/BusinessService.php';

use App\Services\BusinessService;

$pageTitle = 'Browse Locations';

$businessService = new BusinessService($pdo);
$locations = $businessService->getLocations();

include 'includes/header.php';

?>

<div class="container py-5">

    <div class="text-center mb-5">

        <h1 class="fw-bold">Browse by Location</h1>

        <p class="text-muted">
            Find businesses across Kenya.
        </p>

    </div>

    <div class="row">

        <?php

        $currentCounty = '';

        foreach ($locations as $location):

            if ($currentCounty !== $location['county']):

                // Close previous county card
                if ($currentCounty !== ''):
        ?>

                    </div>
                </div>
            </div>

        <?php
                endif;

                $currentCounty = $location['county'];
        ?>

            <div class="col-lg-6 mb-4">

                <div class="card shadow-sm h-100">

                    <div class="card-header bg-success text-white">

                        <h4 class="mb-0">

                            <?= e($currentCounty) ?>

                        </h4>

                    </div>

                    <div class="list-group list-group-flush">

        <?php endif; ?>

        <a
            href="<?= BASE_URL ?>/search.php?county=<?= urlencode($location['county']) ?>&city=<?= urlencode($location['city']) ?>"
            class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">

            <span>

                <?= e($location['city']) ?>

            </span>

            <span class="badge bg-primary rounded-pill">

                <?= (int)$location['total'] ?>

            </span>

        </a>

        <?php endforeach; ?>

        <?php if ($currentCounty !== ''): ?>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>