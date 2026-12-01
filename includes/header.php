<?php
require_once __DIR__ . "/auth.php";

$pageTitle = $pageTitle ?? "Power In the Field";
$currentPage = basename($_SERVER["PHP_SELF"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | PIF</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="navbar">
        <a href="index.php" class="logo">
            <span class="logo-icon">⚡</span>
            <span>PIF<span class="green">.</span></span>
        </a>

        <nav class="nav-links">
            <a href="index.php" class="<?= $currentPage == 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="locations.php" class="<?= $currentPage == 'locations.php' ? 'active' : '' ?>">Locations</a>
            <a href="status.php">Live Status</a>
        </nav>

        <div class="nav-buttons">
            <?php if (isLoggedIn()): ?>
                <a href="dashboard.php" class="btn btn-outline">Dashboard</a>
                <a href="logout.php" class="btn btn-primary">Log out</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Log in</a>
                <a href="register.php" class="btn btn-primary">Get started</a>
            <?php endif; ?>
        </div>

        <button class="menu-toggle" id="menuToggle">☰</button>
    </header>

    <main>