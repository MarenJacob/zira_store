<?php

include("auth.php");
include("../config/session.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock_quantity']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    $image = "default.jpg";

    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . $_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../images/" . $image
        );
    }

    $query = "
        INSERT INTO products
        (product_name, price, stock_quantity, category, description, image)
        VALUES
        ('$name', '$price', '$stock', '$category', '$description', '$image')
    ";

    if (mysqli_query($conn, $query)) {
        $message = "Product added successfully!";
    } else {
        $message = "Error adding product.";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Add Product</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-container">

<h1>Add Product</h1>

<?php if($message): ?>
    <p><?= $message ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="product_name" placeholder="Product Name" required>

<input type="number" name="price" placeholder="Price" required>

<input type="number" name="stock_quantity" placeholder="Stock" required>

<input type="text" name="category" placeholder="Category">

<textarea name="description" placeholder="Description"></textarea>

<input type="file" name="image">

<button type="submit" class="btn btn-primary">
    Save Product
</button>

</form>

</div>

</body>

</html>