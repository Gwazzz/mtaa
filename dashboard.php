<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
"SELECT * FROM businesses
WHERE user_id=?
ORDER BY created_at DESC"
);

$stmt->bind_param("i",$userId);
$stmt->execute();

$result = $stmt->get_result();

$countQuery = $conn->prepare(
"SELECT COUNT(*) AS total
FROM businesses
WHERE user_id=?"
);

$countQuery->bind_param("i",$userId);
$countQuery->execute();

$totalBusinesses =
$countQuery
->get_result()
->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Business Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

.header{
    background:#ff6600;
    color:white;
    padding:20px;
}

.container{
    width:90%;
    max-width:1200px;
    margin:30px auto;
}

.stats{
    background:white;
    padding:20px;
    border-radius:10px;
    margin-bottom:20px;
}

.actions{
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:12px 18px;
    text-decoration:none;
    color:white;
    border-radius:5px;
}

.add-btn{
    background:#28a745;
}

.logout-btn{
    background:#dc3545;
}

.card{
    background:white;
    padding:20px;
    margin-bottom:15px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,.1);
}

.business-title{
    font-size:22px;
    margin-bottom:10px;
}

.category{
    color:#ff6600;
    font-weight:bold;
    margin-bottom:10px;
}

.action-links a{
    margin-right:10px;
}

.edit{
    color:#007bff;
}

.delete{
    color:red;
}

</style>

</head>
<body>
<?php if(isset($_GET['deleted'])): ?>

<div style="
background:#f8d7da;
color:#721c24;
padding:15px;
margin-bottom:20px;
border-radius:5px;
">
Business deleted successfully.
</div>

<?php endif; ?>

<?php if(isset($_GET['updated'])): ?>

<div style="
background:#d4edda;
color:#155724;
padding:15px;
margin-bottom:20px;
border-radius:5px;
">
Business updated successfully.
</div>

<?php endif; ?>

<div class="header">

<h1>
Welcome,
<?php echo htmlspecialchars($_SESSION['fullname']); ?>
</h1>

</div>

<div class="container">

<div class="stats">

<h2>
Total Businesses:
<?php echo $totalBusinesses; ?>
</h2>

</div>

<div class="actions">

<a
href="add-business.php"
class="btn add-btn">
+ Add Business
</a>

<a
href="logout.php"
class="btn logout-btn">
Logout
</a>

</div>

<?php if($result->num_rows > 0): ?>

<?php while($business =
$result->fetch_assoc()): ?>

<div class="card">

<div class="business-title">
<?php
echo htmlspecialchars(
$business['business_name']
);
?>
</div>

<div class="category">
<?php
echo htmlspecialchars(
$business['category']
);
?>
</div>

<p>
📍
<?php
echo htmlspecialchars(
$business['location']
);
?>
</p>

<p>
📞
<?php
echo htmlspecialchars(
$business['phone']
);
?>
</p>

<br>

<div class="action-links">

<a
class="edit"
href="edit-business.php?id=<?php
echo $business['id'];
?>">
Edit
</a>

<a
class="delete"
href="delete-business.php?id=<?php echo $business['id']; ?>"
onclick="return confirm('Are you sure you want to permanently delete this business?');">
Delete
</a>

<a
href="business.php?id=<?php
echo $business['id'];
?>">
View
</a>

</div>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="card">

<h3>
You have not added any businesses yet.
</h3>

<br>

<a
href="add-business.php"
class="btn add-btn">
Add Your First Business
</a>

</div>

<?php endif; ?>

</div>

</body>
</html>