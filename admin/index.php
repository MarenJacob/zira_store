<?php

include("auth.php");
include("../config/session.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}


// Safety check
if (!isset($conn)) {
    die("Database connection failed.");
}


/* COUNTS */

$products = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) total FROM products")
)['total'];

$users = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) total FROM users")
)['total'];

$orders = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT COUNT(*) total FROM orders")
)['total'];

/* REVENUE */

$revenue = mysqli_fetch_assoc(
    mysqli_query($conn,
        "SELECT SUM(total_amount) total FROM orders")
)['total'] ?? 0;

/* LOW STOCK */

$low_stock = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     WHERE stock_quantity <= 10
     ORDER BY stock_quantity ASC
     LIMIT 5"
);

/* TOP SELLING */

$top_products = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     ORDER BY total_sold DESC
     LIMIT 5"
);

/* RECENT ORDERS */

$recent_orders = mysqli_query(
    $conn,
    "SELECT o.*, u.fullname
     FROM orders o
     JOIN users u
     ON o.user_id = u.user_id
     ORDER BY order_date DESC
     LIMIT 5"
);

/* RECENT USERS */

$recent_users = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     ORDER BY created_at DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-wrapper">

<?php include("sidebar.php"); ?>

<div class="admin-content">

<h1>Dashboard Overview</h1>

<div class="dashboard-grid">

    <div class="dash-card">
        <h2><?= $products ?></h2>
        <p>Total Products</p>
    </div>

    <div class="dash-card">
        <h2><?= $users ?></h2>
        <p>Customers</p>
    </div>

    <div class="dash-card">
        <h2><?= $orders ?></h2>
        <p>Orders</p>
    </div>

    <div class="dash-card">
        <h2>₦<?= number_format($revenue,2) ?></h2>
        <p>Total Revenue</p>
    </div>

</div>

<div class="analytics-grid">

    <!-- Top Products -->
    <div class="analytics-card">

        <h3>Top Selling Products</h3>

        <?php while($product = mysqli_fetch_assoc($top_products)): ?>

            <p>
                <?= htmlspecialchars($product['product_name']) ?>
                (<?= $product['total_sold'] ?> sold)
            </p>

        <?php endwhile; ?>

    </div>

    <!-- Low Stock -->

    <div class="analytics-card">

        <h3>Low Stock Alert</h3>

        <?php while($product = mysqli_fetch_assoc($low_stock)): ?>

            <p>

                <?= htmlspecialchars($product['product_name']) ?>

                <strong>
                <?= $product['stock_quantity'] ?>
                left
                </strong>

            </p>

        <?php endwhile; ?>

    </div>

</div>

<div class="analytics-card">

<h3>Recent Orders</h3>

<table class="admin-table">

<tr>
<th>ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php while($order = mysqli_fetch_assoc($recent_orders)): ?>

<tr>

<td>#<?= $order['order_id'] ?></td>

<td><?= htmlspecialchars($order['fullname']) ?></td>

<td>
₦<?= number_format($order['total_amount'],2) ?>
</td>

<td><?= ucfirst($order['status']) ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

<div class="analytics-card">

<h3>Newest Customers</h3>

<table class="admin-table">

<tr>
<th>Name</th>
<th>Email</th>
</tr>

<?php while($user = mysqli_fetch_assoc($recent_users)): ?>

<tr>

<td>
<?= htmlspecialchars($user['fullname']) ?>
</td>

<td>
<?= htmlspecialchars($user['email']) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>



<div class="quick-actions">

    <a href="add-product.php" class="btn btn-primary">
        Add Product
    </a>

    <a href="products.php" class="btn btn-secondary">
        Manage Products
    </a>

    <a href="users.php" class="btn btn-secondary">
        View Users
    </a>

</div>

</div>

</div>

</body>
</html>