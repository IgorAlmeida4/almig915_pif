<?php

$host = "localhost";
$username = "almig915";
$password = "1234";
$database = "almig915_pifdb";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");