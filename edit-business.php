<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid business ID.");
}

$businessId = (int)$_GET['id'];
$userId = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT * FROM businesses
     WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $businessId, $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Business not found or access denied.");
}

$business = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Business</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f5f5f5;
}

.container{
    max-width:700px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

h1{
    text-align:center;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

input,
select,
textarea{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:5px;
    box-sizing:border-box;
}

textarea{
    height:120px;
}

button{
    width:100%;
    padding:15px;
    border:none;
    background:#ff6600;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

img{
    max-width:200px;
    margin-bottom:15px;
    border-radius:5px;
}

</style>

</head>
<body>

<div class="container">

<h1>Edit Business</h1>

<form action="update-business.php" method="POST" enctype="multipart/form-data">

<input type="hidden"
       name="business_id"
       value="<?php echo $business['id']; ?>">

<div class="form-group">
<label>Business Name</label>
<input type="text"
       name="business_name"
       value="<?php echo htmlspecialchars($business['business_name']); ?>"
       required>
</div>

<div class="form-group">
<label>Category</label>

<select name="category" required>

<option value="Restaurant"
<?php if($business['category']=='Restaurant') echo 'selected'; ?>>
Restaurant
</option>

<option value="Hotel"
<?php if($business['category']=='Hotel') echo 'selected'; ?>>
Hotel
</option>

<option value="Salon"
<?php if($business['category']=='Salon') echo 'selected'; ?>>
Salon
</option>

<option value="Plumber"
<?php if($business['category']=='Plumber') echo 'selected'; ?>>
Plumber
</option>

<option value="Electrician"
<?php if($business['category']=='Electrician') echo 'selected'; ?>>
Electrician
</option>

<option value="Hardware"
<?php if($business['category']=='Hardware') echo 'selected'; ?>>
Hardware
</option>

<option value="Other"
<?php if($business['category']=='Other') echo 'selected'; ?>>
Other
</option>

</select>

</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" required><?php
echo htmlspecialchars($business['description']);
?></textarea>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text"
       name="phone"
       value="<?php echo htmlspecialchars($business['phone']); ?>"
       required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email"
       name="email"
       value="<?php echo htmlspecialchars($business['email']); ?>">
</div>

<div class="form-group">
<label>Website</label>
<input type="text"
       name="website"
       value="<?php echo htmlspecialchars($business['website']); ?>">
</div>

<div class="form-group">
<label>Location</label>
<input type="text"
       name="location"
       value="<?php echo htmlspecialchars($business['location']); ?>"
       required>
</div>

<?php if(!empty($business['image'])): ?>

<div class="form-group">
<label>Current Image</label><br>

<img src="<?php echo htmlspecialchars($business['image']); ?>"
     alt="Business Image">

</div>

<?php endif; ?>

<div class="form-group">
<label>Replace Image (Optional)</label>
<input type="file" name="image">
</div>

<button type="submit">
Update Business
</button>

</form>

</div>

</body>
</html>