<?php

require_once("auth.php");
require_once("../config/app.php");

$search = "";

if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

$sql = "SELECT * FROM products";

if(!empty($search)){

    $search_safe =
    mysqli_real_escape_string($conn,$search);

    $sql .= "
    WHERE product_name LIKE '%$search_safe%'
    OR category LIKE '%$search_safe%'
    ";
}

$sql .= " ORDER BY product_id DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products | Zira Admin</title>
<link rel="stylesheet" href="../css/style.css">

<style>

.admin-container{
    max-width:1300px;
    margin:30px auto;
    padding:20px;
}

.admin-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.admin-header h1{
    font-size:28px;
}

.admin-actions{
    display:flex;
    gap:15px;
}

.search-box{
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    min-width:250px;
}

.table-card{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
}

.admin-table{
    width:100%;
    border-collapse:collapse;
}

.admin-table th{
    background:#00d4ff;
    color:white;
    padding:15px;
}

.admin-table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

.product-image{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}

.badge{
    background:#22c55e;
    color:white;
    padding:6px 12px;
    border-radius:30px;
    font-size:13px;
}

.btn-edit{
    background:#3b82f6;
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
}

.btn-delete{
    background:#ef4444;
    color:white;
    padding:8px 15px;
    border-radius:8px;
    text-decoration:none;
}

.btn-add{
    background:#22c55e;
    color:white;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
}

</style>

</head>
<body>

<?php include("sidebar.php"); ?>
<div class="admin-main">

    <div class="admin-container">

        <div class="admin-header">

            <h1>📦 Product Management</h1>

            <div class="admin-actions">

                <form method="GET">
                    <input
                        type="text"
                        name="search"
                        class="search-box"
                        placeholder="Search products..."
                        value="<?= htmlspecialchars($search) ?>"
                    >
                </form>

                <a href="product_form.php" class="btn-add">
                    + Add Product
                </a>

            </div>

        </div>

        <div class="table-card">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Sold</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>

                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                    <tr>

                        <td><?= $row['product_id'] ?></td>

                        <td>
                            <img
                                src="../images/<?= htmlspecialchars($row['image']) ?>"
                                class="product-image"
                            >
                        </td>

                        <td>
                            <?= htmlspecialchars($row['product_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['category']) ?>
                        </td>

                        <td>
                            ₦<?= number_format($row['price'],2) ?>
                        </td>

                        <td>
                            <span class="badge">
                                <?= $row['stock_quantity'] ?>
                            </span>
                        </td>

                        <td>
                            <?php
                            echo isset($row['total_sold'])
                                ? $row['total_sold']
                                : 0;
                            ?>
                        </td>

                        <td>

                            <a
                                href="product_form.php?id=<?= $row['product_id'] ?>"
                                class="btn-edit">
                                Edit
                            </a>

                            <a
                                href="delete_product.php?id=<?= $row['product_id'] ?>"
                                class="btn-delete"
                                onclick="return confirm('Delete this product?')">
                                Delete
                            </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" style="text-align:center;">
                            No products found.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>
</div>
</body>
</html>