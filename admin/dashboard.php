<?php

require_once __DIR__.'/../includes/bootstrap.php';

requireRole('admin');

$pageTitle="Dashboard";

include 'partials/header.php';
include 'partials/sidebar.php';
?>

<div class="container-fluid p-4">

<h2>

Dashboard

</h2>

<p>

Welcome back,

<strong><?= e($_SESSION['fullname']) ?></strong>

</p>

</div>

<?php

include 'partials/footer.php';

?>