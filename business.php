<?php

include 'includes/db.php';

// Check if ID exists
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid business ID.");
}

$id = (int) $_GET['id'];

// Fetch business
$stmt = $conn->prepare("SELECT * FROM businesses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Business not found.");
}

$business = $result->fetch_assoc();

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($business['business_name']); ?> | Mtaa</title>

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
    max-width:1000px;
    margin:30px auto;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.business-image{
    width:100%;
    height:400px;
    object-fit:cover;
}

.placeholder{
    height:400px;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#ddd;
    font-size:24px;
}

.content{
    padding:30px;
}

.business-name{
    font-size:32px;
    margin-bottom:10px;
}

.category{
    color:#ff6600;
    font-weight:bold;
    margin-bottom:20px;
}

.info{
    margin-bottom:15px;
    font-size:18px;
}

.description{
    margin-top:20px;
    line-height:1.8;
    color:#555;
}

.buttons{
    margin-top:30px;
}

.btn{
    display:inline-block;
    padding:12px 20px;
    margin-right:10px;
    text-decoration:none;
    color:white;
    border-radius:5px;
}

.call-btn{
    background:#28a745;
}

.website-btn{
    background:#007bff;
}

.back-btn{
    background:#6c757d;
}

</style>
</head>
<body>

<header>
    <h1>Mtaa Business Directory</h1>
</header>
$ratingQuery = $conn->prepare(
"SELECT
AVG(rating) AS average_rating,
COUNT(*) AS total_reviews
FROM reviews
WHERE business_id=?"
);

$ratingQuery->bind_param(
"i",
$id
);

$ratingQuery->execute();

$ratingData =
$ratingQuery
->get_result()
->fetch_assoc();

$averageRating =
round(
$ratingData['average_rating'],
1
);

$totalReviews =
$ratingData['total_reviews'];

<p>

⭐ Rating:

<?php

if($totalReviews > 0){

echo $averageRating .
" / 5";

echo " (" .
$totalReviews .
" reviews)";

}else{

echo "No ratings yet";

}

?>

</p>

<div class="container">

<?php if(!empty($business['image']) && file_exists($business['image'])): ?>

    <img
        src="<?php echo htmlspecialchars($business['image']); ?>"
        class="business-image"
        alt="Business Image">

<?php else: ?>

    <div class="placeholder">
        No Image Available
    </div>

<?php endif; ?>

<div class="content">

    <h2 class="business-name">
        <?php echo htmlspecialchars($business['business_name']); ?>
    </h2>

    <div class="category">
        <?php echo htmlspecialchars($business['category']); ?>
    </div>

    <div class="info">
        📍 <strong>Location:</strong>
        <?php echo htmlspecialchars($business['location']); ?>
    </div>

    <div class="info">
        📞 <strong>Phone:</strong>
        <?php echo htmlspecialchars($business['phone']); ?>
    </div>

    <?php if(!empty($business['email'])): ?>
    <div class="info">
        ✉️ <strong>Email:</strong>
        <?php echo htmlspecialchars($business['email']); ?>
    </div>
    <?php endif; ?>

    <?php if(!empty($business['website'])): ?>
    <div class="info">
        🌐 <strong>Website:</strong>
        <?php echo htmlspecialchars($business['website']); ?>
    </div>
    <?php endif; ?>

    <div class="description">
        <h3>About This Business</h3>
        <br>
        <?php echo nl2br(htmlspecialchars($business['description'])); ?>
    </div>

    <div class="buttons">

        <a
        href="tel:<?php echo htmlspecialchars($business['phone']); ?>"
        class="btn call-btn">
        Call Business
        </a>

        <?php if(!empty($business['website'])): ?>

        <a
        href="<?php echo htmlspecialchars($business['website']); ?>"
        target="_blank"
        class="btn website-btn">
        Visit Website
        </a>

        <?php endif; ?>

        <a
        href="businesses.php"
        class="btn back-btn">
        Back to Listings
        </a>

<?php
$whatsapp = preg_replace('/[^0-9]/', '', $business['phone']);
?>

<a
href="https://wa.me/<?php echo $whatsapp; ?>"
target="_blank"
class="btn"
style="background:#25D366;">
WhatsApp
</a>

<hr>

<h3>Customer Reviews</h3>

<br>
<?php

$reviewStmt = $conn->prepare(
"SELECT *
FROM reviews
WHERE business_id = ?
ORDER BY created_at DESC"
);

$reviewStmt->bind_param(
"i",
$business['id']
);

$reviewStmt->execute();

$reviews =
$reviewStmt->get_result();

?>

<h3>Customer Reviews</h3>

<br>

<?php if($reviews->num_rows > 0): ?>

<?php while($review =
$reviews->fetch_assoc()): ?>

<div style="
background:#f9f9f9;
padding:15px;
margin-bottom:10px;
border-radius:5px;">

<strong>
<?php
echo htmlspecialchars(
$review['reviewer_name']
);
?>
</strong>

<br>

<?php

for(
$i=1;
$i<=$review['rating'];
$i++
){
echo "⭐";
}

?>

<br><br>

<?php
echo nl2br(
htmlspecialchars(
$review['review_text']
)
);
?>

</div>

<?php endwhile; ?>

<?php else: ?>

<p>No reviews yet.</p>

<?php endif; ?>
<form action="save-review.php" method="POST">

<input
type="hidden"
name="business_id"
value="<?php echo $business['id']; ?>">

<p>Your Name</p>

<input
type="text"
name="reviewer_name"
required
style="width:100%;padding:10px;">

<br><br>

<p>Rating</p>

<select
name="rating"
required
style="width:100%;padding:10px;">

<option value="">Choose Rating</option>
<option value="5">⭐⭐⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="2">⭐⭐</option>
<option value="1">⭐</option>

</select>

<br><br>

<p>Review</p>

<textarea
name="review_text"
required
style="width:100%;height:120px;padding:10px;">
</textarea>

<br><br>

<button
type="submit"
style="
padding:12px 20px;
background:#ff6600;
color:white;
border:none;">
Submit Review
</button>

</form>
    </div>

</div>

</div>

</body>
</html>