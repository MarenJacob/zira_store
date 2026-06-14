<?php

include("../config/app.php");
include("../config/database.php");
include("../config/session.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);
/*
|--------------------------------------------------------------------------
| INITIALIZE CART
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/*
|--------------------------------------------------------------------------
| ADD TO CART
|--------------------------------------------------------------------------
*/

if (isset($_GET['action']) && $_GET['action'] === 'add') {

    $id = intval($_GET['id']);

    $res = mysqli_query(
        $conn,
        "SELECT * FROM products WHERE product_id = $id"
    );

    if ($row = mysqli_fetch_assoc($res)) {

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['qty']++;
        } else {
            $_SESSION['cart'][$id] = [
                'name' => $row['product_name'],
                'price' => $row['price'],
                'image' => $row['image'],
                'qty' => 1
            ];
        }
    }

    header("Location: cart.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| REMOVE ITEM
|--------------------------------------------------------------------------
*/

if (isset($_GET['action']) && $_GET['action'] === 'remove') {

    $id = intval($_GET['id']);

    unset($_SESSION['cart'][$id]);

    header("Location: cart.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| UPDATE QUANTITY
|--------------------------------------------------------------------------
*/

if (isset($_GET['action']) && $_GET['action'] === 'update') {

    $id = intval($_GET['id']);
    $qty = intval($_GET['qty']);

    if ($qty <= 0) {
        unset($_SESSION['cart'][$id]);
    } else {
        $_SESSION['cart'][$id]['qty'] = $qty;
    }

    header("Location: cart.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

if (
    isset($_GET['action']) &&
    $_GET['action'] === 'checkout' &&
    isset($_SESSION['user_id'])
) {

    $user_id = $_SESSION['user_id'];

    $total = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total += ($item['price'] * $item['qty']);
    }

    mysqli_query(
        $conn,
        "INSERT INTO orders(user_id,total_amount)
         VALUES($user_id,$total)"
    );

    $order_id = mysqli_insert_id($conn);

    foreach ($_SESSION['cart'] as $product_id => $item) {

        $qty = $item['qty'];
        $price = $item['price'];

        mysqli_query(
            $conn,
            "INSERT INTO order_items
            (order_id,product_id,quantity,price)
            VALUES
            ($order_id,$product_id,$qty,$price)"
        );

        mysqli_query(
            $conn,
            "UPDATE products
             SET stock_quantity = stock_quantity - $qty
             WHERE product_id = $product_id"
        );
    }

    $_SESSION['cart'] = [];

    $checkout_success =
    "Order placed successfully!";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cart - Zira Store</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<body>


<section class="page-header">

<h1>Your Shopping Cart</h1>
<p>Review your selected products</p>

</section>

<div class="cart-container">

<?php if (!empty($checkout_success)): ?>

    <div class="success-banner">
        <?= $checkout_success ?>
    </div>

<?php endif; ?>

<?php if (empty($_SESSION['cart'])): ?>

    <div class="empty-cart">

        <h3>Your cart is empty</h3>
        <p>Start shopping to add items</p>

        <a href="products.php"
           class="btn btn-primary">

            Browse Products

        </a>

    </div>

<?php else: ?>

<?php
$total = 0;
$vat_rate = 0.05;
?>

<table class="cart-table">

<thead>

<tr>

<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php foreach ($_SESSION['cart'] as $id => $item): ?>

<?php
$subtotal = $item['price'] * $item['qty'];
$total += $subtotal;
?>

<tr>

<td>

<img src="../images/<?= htmlspecialchars($item['image']) ?>"
width="50">

<?= htmlspecialchars($item['name']) ?>

</td>

<td>

₦<?= number_format($item['price'], 2) ?>

</td>

<td>

<div class="qty-controls">

<a href="cart.php?action=update&id=<?= $id ?>&qty=<?= $item['qty'] - 1 ?>">-</a>

<input type="text" value="<?= $item['qty'] ?>" readonly>

<a href="cart.php?action=update&id=<?= $id ?>&qty=<?= $item['qty'] + 1 ?>">+</a>

</div>

</td>

<td>

₦<?= number_format($subtotal, 2) ?>

</td>

<td>

<a href="cart.php?action=remove&id=<?= $id ?>"
class="remove-btn">

Remove

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<?php
$vat = $total * $vat_rate;
$grand_total = $total + $vat;
?>

<div class="cart-summary">

<h3>Subtotal: ₦<?= number_format($total, 2) ?></h3>

<h4>VAT (5%): ₦<?= number_format($vat, 2) ?></h4>

<h2>Total: ₦<?= number_format($grand_total, 2) ?></h2>

<a href="checkout.php"
class="btn btn-primary">

Proceed to Checkout

</a>

</div>

<?php endif; ?>

</div>

<?php include("../includes/footer.php"); ?>

</body>
</html>