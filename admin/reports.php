<?php

include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

if(!isset($_SESSION['user_role']) || $_SESSION['user_role']!='admin'){
    header("Location: ../pages/login.php");
    exit();
}

$total_revenue = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(total_amount) revenue
FROM orders
WHERE status='completed'"
)
);

$top_products = mysqli_query(
$conn,
"SELECT
product_name,
total_sold,
stock_quantity
FROM products
ORDER BY total_sold DESC
LIMIT 10"
);

$monthly_sales = mysqli_query(
$conn,
"SELECT
MONTHNAME(order_date) month,
SUM(total_amount) revenue
FROM orders
GROUP BY MONTH(order_date)"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Sales Reports</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("sidebar.php"); ?>

<div style="margin-left:280px;padding:30px;">

<h1>Sales Reports</h1>

<div class="product-card" style="padding:20px;margin-bottom:20px;">

<h2>
Total Revenue
</h2>

<h1>
₦<?= number_format($total_revenue['revenue'] ?? 0,2) ?>
</h1>

</div>

<h2>Top Selling Products</h2>

<table class="cart-table">

<tr>
<th>Product</th>
<th>Units Sold</th>
<th>Stock Left</th>
</tr>

<?php while($row=mysqli_fetch_assoc($top_products)): ?>

<tr>

<td><?= htmlspecialchars($row['product_name']) ?></td>

<td><?= $row['total_sold'] ?></td>

<td><?= $row['stock_quantity'] ?></td>

</tr>

<?php endwhile; ?>

</table>

<br><br>

<h2>Monthly Revenue</h2>

<table class="cart-table">

<tr>
<th>Month</th>
<th>Revenue</th>
</tr>

<?php while($month=mysqli_fetch_assoc($monthly_sales)): ?>

<tr>

<td><?= $month['month'] ?></td>

<td>
₦<?= number_format($month['revenue'],2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>