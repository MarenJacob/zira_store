<?php

require_once("auth.php");

/*
|--------------------------------------------------------------------------
| DASHBOARD COUNTS
|--------------------------------------------------------------------------
*/

$products = 0;
$users = 0;
$orders = 0;
$revenue = 0;

/* Products */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products"
);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $products = $row['total'];
}

/* Users */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $users = $row['total'];
}

/* Orders */

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM orders"
);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $orders = $row['total'];
}

/* Revenue */

$result = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS total FROM orders"
);

if ($result) {
    $row = mysqli_fetch_assoc($result);

    if (!empty($row['total'])) {
        $revenue = $row['total'];
    }
}

/*
|--------------------------------------------------------------------------
| LOW STOCK
|--------------------------------------------------------------------------
*/

$low_stock = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     ORDER BY stock_quantity ASC
     LIMIT 5"
);

/*
|--------------------------------------------------------------------------
| RECENT ORDERS
|--------------------------------------------------------------------------
*/

$recent_orders = mysqli_query(
    $conn,
    "SELECT
        o.*,
        u.fullname
     FROM orders o
     LEFT JOIN users u
     ON o.user_id = u.user_id
     ORDER BY o.order_id DESC
     LIMIT 5"
);

/*
|--------------------------------------------------------------------------
| RECENT USERS
|--------------------------------------------------------------------------
*/

$recent_users = mysqli_query(
    $conn,
    "SELECT *
     FROM users
     ORDER BY user_id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Zira Admin Dashboard</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.admin-main{
    margin-left:270px;
    padding:30px;
}

.dashboard-cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.dashboard-card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.dashboard-card h2{
    margin:0;
    font-size:32px;
}

.dashboard-card p{
    margin-top:10px;
    color:#666;
}

.analytics-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-bottom:30px;
}

.analytics-card{
    background:#fff;
    border-radius:18px;
    padding:20px;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.analytics-card h3{
    margin-bottom:15px;
}

.admin-table{
    width:100%;
    border-collapse:collapse;
}

.admin-table th{
    background:#00d4ff;
    color:#fff;
    padding:12px;
}

.admin-table td{
    padding:12px;
    border-bottom:1px solid #eee;
}

.quick-actions{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-top:25px;
}

@media(max-width:768px){

    .admin-main{
        margin-left:0;
        padding:20px;
    }

    .analytics-grid{
        grid-template-columns:1fr;
    }

}

</style>

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="admin-main">

    <h1>📊 Dashboard</h1>

    <div class="dashboard-cards">

        <div class="dashboard-card">
            <h2><?php echo $products; ?></h2>
            <p>Total Products</p>
        </div>

        <div class="dashboard-card">
            <h2><?php echo $users; ?></h2>
            <p>Total Customers</p>
        </div>

        <div class="dashboard-card">
            <h2><?php echo $orders; ?></h2>
            <p>Total Orders</p>
        </div>

        <div class="dashboard-card">
            <h2>₦<?php echo number_format($revenue,2); ?></h2>
            <p>Total Revenue</p>
        </div>

    </div>

    <div class="analytics-grid">

        <div class="analytics-card">

            <h3>📦 Low Stock Products</h3>

            <?php

            if ($low_stock && mysqli_num_rows($low_stock) > 0) {

                while ($product = mysqli_fetch_assoc($low_stock)) {

                    echo "<p><strong>" .
                    htmlspecialchars($product['product_name']) .
                    "</strong> — " .
                    $product['stock_quantity'] .
                    " remaining</p>";
                }

            } else {

                echo "<p>No products found.</p>";
            }

            ?>

        </div>

        <div class="analytics-card">

            <h3>👥 New Customers</h3>

            <?php

            if ($recent_users && mysqli_num_rows($recent_users) > 0) {

                while ($user = mysqli_fetch_assoc($recent_users)) {

                    echo "<p>" .
                    htmlspecialchars($user['fullname']) .
                    "</p>";
                }

            } else {

                echo "<p>No customers yet.</p>";
            }

            ?>

        </div>

    </div>

    <div class="analytics-card">

        <h3>🛒 Recent Orders</h3>

        <table class="admin-table">

            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Total</th>
                <th>Status</th>
            </tr>

            <?php

            if ($recent_orders && mysqli_num_rows($recent_orders) > 0) {

                while ($order = mysqli_fetch_assoc($recent_orders)) {

                    ?>

                    <tr>

                        <td>
                            #<?php echo $order['order_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($order['fullname']); ?>
                        </td>

                        <td>
                            ₦<?php echo number_format($order['total_amount'],2); ?>
                        </td>

                        <td>
                            <?php echo ucfirst($order['status']); ?>
                        </td>

                    </tr>

                    <?php
                }

            } else {

                ?>

                <tr>
                    <td colspan="4">
                        No orders available.
                    </td>
                </tr>

                <?php
            }

            ?>

        </table>

    </div>

    <div class="quick-actions">

        <a href="product_form.php" class="btn btn-primary">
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

</body>
</html>