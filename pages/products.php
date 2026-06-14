<?php
include("../config/app.php");
include("../config/database.php");
include("../config/session.php");
include("../includes/navbar.php");

$page = basename($_SERVER['PHP_SELF']);

/*
|--------------------------------------------------------------------------
| Search & Category Filter
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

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

if (!empty($category)) {

    $category_safe = mysqli_real_escape_string($conn, $category);

    $query .= "
        AND category = '$category_safe'
    ";
}

$query .= " ORDER BY product_name ASC";

$products = mysqli_query($conn, $query);

$product_count = mysqli_num_rows($products);

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

$categories = mysqli_query(
    $conn,
    "SELECT DISTINCT category
     FROM products
     WHERE category IS NOT NULL
     ORDER BY category ASC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Products | Zira Store</title>

    <link rel="stylesheet"
          href="../css/style.css">

</head>

<body>


<section class="page-header">

    <h1>Our Products</h1>

    <p>
        Browse our collection of quality supermarket products.
    </p>

</section>

<div class="products-container">

    <!-- Sidebar -->

    <aside class="filter-sidebar">

        <h3>Search & Filter</h3>

        <form method="GET" class="filter-form">

            <input
                type="text"
                name="search"
                placeholder="Search products..."
                value="<?= htmlspecialchars($search) ?>">

            <label>Category</label>

            <select name="category">
                </html>

                <option value="">
                    All Categories
                </option>

                <?php while($cat = mysqli_fetch_assoc($categories)): ?>

                    <option
                        value="<?= htmlspecialchars($cat['category']) ?>"
                        <?= ($category == $cat['category']) ? 'selected' : '' ?>>

                        <?= htmlspecialchars($cat['category']) ?>

                    </option>

                <?php endwhile; ?>

            </select>

            <button
                type="submit"
                class="btn btn-primary">

                Apply Filter

            </button>

            <a
                href="products.php"
                class="btn btn-secondary">

                Clear Filters

            </a>

        </form>

    </aside>

    <!-- Products Area -->

    <div class="products-content">

        <div class="results-bar">

            <h3>
                <?= $product_count ?> Product(s) Found
            </h3>

        </div>

        <div class="product-grid">

            <?php if($product_count > 0): ?>

                <?php while($product = mysqli_fetch_assoc($products)): ?>

                    <div class="product-card fade-up">

                        <div class="product-image">

                            <img
                                src="../images/<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['product_name']) ?>">

                        </div>

                        <div class="product-info">

                            <h3>
                                <?= htmlspecialchars($product['product_name']) ?>
                            </h3>

                            <span class="category-tag">

                                <?= htmlspecialchars($product['category']) ?>

                            </span>

                            <p>

                                <?= htmlspecialchars($product['description']) ?>

                            </p>

                            <?php if($product['stock_quantity'] > 20): ?>

                                <span class="stock-green">

                                    In Stock

                                </span>

                            <?php elseif($product['stock_quantity'] > 0): ?>

                                <span class="stock-orange">

                                    Low Stock

                                </span>

                            <?php else: ?>

                                <span class="stock-red">

                                    Out Of Stock

                                </span>

                            <?php endif; ?>

                            <div class="product-bottom">

                                <span class="price">

                                    ₦<?= number_format($product['price'], 2) ?>

                                </span>

                                <?php if($product['stock_quantity'] > 0): ?>

                                    <a
                                        href="cart.php?action=add&id=<?= $product['product_id'] ?>"
                                        class="btn btn-primary small-btn">

                                        Add To Cart

                                    </a>

                                <?php else: ?>

                                    <button
                                        class="btn btn-secondary small-btn"
                                        disabled>

                                        Unavailable

                                    </button>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="no-results">

                    <h3>No Products Found</h3>

                    <p>
                        Try adjusting your search or filter.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php include("../includes/footer.php"); ?>

<script src="../js/script.js"></script>

</body>