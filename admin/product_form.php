<?php
include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

$id = 0;
$product_name = "";
$description = "";
$price = "";
$stock_quantity = "";
$category = "";
$image = "";

if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $result = mysqli_query($conn,
        "SELECT * FROM products WHERE product_id=$id");

    if(mysqli_num_rows($result)>0){

        $row = mysqli_fetch_assoc($result);

        $product_name = $row['product_name'];
        $description = $row['description'];
        $price = $row['price'];
        $stock_quantity = $row['stock_quantity'];
        $category = $row['category'];
        $image = $row['image'];
    }
}

if($_SERVER['REQUEST_METHOD']=="POST"){

    $product_name = mysqli_real_escape_string($conn,$_POST['product_name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $category = mysqli_real_escape_string($conn,$_POST['category']);

    if(!empty($_FILES['image']['name'])){

        $image = time()."_".$_FILES['image']['name'];

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../images/".$image
        );
    }

    if(empty($_POST['product_id'])){

        $sql = "INSERT INTO products
        (product_name,description,price,stock_quantity,image,category)
        VALUES
        ('$product_name','$description','$price','$stock_quantity','$image','$category')";

    }else{

        $id = intval($_POST['product_id']);

        $sql = "UPDATE products SET
        product_name='$product_name',
        description='$description',
        price='$price',
        stock_quantity='$stock_quantity',
        image='$image',
        category='$category'
        WHERE product_id=$id";
    }

    mysqli_query($conn,$sql);

    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Form</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("sidebar.php"); ?>

<div style="margin-left:280px;padding:30px;">

<h1><?= $id ? 'Edit Product' : 'Add Product' ?></h1>

<form method="POST" enctype="multipart/form-data">

<input type="hidden"
name="product_id"
value="<?= $id ?>">

<p>
<label>Product Name</label><br>
<input type="text"
name="product_name"
required
value="<?= htmlspecialchars($product_name) ?>">
</p>

<p>
<label>Description</label><br>
<textarea
name="description"
rows="5"><?= htmlspecialchars($description) ?></textarea>
</p>

<p>
<label>Price</label><br>
<input type="number"
step="0.01"
name="price"
required
value="<?= $price ?>">
</p>

<p>
<label>Stock Quantity</label><br>
<input type="number"
name="stock_quantity"
required
value="<?= $stock_quantity ?>">
</p>

<p>
<label>Category</label><br>
<input type="text"
name="category"
value="<?= htmlspecialchars($category) ?>">
</p>

<p>
<label>Image</label><br>
<input type="file" name="image">
</p>

<?php if($image): ?>

<img src="../images/<?= $image ?>"
width="120">

<?php endif; ?>

<br><br>

<button class="btn btn-primary">
Save Product
</button>

</form>

</div>

</body>
</html>