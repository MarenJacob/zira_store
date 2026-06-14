<?php

include("../config/database.php");
include("../config/session.php");
include("../config/app.php");


$page = basename($_SERVER['PHP_SELF']);

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$order_id = intval($_GET['id']);

$order_query = mysqli_query(
$conn,
"SELECT *
FROM orders
WHERE order_id=$order_id"
);

$order = mysqli_fetch_assoc($order_query);

$items = mysqli_query(
$conn,
"SELECT
oi.*,
p.product_name,
p.image
FROM order_items oi
INNER JOIN products p
ON oi.product_id = p.product_id
WHERE oi.order_id=$order_id"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h1>
Order #<?= $order_id ?>
</h1>

<p>
Status:
<strong>
<?= ucfirst($order['status']) ?>
</strong>
</p>

<p>
Total:
<strong>
₦<?= number_format($order['total_amount'],2) ?>
</strong>
</p>

<hr>

<?php while($item=mysqli_fetch_assoc($items)): ?>

<div
style="
display:flex;
align-items:center;
gap:20px;
margin-bottom:20px;
">

<img
src="../images/<?= $item['image'] ?>"
width="80"
height="80"
style="border-radius:10px;object-fit:cover;">

<div>

<h3>
<?= htmlspecialchars($item['product_name']) ?>
</h3>

<p>
Quantity:
<?= $item['quantity'] ?>
</p>

<p>
₦<?= number_format($item['price_at_purchase'],2) ?>
</p>

</div>

</div>

<?php endwhile; ?>

</div>

</body>
</html>