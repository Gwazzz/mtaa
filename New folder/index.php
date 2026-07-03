<?php ob_start();
try {
    include './includes/title.php';
?>
<!DOCTYPE HTML>
<html>
<head>
    <meta charset="utf-8">
    <title>Mtaani Journey<?php if(isset($title)) { echo "&#8212;{$title}"; } ?></title>
    <link href="styles/journey.css" rel="stylesheet" type="text/css">
    <?php if (isset($imageSize)) { ?>
    <style>
        figcaption {
            width: <?= $imageSize[0]; ?>px;
        }
    </style>
    <?php } ?>
</head>

<body>

<header class="header">


    <div class="auth-links">

        <a href="login.php">Login</a>

        <a href="register.php">Register</a>

    </div>

</header>

<header>
    <h1>Mtaani</h1>
</header>
<div id="wrapper">
   
    <main>

<section class="hero">

    <h1>Find Local Businesses Near You</h1>

<form action="search.php" method="GET">

<form class="search-form" action="search.php" method="GET">

    <div class="search-container">

    <div class="location-box">
        <i class="fa-solid fa-location-dot"></i>
        <input type="text" placeholder="Thindigua">
    </div>

    <div class="service-box">
        <input type="text" placeholder="Search for services, businesses, products...">
    </div>

    <button class="search-btn">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>

</div>

</form>

</section>

<section class="categories">

<h2>Popular Categories</h2>

<div class="category-grid">

<a href="category.php?category=Restaurant">
🍴 Restaurants
</a>

<a href="category.php?category=Hotel">
🏨 Hotels
</a>

<a href="category.php?category=Salon">
💇 Salons
</a>

<a href="category.php?category=Plumber">
🔧 Plumbers
</a>

<a href="category.php?category=Electrician">
⚡ Electricians
</a>

<a href="category.php?category=Hardware">
🔨 Hardware
</a>

<a href="category.php?category=School">
🎓 Schools
</a>

<a href="category.php?category=Hospital">
🏥 Hospitals
</a>

</div>

</section>

<section class="featured">

    <h2>Featured Businesses</h2>

    <div class="business-grid">

        <div class="business-card">
            <h3>ABC Hardware</h3>
            <p>Nairobi</p>
            <p>⭐⭐⭐⭐⭐</p>
        </div>

        <div class="business-card">
            <h3>QuickFix Electricians</h3>
            <p>Roysambu</p>
            <p>⭐⭐⭐⭐</p>
        </div>

        <div class="business-card">
            <h3>Mama's Restaurant</h3>
            <p>Kasarani</p>
            <p>⭐⭐⭐⭐⭐</p>
        </div>

    </div>

</section>

</main>
    <?php include './includes/footer.php'; ?>
</div>
</body>
</html>
<?php } catch (Exception $e) {
    ob_end_clean();
    header('Location: http://localhost/phpsols/error.php');
}
ob_end_flush();
?>