<?php

include("auth.php");
include("../config/session.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

$id = intval($_GET['id']);

if($_SERVER['REQUEST_METHOD']=="POST"){

$status = $_POST['status'];

mysqli_query(
$conn,
"UPDATE orders
 SET order_status='$status'
 WHERE order_id=$id"
);

header("Location: orders.php");
exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Update Order</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="admin-content">

<h1>Update Order Status</h1>

<form method="POST">

<select name="status">

<option>Pending</option>
<option>Processing</option>
<option>Delivered</option>
<option>Cancelled</option>

</select>

<button class="btn btn-primary">
Save
</button>

</form>

</div>

</body>
</html>