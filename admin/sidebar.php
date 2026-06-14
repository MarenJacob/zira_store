<?php

include("../config/session.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>

.admin-layout{
    display:flex;
}

.admin-sidebar{
    width:260px;
    min-height:100vh;
    background:#0f172a;
    color:white;
    position:fixed;
    left:0;
    top:0;
    overflow-y:auto;
}

.admin-brand{
    padding:25px;
    border-bottom:1px solid rgba(255,255,255,.1);
    text-align:center;
}

.admin-brand h2{
    margin:0;
    color:#00d4ff;
}

.admin-brand p{
    font-size:13px;
    color:#cbd5e1;
    margin-top:5px;
}

.admin-menu{
    padding:20px 0;
}

.admin-menu a{
    display:block;
    padding:14px 25px;
    color:white;
    text-decoration:none;
    transition:.3s;
}

.admin-menu a:hover{
    background:#1e293b;
    padding-left:35px;
}

.admin-menu a.active{
    background:#00d4ff;
    color:#000;
    font-weight:bold;
}

.admin-content{
    margin-left:260px;
    width:calc(100% - 260px);
}

.admin-user{
    padding:20px;
    border-top:1px solid rgba(255,255,255,.1);
    margin-top:20px;
}

.admin-user small{
    color:#94a3b8;
}

</style>

<div class="admin-sidebar">

    <div class="admin-brand">
        <h2>Zira Admin</h2>
        <p>Management Dashboard</p>
    </div>

    <div class="admin-menu">

        <a href="index.php"
           class="<?= ($current_page=='index.php') ? 'active' : '' ?>">
           📊 Dashboard
        </a>

        <a href="products.php"
           class="<?= ($current_page=='products.php' || $current_page=='product_form.php') ? 'active' : '' ?>">
           📦 Products
        </a>
        
        <a href="reports.php"
            class="<?= ($current_page=='reports.php') ? 'active' : '' ?>">
            📈 Reports
        </a>

        <a href="orders.php"
           class="<?= ($current_page=='orders.php') ? 'active' : '' ?>">
           🛒 Orders
        </a>

        <a href="users.php"
           class="<?= ($current_page=='users.php') ? 'active' : '' ?>">
           👥 Users
        </a>

        <a href="../index.php">
           🏠 Store Front
        </a>

        <a href="../logout.php">
           🚪 Logout
        </a>

    </div>

    <div class="admin-user">

        <strong>
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?>
        </strong>

        <br>

        <small>
            Administrator
        </small>

    </div>

</div>