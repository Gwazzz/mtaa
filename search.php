<?php

include 'includes/db.php';

$keyword = trim($_GET['keyword'] ?? '');
$location = trim($_GET['location'] ?? '');

$sql = "
SELECT *
FROM businesses
WHERE 1=1
";

$params = [];
$types = "";

if (!empty($keyword)) {

    $sql .= "
    AND (
        business_name LIKE ?
        OR category LIKE ?
        OR description LIKE ?
    )
    ";

    $searchKeyword = "%{$keyword}%";

    $params[] = $searchKeyword;
    $params[] = $searchKeyword;
    $params[] = $searchKeyword;

    $types .= "sss";
}

if (!empty($location)) {

    $sql .= "
    AND location LIKE ?
    ";

    $searchLocation = "%{$location}%";

    $params[] = $searchLocation;

    $types .= "s";
}

$sql .= " ORDER BY business_name ASC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Search Results - Mtaa</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
    margin:0;
}

.header{
    background:#ff6600;
    color:white;
    padding:20px;
    text-align:center;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

.search-box{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

input{
    padding:12px;
    width:250px;
    margin-right:10px;
}

button{
    padding:12px 20px;
    background:#ff6600;
    color:white;
    border:none;
    cursor:pointer;
}

.card{
    background:white;
    border-radius:10px;
    padding:20px;
    margin-bottom:15px;
    box-shadow:0 2px 5px rgba(0,0,0,.1);
}

.business-name{
    font-size:24px;
    margin-bottom:10px;
}

.category{
    color:#ff6600;
    font-weight:bold;
}

.btn{
    display:inline-block;
    margin-top:15px;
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

<h1>Mtaa Search</h1>

</div>

<div class="container">

<div class="search-box">

<form method="GET" action="search.php">

<input
type="text"
name="keyword"
placeholder="Business, category..."
value="<?php echo htmlspecialchars($keyword); ?>">

<input
type="text"
name="location"
placeholder="Location"
value="<?php echo htmlspecialchars($location); ?>">

<button type="submit">
Search
</button>

</form>

</div>

<?php if($result->num_rows > 0): ?>

<h2>
Found <?php echo $result->num_rows; ?> result(s)
</h2>

<br>

<?php while($business = $result->fetch_assoc()): ?>

<div class="card">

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

<div class="category">
<?php echo htmlspecialchars($business['category']); ?>
</div>

<br>

<p>
📍 <?php echo htmlspecialchars($business['location']); ?>
</p>

<p>
📞 <?php echo htmlspecialchars($business['phone']); ?>
</p>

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
Try another keyword or location.
</p>

</div>

<?php endif; ?>

</div>

</body>
</html>