<?php

include 'includes/db.php';

if (!isset($_GET['category']) || empty($_GET['category'])) {
    die("Category not specified.");
}

$category = trim($_GET['category']);

$stmt = $conn->prepare(
    "SELECT *
     FROM businesses
     WHERE category = ?
     ORDER BY business_name ASC"
);

$stmt->bind_param("s", $category);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>
<?php echo htmlspecialchars($category); ?>
 Businesses | Mtaa
</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
    margin:0;
}

.header{
    background:#ff6600;
    color:white;
    text-align:center;
    padding:25px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,.1);
}

.business-name{
    font-size:24px;
    margin-bottom:10px;
}

.location{
    margin-bottom:10px;
}

.btn{
    display:inline-block;
    margin-top:10px;
    background:#28a745;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.no-results{
    background:white;
    padding:30px;
    text-align:center;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="header">

<h1>
<?php echo htmlspecialchars($category); ?>
 Businesses
</h1>

</div>

<div class="container">

<?php if($result->num_rows > 0): ?>

<p>
Found
<strong>
<?php echo $result->num_rows; ?>
</strong>
business(es)
</p>

<br>

<?php while($business = $result->fetch_assoc()): ?>

<div class="card">

<div class="business-name">
<?php echo htmlspecialchars($business['business_name']); ?>
</div>

<div class="business-name">

<?php echo htmlspecialchars($business['business_name']); ?>

<?php if($business['verified'] == 1): ?>
<span style="
background:#28a745;
color:white;
padding:2px 6px;
border-radius:5px;
font-size:12px;
">
✓ Verified
</span>
<?php endif; ?>

</div>

<div>
📞 <?php echo htmlspecialchars($business['phone']); ?>
</div>

<br>

<p>
<?php

echo substr(
htmlspecialchars($business['description']),
0,
150
);

?>...

</p>

<a
class="btn"
href="business.php?id=<?php echo $business['id']; ?>">
View Details
</a>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="no-results">

<h2>No businesses found.</h2>

<p>
There are currently no businesses in this category.
</p>

</div>

<?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>