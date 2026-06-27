<?php

if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_ADDR'] === '127.0.0.1') {

    $host = "127.0.0.1";
    $port = "3307";
    $user = "root";
    $password = "";
    $dbname = "zira_store";

} else {

    $host = "sql311.infinityfree.com";
    $port = "3306";
    $user = "if0_42261126";
    $password = "cKSXCF35E5Br3Ig";
    $dbname = "if0_42261126_zira_store";
}

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>