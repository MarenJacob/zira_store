<?php

require_once("auth.php");

/*
|--------------------------------------------------------------------------
| TOTAL REVENUE
|--------------------------------------------------------------------------
*/

$total_revenue = 0;

$revenue_query = mysqli_query(
    $conn,
    "SELECT SUM(total_amount) AS revenue
     FROM orders
     WHERE status='completed'"
);

if ($revenue_query) {

    $revenue_row = mysqli_fetch_assoc($revenue_query);

    if (
        isset($revenue_row['revenue']) &&
        !empty($revenue_row['revenue'])
    ) {
        $total_revenue = $revenue_row['revenue'];
    }
}

/*
|--------------------------------------------------------------------------
| TOP PRODUCTS
|--------------------------------------------------------------------------
*/

$top_products = mysqli_query(
    $conn,
    "SELECT
        product_name,
        total_sold,
        stock_quantity
     FROM products
     ORDER BY total_sold DESC
     LIMIT 10"
);

/*
|--------------------------------------------------------------------------
| MONTHLY SALES
|--------------------------------------------------------------------------
*/

$monthly_sales = mysqli_query(
    $conn,
    "SELECT
        MONTHNAME(order_date) AS month,
        SUM(total_amount) AS revenue
     FROM orders
     GROUP BY MONTH(order_date)
     ORDER BY MONTH(order_date)"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Sales Reports | Zira Admin</title>

<link rel="stylesheet"
href="../css/style.css">

</head>

<body>

<?php include("sidebar.php"); ?>

<div class="admin-content">

    <div class="page-header">

        <h1>📈 Sales Reports</h1>

        <p>
            Revenue analysis and product performance.
        </p>

    </div>

    <div class="dashboard-card">

        <h2>Total Revenue</h2>

        <h1>

            ₦<?php echo number_format($total_revenue, 2); ?>

        </h1>

    </div>

    <br>

    <div class="table-card">

        <h2>Top Selling Products</h2>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Product</th>
                    <th>Units Sold</th>
                    <th>Stock Left</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if (
                $top_products &&
                mysqli_num_rows($top_products) > 0
            ) {

                while (
                    $row = mysqli_fetch_assoc($top_products)
                ) {

                    ?>

                    <tr>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $row['product_name']
                            );
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $row['total_sold'];
                            ?>
                        </td>

                        <td>
                            <?php
                            echo $row['stock_quantity'];
                            ?>
                        </td>

                    </tr>

                    <?php
                }

            } else {

                ?>

                <tr>

                    <td colspan="3">

                        No product data available.

                    </td>

                </tr>

                <?php
            }

            ?>

            </tbody>

        </table>

    </div>

    <br>

    <div class="table-card">

        <h2>Monthly Revenue</h2>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Month</th>
                    <th>Revenue</th>

                </tr>

            </thead>

            <tbody>

            <?php

            if (
                $monthly_sales &&
                mysqli_num_rows($monthly_sales) > 0
            ) {

                while (
                    $month = mysqli_fetch_assoc($monthly_sales)
                ) {

                    ?>

                    <tr>

                        <td>

                            <?php
                            echo $month['month'];
                            ?>

                        </td>

                        <td>

                            ₦<?php
                            echo number_format(
                                $month['revenue'],
                                2
                            );
                            ?>

                        </td>

                    </tr>

                    <?php
                }

            } else {

                ?>

                <tr>

                    <td colspan="2">

                        No sales records found.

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