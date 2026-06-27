<?php

$host = "sql311.infinityfree.com";
$port = "3306";
$user = "if0_42261126";
$password = "cKSXCF35E5Br3Ig";
$dbname = "if0_42261126_zira_store";

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>