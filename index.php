
<?php

require_once 'includes/bootstrap.php';

$pageTitle = "MTAA - Find Trusted Businesses";

include 'includes/header.php';

include 'components/hero.php';?>
<section class="py-5 bg-light">

<div class="container">

<form action="<?= BASE_URL ?>/search.php" method="GET">

<div class="row g-3">

<div class="col-lg-4">

<input
type="text"
name="q"
class="form-control form-control-lg"
placeholder="Business name">

</div>

<div class="col-lg-3">

<select
name="category"
class="form-select form-select-lg">

<option value="">All Categories</option>

<?php foreach($categories as $category): ?>

<option value="<?= $category['id'] ?>">

<?= e($category['name']) ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="col-lg-3">

<select
name="county"
class="form-select form-select-lg">

<option value="">All Counties</option>

<option>Nairobi</option>
<option>Kiambu</option>
<option>Nakuru</option>
<option>Mombasa</option>
<option>Machakos</option>

</select>

</div>

<div class="col-lg-2">

<button
class="btn btn-success btn-lg w-100">

Search

</button>

</div>

</div>

</form>

</div>

</section>
<?php

include 'components/category-section.php';

include 'components/featured-section.php';

include 'components/latest-section.php';

include 'components/stats.php';

include 'components/why-choose.php';

include 'components/cta.php';

include 'includes/footer.php';
?>