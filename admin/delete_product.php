<?php

include("../config/database.php");
include("../config/session.php");


if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_SESSION['user_role']) ||
    $_SESSION['user_role'] !== 'admin') {

    header("Location: ../pages/login.php");
    exit();
}

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    mysqli_query(
        $conn,
        "DELETE FROM products WHERE product_id=$id"
    );
}

header("Location: products.php");
exit();
?>