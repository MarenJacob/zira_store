<?php

include("../config/database.php");
include("../config/session.php");
include("../config/app.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(empty($_SESSION['cart'])){
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$user_query = mysqli_query(
$conn,
"SELECT * FROM users WHERE user_id=$user_id"
);

$user = mysqli_fetch_assoc($user_query);

$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

if($_SERVER['REQUEST_METHOD']=="POST"){

    $address = mysqli_real_escape_string(
        $conn,
        $_POST['address']
    );

    $payment_method = mysqli_real_escape_string(
        $conn,
        $_POST['payment_method']
    );

    mysqli_query(
    $conn,
    "INSERT INTO orders
    (
        user_id,
        total_amount,
        payment_method,
        delivery_address,
        status
    )
    VALUES
    (
        '$user_id',
        '$total',
        '$payment_method',
        '$address',
        'pending'
    )"
    );

    $order_id = mysqli_insert_id($conn);

    foreach($_SESSION['cart'] as $product_id => $item){

        mysqli_query(
        $conn,
        "INSERT INTO order_items
        (
            order_id,
            product_id,
            quantity,
            price_at_purchase
        )
        VALUES
        (
            '$order_id',
            '$product_id',
            '".$item['qty']."',
            '".$item['price']."'
        )"
        );

        mysqli_query(
        $conn,
        "UPDATE products
        SET stock_quantity = stock_quantity - ".$item['qty']."
        WHERE product_id = $product_id"
        );

        mysqli_query(
        $conn,
        "UPDATE products
        SET total_sold = total_sold + ".$item['qty']."
        WHERE product_id = $product_id"
        );
    }

    unset($_SESSION['cart']);

    header("Location: my_orders.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

<h1>Checkout</h1>

<form method="POST">

<p>

<label>Delivery Address</label>

<textarea
name="address"
required
rows="5"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>

</p>

<p>

<label>Payment Method</label>

<select name="payment_method">

<option value="Cash On Delivery">
Cash On Delivery
</option>

<option value="Bank Transfer">
Bank Transfer
</option>

</select>

</p>

<h2>Total: ₦<?= number_format($total,2) ?></h2>

<button class="btn btn-primary">
Place Order
</button>

</form>

</div>

</body>
</html>