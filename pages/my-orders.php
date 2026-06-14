<?php

include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

$page = basename($_SERVER['PHP_SELF']);

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query(
$conn,
"SELECT *
FROM orders
WHERE user_id = $user_id
ORDER BY order_id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="container">

<h1>My Orders</h1>

<table class="cart-table">

<tr>
<th>Order ID</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>

<td>#<?= $row['order_id'] ?></td>

<td>
₦<?= number_format($row['total_amount'],2) ?>
</td>

<td>
<?= ucfirst($row['status']) ?>
</td>

<td>
<?= date(
'd M Y',
strtotime($row['order_date'])
) ?>
</td>

<td>

<a
class="btn btn-primary small-btn"
href="order_details.php?id=<?= $row['order_id'] ?>">

View

</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>