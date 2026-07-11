<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$stmt = $pdo->query("
    SELECT id, name
    FROM categories
    WHERE status='active'
    ORDER BY name
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


$pageTitle = 'Register Your Business';

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="wizard-container">

        <div class="wizard-header">

            <h1 class="mb-2">Register Your Business</h1>

            <p class="text-muted">
                Join thousands of businesses reaching customers across Kenya.
            </p>

        </div>

        <!-- Progress -->

        <div class="progress mb-5" style="height:10px;">

            <div
                id="progressBar"
                class="progress-bar bg-success"
                role="progressbar"
                style="width:16.66%">

            </div>

        </div>

        <form

id="businessWizard"
method="POST"

action="<?= BASE_URL ?>/owner/save-business.php"

enctype="multipart/form-data">


            <!-- STEP 1 -->

            <section class="wizard-step active">

    <h3 class="mb-4">Step 1 of 6</h3>

    <h4 class="mb-4">Business Information</h4>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label">Business Name *</label>
<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">
            <input
                type="text"
                class="form-control"
                name="business_name"
                required>
        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">Category *</label>

            <select
                class="form-select"
                name="category_id"
                required>

                <option value="">Choose Category</option>

                <?php foreach($categories as $category): ?>

                    <option value="<?= $category['id']; ?>">

                        <?= e($category['name']); ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">

                County *

            </label>

            <select
                class="form-select"
                name="county"
                required>

                <option value="">Choose County</option>

                <option>Nairobi</option>
                <option>Kiambu</option>
                <option>Nakuru</option>
                <option>Machakos</option>
                <option>Mombasa</option>

            </select>

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">

                Town *

            </label>

            <input
    type="text"
    class="form-control"
    name="city"
    placeholder="Thindigua"
    required>

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">

                Area / Estate

            </label>

            <input
                type="text"
                class="form-control"
                name="area">

        </div>

        <div class="col-md-6 mb-3">

            <label class="form-label">

                Address

            </label>

            <input
    type="text"
    class="form-control"
    name="address"
    placeholder="Building, Street or Landmark">
<div class="mt-3">

    <button
        type="button"
        id="getLocation"
        class="btn btn-outline-primary">

        📍 Get My Current Location

    </button>

    <small class="text-muted d-block mt-2">

        Click this while you are at your business location.

    </small>

</div>
        </div>

    </div>

    <div class="text-end">

        <button
            type="button"
            class="btn btn-primary nextBtn">

            Next →

        </button>

    </div>

</section>

            <!-- STEP 2 -->

            <section class="wizard-step">

<h3 class="mb-3">Step 2 of 6</h3>

<h4 class="mb-4">
Contact Information
</h4>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Phone Number *
</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
WhatsApp
</label>

<input
type="text"
name="whatsapp"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Email
</label>

<input
type="email"
name="email"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Website
</label>

<input
type="text"
name="website"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Facebook
</label>

<input
type="text"
name="facebook"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Instagram
</label>

<input
type="text"
name="instagram"
class="form-control">

</div>

</div>

<div class="d-flex justify-content-between">

<button
type="button"
class="btn btn-secondary prevBtn">

← Previous

</button>

<button
type="button"
class="btn btn-primary nextBtn">

Next →

</button>

</div>

</section>

            <!-- STEP 3 -->

            <section class="wizard-step">

<h3 class="mb-3">
Step 3 of 6
</h3>

<h4 class="mb-4">
Business Details
</h4>

<div class="mb-4">

<label class="form-label">

Business Description

</label>

<textarea
name="description"
rows="6"
class="form-control"
required
placeholder="Tell customers about your business..."></textarea>

</div>

<div class="d-flex justify-content-between mt-4">

<button
type="button"
class="btn btn-secondary prevBtn">

← Previous

</button>

<button
type="button"
class="btn btn-primary nextBtn">

Next →

</button>

</div>

</section>

            <!-- STEP 4 -->

            <section class="wizard-step">

<h3 class="mb-3">Step 4 of 6</h3>

<h4 class="mb-4">Business Services</h4>

<div id="servicesContainer">

<div class="service-card card mb-3">

<div class="card-body">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">
Service Name
</label>

<input
type="text"
name="services[0][name]"
class="form-control">

</div>

<div class="col-md-6 mb-3">

<label class="form-label">
Price
</label>

<input
type="number"
step="0.01"
name="services[0][price]"
class="form-control">

</div>

</div>

<div class="mb-3">

<label class="form-label">
Description
</label>

<textarea
name="services[0][description]"
class="form-control"
rows="3"></textarea>

</div>

</div>

</div>

</div>

<button
type="button"
id="addService"
class="btn btn-outline-success">

+ Add Another Service

</button>

<div class="d-flex justify-content-between mt-4">

<button
type="button"
class="btn btn-secondary prevBtn">

← Previous

</button>

<button
type="button"
class="btn btn-primary nextBtn">

Next →

</button>

</div>

</section>

            <!-- STEP 5 -->

            <section class="wizard-step">

<h3 class="mb-3">Step 5 of 6</h3>

<h4 class="mb-4">Business Hours</h4>

<?php

$days = [
"Monday",
"Tuesday",
"Wednesday",
"Thursday",
"Friday",
"Saturday",
"Sunday"
];

foreach($days as $day):

?>

<div class="row align-items-center mb-3">

<div class="col-md-3">

<strong><?= $day ?></strong>

</div>

<div class="col-md-2">

<div class="form-check">

<input
class="form-check-input dayToggle"
type="checkbox"
checked
name="hours[<?= $day ?>][open]"
value="1">

<label class="form-check-label">

Open

</label>

</div>

</div>

<div class="col-md-3">

<input
type="time"
class="form-control"
name="hours[<?= $day ?>][opens]"
value="08:00">

</div>

<div class="col-md-3">

<input
type="time"
class="form-control"
name="hours[<?= $day ?>][closes]"
value="17:00">

</div>

</div>

<?php endforeach; ?>

<div class="d-flex justify-content-between mt-4">

<button
type="button"
class="btn btn-secondary prevBtn">

← Previous

</button>

</button>

<button
type="submit"
class="btn btn-success">

✓ Submit Business

</button>

</div>

</section>

        </form>

    </div>

</div>

<link rel="stylesheet" href="<?= url('assets/css/wizard.css'); ?>">
<script src="<?= url('assets/js/wizard.js'); ?>"></script>
<script>document
.getElementById("businessWizard")
.addEventListener("submit", function () {

    document
        .querySelectorAll(".wizard-step")
        .forEach(step => {

            step.style.display = "block";

        });

});</script>
<?php
include __DIR__ . '/../includes/footer.php';
?>