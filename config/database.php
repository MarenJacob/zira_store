<?php

$host = "127.0.0.1";
$port = "3307";
$user = "root";
$password = "";
$dbname = "zira_store";

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>