<?php

$page = basename($_SERVER['PHP_SELF']);

$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $cart_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id=" . $_SESSION['user_id'];
    $cart_res = mysqli_query($conn, $cart_query);
    if ($cart_res) {
        $cart_count = mysqli_fetch_assoc($cart_res)['total'];
    }
}
/*
|--------------------------------------------------------------------------
| Search & Category Filter
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$query = "SELECT * FROM products WHERE 1=1";

if (!empty($search)) {

    $search_safe = mysqli_real_escape_string($conn, $search);

    $query .= "
        AND (
            product_name LIKE '%$search_safe%'
            OR description LIKE '%$search_safe%'
        )
    ";
}
?>

<header class="navbar">

    <!-- LOGO -->
    <div class="logo-wrap">
        <div class="logo-mark">Z</div>
        <div>
            <h2>Zira Store</h2>
        </div>
    </div>

    <!-- NAV LINKS -->
    <nav class="nav-links">

        <a class="<?= $page=='index.php'?'active':'' ?>" href="/zira_store/index.php">Home</a>

        <a class="<?= $page=='products.php'?'active':'' ?>" href="/zira_store/pages/products.php">Products</a>

        <a class="<?= $page=='cart.php'?'active':'' ?>" href="/zira_store/pages/cart.php">


        
            Cart
            <?php if($cart_count>0): ?>
                <span class="cart-count"><?= $cart_count ?></span>
            <?php endif; ?>
        </a>

        <!-- LOCATION -->
        <div class="location-wrapper">
            <span class="location-icon">📍</span>
            <div class="location-popup">
                Zira Store, Rayfield Jos
            </div>
        </div>

    </nav>

    <!-- SEARCH BAR -->
    <div class="nav-search">
        <form action="../pages/products.php" method="GET">
            <input type="text" name="search" placeholder="Search products...">
        </form>
    </div>

    <!-- USER AREA -->
    <div class="nav-right">

        <?php if(isset($_SESSION['user_id'])): ?>

        <div class="dropdown">

            <button class="dropdown-btn">
                My Account ☰
            </button>

            <div class="dropdown-menu">

                <a href="../pages/profile.php">Profile</a>
                <a href="../pages/orders.php">My Orders</a>
                <a href="../pages/cart.php">Cart</a>
                <a href="../logout.php">Logout</a>

            </div>

        </div>

        <?php else: ?>

        <a href="/zira_store/pages/login.php">Login</a>
        <a href="/zira_store/pages/register.php" class="btn btn-primary small-btn">Register</a>

        <?php endif; ?>

        <button id="themeToggle" class="theme-toggle">🌙</button>

    </div>

</header>