<?php

ini_set("display_errors", 1);
ini_set("display_startup_errors", 1);
error_reporting(E_ALL);

echo "PHP is running...<br>";

if (!extension_loaded("mysqli")) {
    die("ERROR: MySQLi extension is not enabled.");
}

echo "MySQLi is enabled...<br>";

require_once "includes/db.php";

echo "Database connection successful!";