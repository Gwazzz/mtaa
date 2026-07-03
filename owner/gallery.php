<?php

include "../includes/auth.php";
include "../includes/db.php";

/*$business_id = (int)$_GET["business_id"];


$message = "";
*/
$stmt = $conn->prepare("
SELECT id
FROM businesses
WHERE id=? AND owner_id=?
");

$stmt->bind_param(
"ii",
$business_id,
$_SESSION["user_id"]
);

$stmt->execute();

if($stmt->get_result()->num_rows == 0){
    die("Access denied");
}
if(isset($_POST["upload"])){

    if(!empty($_FILES["image"]["name"])){

        $image =
        time()."_".$_FILES["image"]["name"];

        move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            "../uploads/gallery/".$image
        );

        $stmt =
        $conn->prepare(
        "
        INSERT INTO business_gallery
        (
            business_id,
            image
        )
        VALUES
        (?,?)
        "
        );

        $stmt->bind_param(
            "is",
            $business_id,
            $image
        );

        $stmt->execute();

        $message =
        "Image uploaded successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Gallery Upload</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Business Gallery</h2>

<?php if($message){ ?>

<div class="alert alert-success">
<?php echo $message; ?>
</div>

<?php } ?>

<form
method="POST"
enctype="multipart/form-data">

<input
type="file"
name="image"
class="form-control mb-3"
required>

<button
name="upload"
class="btn btn-warning">

Upload Image

</button>

</form>

</div>

</body>
</html>