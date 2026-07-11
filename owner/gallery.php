<?php
require_once __DIR__ . '/../includes/bootstrap.php';

require_once __DIR__ . '/../includes/bootstrap.php';

$businessId = (int)($_GET['business_id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT *
    FROM businesses
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$businessId]);

$business = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$business) {
    die("Business not found.");
}

/*
|--------------------------------------------------------------------------
| Load Gallery Images
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT *
    FROM business_gallery
    WHERE business_id = ?
    ORDER BY id DESC
");

$stmt->execute([$businessId]);

$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<form
action="upload-gallery.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="business_id"
value="<?= $business['id'] ?>">

<div class="mb-3">

<input
type="file"
name="images[]"
multiple
class="form-control">

</div>

<button
class="btn btn-success">

Upload Images

</button>

</form>
<div class="row">

<?php foreach($images as $image): ?>

<div class="col-md-3 mb-4">

<div class="card">

<img

src="<?= BASE_URL ?>/uploads/gallery/<?= e($image['image']) ?>"

class="card-img-top"

style="height:220px;object-fit:cover;">

<div class="card-body">

<p>

<?= e($image['caption']) ?>

</p>

<a

href="delete-gallery-image.php?id=<?= $image['id'] ?>"

class="btn btn-danger btn-sm">

Delete

</a>

</div>

</div>

</div>

<?php endforeach; ?>

</div>