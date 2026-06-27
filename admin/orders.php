<?php

require_once("auth.php");

/*
|--------------------------------------------------------------------------
| UPDATE ORDER STATUS
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['update_status'])
) {

    $order_id = (int)$_POST['order_id'];

    $status = mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    mysqli_query(
        $conn,
        "UPDATE orders
         SET status='$status'
         WHERE order_id=$order_id"
    );

    header("Location: orders.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| FETCH ORDERS
|--------------------------------------------------------------------------
*/

$orders_query = mysqli_query(
    $conn,
    "SELECT
        o.*,
        u.fullname
     FROM orders o
     LEFT JOIN users u
     ON o.user_id = u.user_id
     ORDER BY o.order_id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Order Management | Zira Admin</title>

<link rel="stylesheet" href="../css/style.css">

<style>

.admin-main{
    margin-left:270px;
    padding:30px;
}

.page-header{
    margin-bottom:25px;
}

.page-header h1{
    margin:0;
}

.orders-card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.admin-table{
    width:100%;
    border-collapse:collapse;
}

.admin-table th{
    background:#0f172a;
    color:#fff;
    padding:15px;
    text-align:left;
}

.admin-table td{
    padding:15px;
    border-bottom:1px solid #eee;
}

.status-badge{
    padding:8px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.pending{
    background:#fef3c7;
    color:#92400e;
}

.processing{
    background:#dbeafe;
    color:#1d4ed8;
}

.completed{
    background:#dcfce7;
    color:#15803d;
}

.cancelled{
    background:#fee2e2;
    color:#b91c1c;
}

.status-form{
    display:flex;
    flex-direction:column;
    gap:8px;
}

.status-form select{
    padding:8px;
    border:1px solid #ddd;
    border-radius:8px;
}

.empty-state{
    padding:30px;
    text-align:center;
}

@media(max-width:768px){

    .admin-main{
        margin-left:0;
        padding:20px;
    }

    .admin-table{
        font-size:13px;
    }

}

</style>

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="admin-main">

    <div class="page-header">

        <h1>🛒 Order Management</h1>

        <p>
            Manage customer orders and update statuses.
        </p>

    </div>

    <div class="orders-card">

        <?php if($orders_query && mysqli_num_rows($orders_query) > 0){ ?>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($orders_query)){ ?>

            <tr>

                <td>

                    #<?php echo $row['order_id']; ?>

                </td>

                <td>

                    <?php

                    if (!empty($row['fullname'])) {
                        echo htmlspecialchars($row['fullname']);
                    } else {
                        echo "Guest";
                    }

                    ?>

                </td>

                <td>

                    ₦<?php echo number_format($row['total_amount'],2); ?>

                </td>

                <td>

                    <?php echo htmlspecialchars($row['payment_method']); ?>

                </td>

                <td>

                    <span class="status-badge <?php echo $row['status']; ?>">

                        <?php echo ucfirst($row['status']); ?>

                    </span>

                </td>

                <td>

                    <?php
                    echo date(
                        "d M Y",
                        strtotime($row['order_date'])
                    );
                    ?>

                </td>

                <td>

                    <a
                        href="order_details.php?id=<?php echo $row['order_id']; ?>"
                        class="btn btn-primary small-btn">

                        View

                    </a>

                    <br><br>

                    <form
                        method="POST"
                        class="status-form">

                        <input
                            type="hidden"
                            name="order_id"
                            value="<?php echo $row['order_id']; ?>">

                        <select name="status">

                            <option value="pending">
                                Pending
                            </option>

                            <option value="processing">
                                Processing
                            </option>

                            <option value="completed">
                                Completed
                            </option>

                            <option value="cancelled">
                                Cancelled
                            </option>

                        </select>

                        <button
                            type="submit"
                            name="update_status"
                            class="btn btn-primary">

                            Update

                        </button>

                    </form>

                </td>

            </tr>

            <?php } ?>

            </tbody>

        </table>

        <?php } else { ?>

        <div class="empty-state">

            <h3>No Orders Found</h3>

            <p>
                Orders will appear here when customers checkout.
            </p>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>