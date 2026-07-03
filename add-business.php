<?php
include 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Business - Mtaa</title>

<style>

body{
    font-family: Arial, sans-serif;
    background:#f5f5f5;
    margin:0;
    padding:0;
}

.container{
    max-width:700px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    margin-bottom:25px;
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
    resize:vertical;
}

button{
    width:100%;
    padding:15px;
    border:none;
    background:#ff6b00;
    color:white;
    font-size:16px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    opacity:0.9;
}

</style>

</head>
<body>

<div class="container">

    <h1>Add Your Business</h1>

<?php if(isset($_GET['success'])): ?>
<div style="
background:#d4edda;
color:#155724;
padding:15px;
margin-bottom:20px;
border-radius:5px;
">
Business submitted successfully!
</div>
<?php endif; ?>

    <form action="save-business.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Business Name</label>
            <input type="text" name="business_name" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option>Restaurant</option>
                <option>Hotel</option>
                <option>Salon</option>
                <option>Plumber</option>
                <option>Electrician</option>
                <option>Hardware</option>
                <option>School</option>
                <option>Hospital</option>
                <option>Real Estate</option>
                <option>Delivery Service</option>
                <option>Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" required></textarea>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Website</label>
            <input type="text" name="website">
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" required>
        </div>

        <div class="form-group">
            <label>Business Image</label>
            <input type="file" name="image">
        </div>

        <button type="submit">Submit Business</button>

    </form>

</div>

</body>
</html>