<?php

include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {

    header("Location: ../pages/login.php");
    exit();
}

/* Update Status */

if(isset($_POST['update_status'])){

    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query(
        $conn,
        "UPDATE orders
        SET status='$status'
        WHERE order_id=$order_id"
    );
}

$query = "
SELECT
o.*,
u.fullname
FROM orders o
LEFT JOIN users u
ON o.user_id=u.user_id
ORDER BY o.order_id DESC
";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("sidebar.php"); ?>

<div style="margin-left:280px;padding:30px;">

<h1>Order Management</h1>

<table
border="1"
cellpadding="10"
width="100%"
style="border-collapse:collapse;">

<tr>
<th>ID</th>
<th>Customer</th>
<th>Amount</th>
<th>Payment</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

    <td><?= $row['order_id'] ?></td>

    <td><?= htmlspecialchars($row['fullname']) ?></td>

    <td>₦<?= number_format($row['total_amount'],2) ?></td>

    <td><?= htmlspecialchars($row['payment_method']) ?></td>

    <td><?= htmlspecialchars($row['status']) ?></td>

    <td><?= $row['order_date'] ?></td>

    <td>

    <a
    href="order_details.php?id=<?= $row['order_id'] ?>"
    class="btn btn-primary small-btn">

    View

    </a>

    <br><br>

    <form method="POST">

    <input
    type="hidden"
    name="order_id"
    value="<?= $row['order_id'] ?>">

    <select name="status">

    <option value="pending">Pending</option>
    <option value="processing">Processing</option>
    <option value="completed">Completed</option>
    <option value="cancelled">Cancelled</option>

    </select>

    <button
    name="update_status"
    class="btn btn-primary">

    Update

    </button>

    </form>

    </td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>