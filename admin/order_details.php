<?php
include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

if(!isset($_SESSION['user_role']) || $_SESSION['user_role']!='admin'){
    header("Location: ../pages/login.php");
    exit();
}

$order_id = intval($_GET['id']);

$order = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT
o.*,
u.fullname,
u.email,
u.phone
FROM orders o
INNER JOIN users u
ON o.user_id=u.user_id
WHERE o.order_id=$order_id"
)
);

$items = mysqli_query(
$conn,
"SELECT
oi.*,
p.product_name,
p.image
FROM order_items oi
INNER JOIN products p
ON oi.product_id=p.product_id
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

<?php include("sidebar.php"); ?>

<div style="margin-left:280px;padding:30px;">

<h1>Order #<?= $order_id ?></h1>

<div class="product-card" style="padding:20px;margin-bottom:25px;">

<h3>Customer Information</h3>

<p><strong>Name:</strong> <?= htmlspecialchars($order['fullname']) ?></p>

<p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>

<p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>

<p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>

<p><strong>Payment:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>

<p><strong>Total:</strong> ₦<?= number_format($order['total_amount'],2) ?></p>

<p><strong>Address:</strong><br>
<?= nl2br(htmlspecialchars($order['delivery_address'])) ?>
</p>

</div>

<h2>Order Items</h2>

<table class="cart-table">

<tr>
<th>Image</th>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>
</tr>

<?php while($item=mysqli_fetch_assoc($items)): ?>

<tr>

<td>
<img
src="../images/<?= $item['image'] ?>"
width="70">
</td>

<td>
<?= htmlspecialchars($item['product_name']) ?>
</td>

<td>
<?= $item['quantity'] ?>
</td>

<td>
₦<?= number_format($item['price_at_purchase'],2) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>