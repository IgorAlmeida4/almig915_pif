<?php
require_once "includes/auth.php";
require_once "includes/db.php";
requireLogin();

$pageTitle = "Dashboard";

$stmt = $conn->prepare("SELECT username, email, powercellBalance FROM User WHERE pk_user = ?");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include "includes/header.php";
?>

<section class="section page-header">
    <span class="section-label">YOUR ACCOUNT</span>
    <h1>Hi, <span class="green"><?= htmlspecialchars($user["username"]) ?></span></h1>
    <p><?= htmlspecialchars($user["email"]) ?></p>
</section>

<section class="section">
    <div class="station-status-summary">
        <div class="summary-card available-summary">
            <span class="summary-icon">🔋</span>
            <a href="buy-powercells.php" class="btn btn-primary btn-large" style="margin-top:25px;">
                Buy Powercells →
            </a>
            <div>
                <h2><?= (int)$user["powercellBalance"] ?></h2>
                <p>Powercells</p>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>