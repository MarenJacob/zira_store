<?php
include("../config/app.php");
include("../config/session.php");

$page = basename($_SERVER['PHP_SELF']);

$order_id = $_GET['id'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>

<title>Order Successful</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="container">

<h1>Order Successful 🎉</h1>

<p>

Your order has been received.

</p>

<p>

Order Number:

<strong>

#<?= $order_id ?>

</strong>

</p>

<a href="my-orders.php"
class="btn btn-primary">

View Orders

</a>

</div>

</body>
</html>