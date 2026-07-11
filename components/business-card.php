<div class="col-lg-4 mb-4">

<div class="card h-100 shadow-sm">

<?php if($business['cover_image']): ?>

<img
src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"
class="card-img-top"
style="height:200px;object-fit:cover;">

<?php endif; ?>

<div class="card-body">

<h5>

<?= e($business['business_name']) ?>

</h5>

<p class="text-muted">

<?= e($business['city']) ?>,
<?= e($business['county']) ?>

</p>

<p>

⭐ <?= number_format($business['rating'],1) ?>

</p>

<a
href="<?= BASE_URL ?>/business/<?= e($business['slug']) ?>"
class="btn btn-primary">

View Business

</a>

</div>

</div>

</div>