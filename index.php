<?php

include("config/app.php");
include("config/database.php");
include("config/session.php");


$page = basename($_SERVER['PHP_SELF']);

/*
|--------------------------------------------------------------------------
| STORE STATISTICS
|--------------------------------------------------------------------------
*/

$product_count = 0;
$user_count = 0;
$review_count = 0;

$product_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products"
);

if ($product_result) {
    $product_count = mysqli_fetch_assoc($product_result)['total'];
}

$user_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM users"
);

if ($user_result) {
    $user_count = mysqli_fetch_assoc($user_result)['total'];
}

$review_result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM reviews"
);

if ($review_result) {
    $review_count = mysqli_fetch_assoc($review_result)['total'];
}

/*
|--------------------------------------------------------------------------
| REVIEW SUBMISSION
|--------------------------------------------------------------------------
*/

$success_message = "";
$error_message = "";

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['submit_review'])
    && isset($_SESSION['user_id'])
) {

    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if (
        !empty($comment)
        && $rating >= 1
        && $rating <= 5
    ) {

        $stmt = $conn->prepare(
            "INSERT INTO reviews (user_id, rating, comment)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "iis",
            $_SESSION['user_id'],
            $rating,
            $comment
        );

        if ($stmt->execute()) {
            $success_message =
                "Thank you! Your review has been submitted.";
        } else {
            $error_message =
                "Unable to submit review.";
        }

        $stmt->close();

    } else {

        $error_message =
            "Please enter a valid rating and review.";

    }
}

/*
|--------------------------------------------------------------------------
| FEATURED PRODUCTS
|--------------------------------------------------------------------------
*/

$products = mysqli_query(
    $conn,
    "SELECT *
     FROM products
     ORDER BY created_at DESC
     LIMIT 8"
);

/*
|--------------------------------------------------------------------------
| REVIEWS
|--------------------------------------------------------------------------
*/

$reviews = mysqli_query(
    $conn,
    "SELECT
        r.*,
        u.fullname
     FROM reviews r
     INNER JOIN users u
     ON r.user_id = u.user_id
     ORDER BY r.created_at DESC
     LIMIT 6"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
Zira Store | Smart Supermarket
</title>

<link rel="stylesheet"
href="css/style.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<!-- HERO -->

<section class="hero">

    <div class="hero-text fade-up">

        <span class="hero-badge">

            Modern Shopping Experience

        </span>

        <?php if(isset($_SESSION['user_id'])): ?>

            <h1>

                Welcome Back,
                <?= htmlspecialchars($_SESSION['user_name']) ?>

            </h1>

        <?php else: ?>

            <h1>

                Welcome To Zira Store

            </h1>

        <?php endif; ?>

        <p>

            Your trusted supermarket for groceries,
            dairy products, grains, snacks,
            beverages and household essentials.

        </p>

        <div class="hero-actions">

            <a href="pages/products.php"
               class="btn btn-primary">

                Browse Products

            </a>

            <?php if(!isset($_SESSION['user_id'])): ?>

                <a href="pages/register.php"
                   class="btn btn-secondary">

                    Create Account

                </a>

            <?php endif; ?>

        </div>

    </div>

</section>

<!-- WHY CHOOSE ZIRA STORE -->

<section class="features-section">

    <div class="section-header" >
        <h2>Why Shop With Us?</h2>
        <p>Everything you need for a modern supermarket experience.</p>
    </div>

    <div class="features-grid">

        <div class="feature-card">
            <div class="feature-icon">🛒</div>
            <h3>Easy Shopping</h3>
            <p>Browse products quickly and add items to your cart with ease.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Fast Service</h3>
            <p>Designed to make product discovery and ordering seamless.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🔒</div>
            <h3>Secure Accounts</h3>
            <p>Protected customer accounts and secure authentication system.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Affordable Prices</h3>
            <p>Competitive supermarket pricing across multiple product categories.</p>
        </div>

    </div>

</section>

<!-- FEATURED PRODUCTS -->

<section class="section-header">

    <h2>Featured Products</h2>

    <p>
        Explore some of our best-selling products.
    </p>

</section>

<div class="product-grid">

<?php if(mysqli_num_rows($products) > 0): ?>

<?php while($product = mysqli_fetch_assoc($products)): ?>

<div class="product-card fade-up">

    <div class="product-image">

        <img
        src="images/<?= htmlspecialchars($product['image']) ?>"
        alt="<?= htmlspecialchars($product['product_name']) ?>">

    </div>

    <div class="product-info">

        <div class="product-top">

            <h3>

                <?= htmlspecialchars($product['product_name']) ?>

            </h3>

            <span class="stock-badge">

                <?= $product['stock_quantity'] ?>

                In Stock

            </span>

        </div>

        <span class="category-tag">

            <?= htmlspecialchars($product['category']) ?>

        </span>

        <p>

            <?= htmlspecialchars($product['description']) ?>

        </p>

        <div class="product-bottom">

            <span class="price">

                ₦<?= number_format($product['price'],2) ?>

            </span>

            <a href="pages/cart.php?action=add&id=<?= $product['product_id'] ?>"
               class="btn btn-primary small-btn">

                Add To Cart

            </a>

        </div>

    </div>

</div>

<?php endwhile; ?>

<?php else: ?>

<p style="text-align:center">

No products available.

</p>

<?php endif; ?>

</div>

<!-- FEATURES -->

<section class="features-section">

    <div class="feature-box">

        ⚡ Fast Shopping

    </div>

    <div class="feature-box">

        🛒 Quality Products

    </div>

    <div class="feature-box">

        💰 Affordable Prices

    </div>

    <div class="feature-box">

        🔒 Secure Accounts

    </div>

</section>

<!-- REVIEWS -->

<section class="reviews-section">

    <div class="section-header">

        <h2>Drop Us a Review</h2>
        <p>We value your feedback</p>

    </div>

    <?php if($success_message): ?>

        <div class="success-banner">

            <?= $success_message ?>

        </div>

    <?php endif; ?>

    <?php if($error_message): ?>

        <div class="error-banner">

            <?= $error_message ?>

        </div>

    <?php endif; ?>

    <?php if(isset($_SESSION['user_id'])): ?>

    <form method="POST"
          class="review-form">

        <div class="form-group">

            <label>

                Rating

            </label>

            <select name="rating">

                <option value="5">

                    ★★★★★ Excellent

                </option>

                <option value="4">

                    ★★★★☆ Very Good

                </option>

                <option value="3">

                    ★★★☆☆ Good

                </option>

                <option value="2">

                    ★★☆☆☆ Fair

                </option>

                <option value="1">

                    ★☆☆☆☆ Poor

                </option>

            </select>

        </div>

        <div class="form-group">

            <textarea
            name="comment"
            rows="4"
            placeholder="Share your shopping experience..."
            required></textarea>

        </div>

        <button
        type="submit"
        name="submit_review"
        class="btn btn-primary">

            Submit Review

        </button>

    </form>

    <?php endif; ?>

    <div class="reviews-grid">

        <?php while($review = mysqli_fetch_assoc($reviews)): ?>

        <div class="review-card">

            <div class="review-top">

                <h4>

                    <?= htmlspecialchars($review['fullname']) ?>

                </h4>

                <span class="stars">

                    <?= str_repeat('★', $review['rating']) ?>

                </span>

            </div>

            <p>

                <?= htmlspecialchars($review['comment']) ?>

            </p>

            <small>

                <?= date(
                    "d M Y",
                    strtotime($review['created_at'])
                ) ?>

            </small>

        </div>

        <?php endwhile; ?>

    </div>

</section>

<!-- CTA -->

<section class="cta-section">

    <h2>

        Ready To Start Shopping?

    </h2>

    <p>

        Browse our catalogue and discover
        amazing supermarket deals.

    </p>

    <a href="pages/products.php"
       class="btn btn-primary">

        View All Products

    </a>

</section>

<?php include("includes/footer.php"); ?>

<script src="js/script.js"></script>

</body>
</html>