<?php

require_once("auth.php");

/*
|--------------------------------------------------------------------------
| FETCH USERS
|--------------------------------------------------------------------------
*/

$users = mysqli_query(
    $conn,
    "SELECT * FROM users ORDER BY user_id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Management | Zira Admin</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="admin-main">

    <div class="page-header">

        <h1>👥 User Management</h1>

        <p>
            View all registered customers and administrators.
        </p>

    </div>

    <div class="table-card">

        <table class="admin-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if ($users && mysqli_num_rows($users) > 0) {

                while ($user = mysqli_fetch_assoc($users)) {

                    $status = "Active";

                    if (
                        isset($user['account_status']) &&
                        !empty($user['account_status'])
                    ) {
                        $status = ucfirst($user['account_status']);
                    }

                    ?>

                    <tr>

                        <td>
                            <?php echo $user['user_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['fullname']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($user['phone']); ?>
                        </td>

                        <td>
                            <?php echo ucfirst($user['role']); ?>
                        </td>

                        <td>
                            <?php echo $status; ?>
                        </td>

                    </tr>

                    <?php
                }

            } else {

                ?>

                <tr>

                    <td colspan="6">

                        No users found.

                    </td>

                </tr>

                <?php
            }

            ?>

            </tbody>

        </table>

    </div>

</div>

</body>

</html>