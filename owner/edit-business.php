<?php

require_once "../includes/bootstrap.php";
require_once "owner-auth.php";

$pageTitle = "Edit Business";

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT *
    FROM businesses
    WHERE owner_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$business = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$business) {
    header("Location: add-business.php");
    exit;
}

/* Categories */

$stmt = $pdo->query("
    SELECT id,name
    FROM categories
    WHERE status='active'
    ORDER BY name
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "../includes/header.php";
?>
<div class="container py-5">

<h2 class="mb-4">

Edit Business

</h2>
<ul class="nav nav-tabs mb-4">

<li class="nav-item">

<a
class="nav-link active"
data-bs-toggle="tab"
href="#business">

Business

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
data-bs-toggle="tab"
href="#contact">

Contact

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
data-bs-toggle="tab"
href="#location">

Location

</a>

</li>

<li class="nav-item">

<a
class="nav-link"
data-bs-toggle="tab"
href="#branding">

Branding

</a>

</li>

</ul>
<form

method="POST"

action="update-business.php"

enctype="multipart/form-data">

<input

type="hidden"

name="business_id"

value="<?= $business['id'] ?>">
<div class="tab-content">
<div

class="tab-pane fade show active"

id="business">

<div class="card">

<div class="card-body">

<div class="mb-3">

<label>

Business Name

</label>

<input

type="text"

class="form-control"

name="business_name"

value="<?= e($business['business_name']) ?>">

</div>

<div class="mb-3">

<label>

Category

</label>

<select

class="form-select"

name="category_id">

<?php foreach($categories as $cat): ?>

<option

value="<?= $cat['id'] ?>"

<?= $cat['id']==$business['category_id']?'selected':'' ?>>

<?= e($cat['name']) ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="mb-3">

<label>

Description

</label>

<textarea

class="form-control"

rows="6"

name="description"><?= e($business['description']) ?></textarea>

</div>
<div class="card mb-4">

    <div class="card-header">

        Business Logo

    </div>

    <div class="card-body">

        <?php if(!empty($business['logo'])): ?>

            <img
                src="<?= BASE_URL ?>/uploads/logos/<?= e($business['logo']) ?>"
                class="img-thumbnail mb-3"
                style="width:150px;height:150px;object-fit:cover;">

        <?php endif; ?>

        <input
            type="file"
            class="form-control"
            name="logo"
            accept="image/*">

    </div>

</div>
<div class="card mb-4">

<div class="card-header">

Cover Image

</div>

<div class="card-body">

<?php if(!empty($business['cover_image'])): ?>

<img

src="<?= BASE_URL ?>/uploads/covers/<?= e($business['cover_image']) ?>"

class="img-fluid rounded mb-3">

<?php endif; ?>

<input

type="file"

class="form-control"

name="cover_image"

accept="image/*">

</div>

</div>
</div>

</div>

</div>