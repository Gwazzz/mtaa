<?php if (!empty($business['latitude']) && !empty($business['longitude'])): ?>

<div class="card shadow-sm business-section">

    <div class="card-header">

        <span class="section-title">

            Location

        </span>

    </div>

    <div class="card-body">

        <iframe
            width="100%"
            height="400"
            style="border:0;"
            loading="lazy"
            allowfullscreen
            src="https://maps.google.com/maps?q=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>&z=15&output=embed">
        </iframe>

        <a
            href="https://www.google.com/maps/dir/?api=1&destination=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>"
            target="_blank"
            class="btn btn-success mt-3">

            <i class="bi bi-sign-turn-right-fill"></i>

            Get Directions

        </a>

    </div>

</div>

<?php endif; ?>