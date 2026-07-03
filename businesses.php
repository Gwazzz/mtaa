<?php

include 'includes/db.php';

$sql = "SELECT *
FROM businesses
ORDER BY featured DESC,
created_at DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Mtaa Businesses</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#f5f5f5;
}

header{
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

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.placeholder{
    height:220px;
    background:#ddd;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card-content{
    padding:15px;
}

.card h2{
    margin-bottom:10px;
    color:#333;
}

.category{
    color:#ff6600;
    font-weight:bold;
    margin-bottom:10px;
}

.location{
    margin-bottom:10px;
}

.phone{
    margin-bottom:10px;
}

.description{
    color:#666;
    margin-bottom:15px;
}

.btn{
    display:inline-block;
    padding:10px 15px;
    background:#ff6600;
    color:white;
    text-decoration:none;
    border-radius:5px;
}

.btn:hover{
    background:#e65c00;
}

.no-business{
    text-align:center;
    font-size:20px;
    padding:50px;
}

</style>

</head>
<body>

<header>
    <h1>Mtaa Business Directory</h1>
</header>

<div class="container">

<?php if($result->num_rows > 0): ?>

<div class="grid">

<?php while($row = $result->fetch_assoc()): ?>

<div class="card">

    <?php if(!empty($row['image']) && file_exists($row['image'])): ?>

        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Business Image">

    <?php else: ?>

        <div class="placeholder">
            No Image
        </div>

    <?php endif; ?>

    <div class="card-content">
<?php if($row['featured'] == 1): ?>

<div style="
background:#ffc107;
padding:5px;
display:inline-block;
border-radius:5px;
font-weight:bold;
margin-bottom:10px;
">
⭐ Featured
</div>

<?php endif; ?>
        <h2>
            <?php echo htmlspecialchars($row['business_name']); ?>
        </h2>

        <div class="category">
            <?php echo htmlspecialchars($row['category']); ?>
        </div>

        <div class="location">
            📍 <?php echo htmlspecialchars($row['location']); ?>
        </div>

        <div class="phone">
            📞 <?php echo htmlspecialchars($row['phone']); ?>
        </div>

        <div class="description">
            <?php
            echo substr(
                htmlspecialchars($row['description']),
                0,
                120
            );
            ?>...
        </div>

        <a
            href="business.php?id=<?php echo $row['id']; ?>"
            class="btn">
            View Details
        </a>

    </div>

</div>

<?php endwhile; ?>

</div>

<?php else: ?>

<div class="no-business">
    No businesses found.
</div>

<?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>