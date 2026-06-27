<?php

/*
|--------------------------------------------------------------------------
| ZIRA STORE ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
*/

require_once("../config/session.php");
require_once("../config/database.php");

/*
|--------------------------------------------------------------------------
| USER MUST BE LOGGED IN
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| NORMALIZE ROLE VARIABLES
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['role']) && isset($_SESSION['user_role'])) {
    $_SESSION['role'] = $_SESSION['user_role'];
}

if (!isset($_SESSION['user_role']) && isset($_SESSION['role'])) {
    $_SESSION['user_role'] = $_SESSION['role'];
}

/*
|--------------------------------------------------------------------------
| ADMIN ACCESS ONLY
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION['role'])) {
    header("Location: ../pages/login.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| ADMIN VARIABLES
|--------------------------------------------------------------------------
*/

$admin_id = $_SESSION['user_id'];

if (isset($_SESSION['user_name'])) {
    $admin_name = $_SESSION['user_name'];
} else {
    $admin_name = "Administrator";
}

$admin_role = $_SESSION['role'];

?>