<div class="card shadow-sm mb-4">

    <div class="card-header bg-primary text-white">

        <strong>Contact Business</strong>

    </div>

    <div class="card-body">

        <?php if (!empty($business['phone'])): ?>

            <a href="tel:<?= e($business['phone']) ?>"
               class="btn btn-success w-100 mb-2">

                📞 Call Now

            </a>

        <?php endif; ?>

        <?php if (!empty($business['whatsapp'])): ?>

            <a
                href="https://wa.me/<?= preg_replace('/\D/', '', $business['whatsapp']) ?>"
                target="_blank"
                class="btn btn-success w-100 mb-2">

                💬 WhatsApp

            </a>

        <?php endif; ?>

        <?php if (!empty($business['website'])): ?>

            <a
                href="<?= e($business['website']) ?>"
                target="_blank"
                class="btn btn-primary w-100 mb-2">

                🌍 Visit Website

            </a>

        <?php endif; ?>

        <?php if (!empty($business['email'])): ?>

            <a
                href="mailto:<?= e($business['email']) ?>"
                class="btn btn-outline-secondary w-100 mb-2">

                ✉ Send Email

            </a>

        <?php endif; ?>

        <?php if (!empty($business['latitude']) && !empty($business['longitude'])): ?>

            <a
                href="https://www.google.com/maps/dir/?api=1&destination=<?= $business['latitude'] ?>,<?= $business['longitude'] ?>"
                target="_blank"
                class="btn btn-warning w-100">

                🗺 Get Directions

            </a>

        <?php endif; ?>

    </div>

</div>

<div class="card shadow-sm mb-4">

    <div class="card-header">

        <strong>Business Information</strong>

    </div>

    <div class="card-body">

        <p>

            ⭐ <?= number_format((float)$business['rating'],1) ?>

        </p>

        <p>

            👁 <?= number_format((int)$business['views']) ?>

            Views

        </p>

        <?php if (!empty($business['verified'])): ?>

            <p class="text-success">

                ✓ Verified Business

            </p>

        <?php endif; ?>

        <p>

            📍

            <?= e($business['city']) ?>

            <?php if (!empty($business['county'])): ?>

                , <?= e($business['county']) ?>

            <?php endif; ?>

        </p>

    </div>

</div>

<div class="card shadow-sm">

    <div class="card-header">

        <strong>Share</strong>

    </div>

    <div class="card-body">

        <button
            class="btn btn-outline-primary w-100 mb-2"
            onclick="navigator.clipboard.writeText(window.location.href)">

            🔗 Copy Link

        </button>

        <a
            href="https://wa.me/?text=<?= urlencode($business['business_name']) ?>%20<?= urlencode((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>"
            target="_blank"
            class="btn btn-success w-100">

            💬 Share on WhatsApp

        </a>

    </div>

</div>