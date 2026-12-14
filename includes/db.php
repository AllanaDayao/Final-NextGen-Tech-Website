<?php
require __DIR__ . "/config.php";

// Create connection
$conn = new mysqli($server, $userid, $pw);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//select the database
$conn->select_db($db);
$conn->set_charset("utf8mb4");

// show all times in Boston time (the database stores UTC)
$conn->query("SET time_zone = '-05:00'");