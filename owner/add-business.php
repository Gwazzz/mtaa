<?php

include "../includes/auth.php";
include "../includes/db.php";

$message = "";

if(isset($_POST["submit"])){

    $owner_id = $_SESSION["user_id"];

    $business_name = trim($_POST["business_name"]);
    $category_id = (int)$_POST["category_id"];

    $description = trim($_POST["description"]);
    $phone = trim($_POST["phone"]);
    $whatsapp = trim($_POST["whatsapp"]);

    $email = trim($_POST["email"]);
    $website = trim($_POST["website"]);

    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $area = trim($_POST["area"]);

    /*
    |--------------------------------------------------------------------------
    | Generate Slug
    |--------------------------------------------------------------------------
    */

    $slug = strtolower($business_name);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    $checkSlug = $conn->prepare("
    SELECT id
    FROM businesses
    WHERE slug=?
    ");

    $checkSlug->bind_param("s",$slug);
    $checkSlug->execute();

    if($checkSlug->get_result()->num_rows > 0){

        $slug .= "-" . time();

    }

    /*
    |--------------------------------------------------------------------------
    | Upload Logo
    |--------------------------------------------------------------------------
    */

    $logo = "";

    if(
        isset($_FILES["logo"]) &&
        $_FILES["logo"]["error"] == 0
    ){

        $ext = pathinfo(
            $_FILES["logo"]["name"],
            PATHINFO_EXTENSION
        );

        $logo = time() . "." . $ext;

        move_uploaded_file(
            $_FILES["logo"]["tmp_name"],
            "../uploads/logos/" . $logo
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Insert Business
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
    INSERT INTO businesses
    (
        owner_id,
        business_name,
        slug,
        category_id,
        logo,
        description,
        phone,
        whatsapp,
        email,
        website,
        address,
        city,
        area,
        rating,
        views,
        verified,
        featured,
        suspended,
        status
    )
    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?,?,?,?,?,
        0,
        0,
        0,
        0,
        0,
        'approved'
    )
    ");

    $stmt->bind_param(
        "ississsssssss",
        $owner_id,
        $business_name,
        $slug,
        $category_id,
        $logo,
        $description,
        $phone,
        $whatsapp,
        $email,
        $website,
        $address,
        $city,
        $area
    );

    if($stmt->execute()){

        $business_id = $conn->insert_id;

        /*
        |--------------------------------------------------------------------------
        | Analytics Record
        |--------------------------------------------------------------------------
        */

        $analytics = $conn->prepare("
        INSERT INTO business_analytics
        (
            business_id
        )
        VALUES
        (?)
        ");

        $analytics->bind_param(
            "i",
            $business_id
        );

        $analytics->execute();

        $message = "
        <div class='alert alert-success'>
        Business added successfully.
        </div>
        ";

    }else{

        $message = "
        <div class='alert alert-danger'>
        ".$stmt->error."
        </div>
        ";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Business</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Add Business</h2>

<?php echo $message; ?>

<form
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label>Business Name</label>

<input
type="text"
name="business_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Category</label>

<select
name="category_id"
class="form-control"
required>

<option value="">Select Category</option>

<?php

$categories =
$conn->query("
SELECT *
FROM categories
ORDER BY name
");

while(
$category =
$categories->fetch_assoc()
){

?>

<option
value="<?php echo $category['id']; ?>">

<?php echo $category['name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"></textarea>

</div>

<div class="row">

<div class="col-md-6">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control">

</div>

<div class="col-md-6">

<label>WhatsApp</label>

<input
type="text"
name="whatsapp"
class="form-control">

</div>

</div>

<br>

<div class="row">

<div class="col-md-6">

<label>Email</label>

<input
type="email"
name="email"
class="form-control">

</div>

<div class="col-md-6">

<label>Website</label>

<input
type="text"
name="website"
class="form-control">

</div>

</div>

<br>

<div class="mb-3">

<label>Address</label>

<input
type="text"
name="address"
class="form-control">

</div>

<div class="row">

<div class="col-md-6">

<label>City</label>

<input
type="text"
name="city"
class="form-control">

</div>

<div class="col-md-6">

<label>Area</label>

<input
type="text"
name="area"
class="form-control">

</div>

</div>

<br>

<button
type="submit"
name="submit"
class="btn btn-primary">

Add Business

</button>

<a
href="dashboard.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</body>
</html>