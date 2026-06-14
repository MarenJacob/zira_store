<?php
include("../config/database.php");
include("../config/session.php");
include("../config/app.php");

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

$users = mysqli_query(
$conn,
"SELECT * FROM users ORDER BY user_id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include("sidebar.php"); ?>

<div style="margin-left:280px;padding:30px;">

<h1>User Management</h1>

<table class="cart-table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Role</th>
<th>Status</th>
</tr>

<?php while($user=mysqli_fetch_assoc($users)): ?>

<tr>

<td><?= $user['user_id'] ?></td>

<td><?= htmlspecialchars($user['fullname']) ?></td>

<td><?= htmlspecialchars($user['email']) ?></td>

<td><?= htmlspecialchars($user['phone']) ?></td>

<td><?= ucfirst($user['role']) ?></td>

<td>
<?= ucfirst($user['account_status'] ?? 'active') ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>