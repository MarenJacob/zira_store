<?php

require_once("auth.php");

$current_page = basename($_SERVER['PHP_SELF']);

$admin_name = "Administrator";

if (
    isset($_SESSION['user_name']) &&
    !empty($_SESSION['user_name'])
) {
    $admin_name = $_SESSION['user_name'];
}

$avatar_letter = strtoupper(substr($admin_name, 0, 1));

?>

<div class="admin-sidebar">

    <div class="admin-brand">

        <div class="admin-logo">
            Z
        </div>

        <h2>Zira Admin</h2>

        <p>
            Supermarket Management System
        </p>

    </div>

    <nav class="admin-menu">

        <a
            href="index.php"
            class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">

            <span>📊</span>
            Dashboard

        </a>

        <a
            href="products.php"
            class="<?php echo (($current_page == 'products.php') || ($current_page == 'product_form.php')) ? 'active' : ''; ?>">

            <span>📦</span>
            Products

        </a>

        <a
            href="orders.php"
            class="<?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>">

            <span>🛒</span>
            Orders

        </a>

        <a
            href="users.php"
            class="<?php echo ($current_page == 'users.php') ? 'active' : ''; ?>">

            <span>👥</span>
            Users

        </a>

        <a
            href="reports.php"
            class="<?php echo ($current_page == 'reports.php') ? 'active' : ''; ?>">

            <span>📈</span>
            Reports

        </a>

        <hr>

        <a href="../index.php">

            <span>🏠</span>
            Store Front

        </a>

        <a href="../logout.php">

            <span>🚪</span>
            Logout

        </a>

    </nav>

    <div class="admin-user">

        <div class="admin-avatar">

            <?php echo $avatar_letter; ?>

        </div>

        <h4>

            <?php echo htmlspecialchars($admin_name); ?>

        </h4>

        <small>

            Administrator

        </small>

    </div>

</div>

<style>

.admin-sidebar{
    position:fixed;
    left:0;
    top:0;
    width:270px;
    height:100vh;
    overflow-y:auto;
    background:#0f172a;
    color:#fff;
    z-index:1000;
    box-shadow:4px 0 20px rgba(0,0,0,.15);
}

.admin-brand{
    text-align:center;
    padding:30px 20px;
    border-bottom:1px solid rgba(255,255,255,.08);
}

.admin-logo{
    width:60px;
    height:60px;
    margin:0 auto 15px;
    border-radius:50%;
    background:#00d4ff;
    color:#000;
    font-size:24px;
    font-weight:bold;
    display:flex;
    align-items:center;
    justify-content:center;
}

.admin-brand h2{
    margin:0;
    color:#00d4ff;
}

.admin-brand p{
    margin-top:8px;
    color:#94a3b8;
    font-size:13px;
}

.admin-menu{
    padding:15px 0;
}

.admin-menu a{
    display:flex;
    align-items:center;
    gap:12px;
    padding:15px 25px;
    color:#e2e8f0;
    text-decoration:none;
    transition:0.3s;
}

.admin-menu a:hover{
    background:#1e293b;
    padding-left:35px;
}

.admin-menu a.active{
    background:#00d4ff;
    color:#000;
    font-weight:600;
}

.admin-menu hr{
    border:none;
    border-top:1px solid rgba(255,255,255,.08);
    margin:15px 20px;
}

.admin-user{
    padding:25px;
    text-align:center;
    border-top:1px solid rgba(255,255,255,.08);
    margin-top:20px;
}

.admin-avatar{
    width:70px;
    height:70px;
    margin:0 auto 10px;
    border-radius:50%;
    background:#00d4ff;
    color:#000;
    font-size:26px;
    font-weight:bold;
    display:flex;
    align-items:center;
    justify-content:center;
}

.admin-user h4{
    margin:10px 0 5px;
}

.admin-user small{
    color:#94a3b8;
}

@media(max-width:768px){

    .admin-sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

}

</style>