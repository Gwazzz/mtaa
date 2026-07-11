<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../auth/auth.php';

requireLogin();

if (empty($_SESSION['pending_business'])) {

    $_SESSION['error'] = "No business registration found.";

    header("Location: add-business.php");
    exit;
}

$business = $_SESSION['pending_business'];

$pageTitle = "Complete Business Registration";

include __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-body">

                    <h2 class="mb-4">

                        Complete Your Registration

                    </h2>

                    <div class="alert alert-info">

                        <strong><?= e($business['business_name']) ?></strong><br>

                        <?= e($business['county']) ?>,
                        <?= e($business['city']) ?>

                    </div>

                    <form
                        action="publish-business.php"
                        method="POST"
                        enctype="multipart/form-data">

                        <div class="mb-4">

                            <label class="form-label">

                                Business Logo

                            </label>

                            <input
                                type="file"
                                name="logo"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Cover Image

                            </label>

                            <input
                                type="file"
                                name="cover_image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                        </div>

                        <div class="mb-4">

                            <label class="form-label">

                                Gallery Images

                            </label>

                            <input
                                type="file"
                                name="gallery[]"
                                multiple
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">

                        </div>

                        <button
                            class="btn btn-success btn-lg w-100">

                            Publish Business

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>