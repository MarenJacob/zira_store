<?php

include("auth.php");
include("../config/session.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}
$id = intval($_GET['id']);

$product = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM products WHERE product_id = $id"
));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock = $_POST['stock_quantity'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    mysqli_query($conn,
    "UPDATE products SET
        product_name='$name',
        price='$price',
        stock_quantity='$stock',
        category='$category',
        description='$description'
     WHERE product_id=$id"
    );

    header("Location: products.php");
    exit();
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Product</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-container">

<h1>Edit Product</h1>

<form method="POST">

<input type="text"
       name="product_name"
       value="<?= htmlspecialchars($product['product_name']) ?>">

<input type="number"
       name="price"
       value="<?= $product['price'] ?>">

<input type="number"
       name="stock_quantity"
       value="<?= $product['stock_quantity'] ?>">

<input type="text"
       name="category"
       value="<?= htmlspecialchars($product['category']) ?>">

<textarea name="description">

<?= htmlspecialchars($product['description']) ?>

</textarea>

<button class="btn btn-primary">
    Update Product
</button>

</form>

</div>

</body>

</html>