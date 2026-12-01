<?php
require_once "includes/auth.php";
require_once "includes/db.php";
requireLogin();

$pageTitle = "Buy Powercells";
$userId = (int)$_SESSION["user_id"];
$error = "";

$success = $_SESSION["flash_success"] ?? "";
unset($_SESSION["flash_success"]);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // A quick-pack button wins over the custom amount field
    $raw = trim($_POST["pack"] ?? $_POST["amount"] ?? "");

    if (!csrfValid()) {
        $error = "Your session expired. Please try again.";
    } elseif (!preg_match('/^\d{1,3}([.,]\d{1,2})?$/', $raw)) {
        $error = "Please enter a valid amount in euros, for example 5 or 7.50.";
    } else {
        // Work in cents to avoid float rounding issues
        $parts = explode(".", str_replace(",", ".", $raw));
        $cents = ((int)$parts[0]) * 100
               + (isset($parts[1]) ? (int)str_pad($parts[1], 2, "0") : 0);

        if ($cents < 100) {
            $error = "The minimum purchase is €1.00.";
        } elseif ($cents > 10000) {
            $error = "The maximum purchase is €100.00.";
        } elseif ($cents % 10 !== 0) {
            $error = "Amounts must be in steps of €0.10 (1 Powercell = €0.10).";
        } else {
            $powercells = intdiv($cents, 10);
            $amountEuro = number_format($cents / 100, 2, ".", "");

            $conn->begin_transaction();
            try {
                $stmt = $conn->prepare("
                    INSERT INTO Purchase (amountEuro, powercells, fk_user_isMadeBy)
                    VALUES (?, ?, ?)
                ");
                $stmt->bind_param("sii", $amountEuro, $powercells, $userId);
                $stmt->execute();

                $stmt = $conn->prepare("
                    UPDATE User SET powercellBalance = powercellBalance + ?
                    WHERE pk_user = ?
                ");
                $stmt->bind_param("ii", $powercells, $userId);
                $stmt->execute();

                $conn->commit();

                $_SESSION["flash_success"] =
                    "Purchase complete! You bought $powercells Powercells for €$amountEuro.";
                header("Location: buy-powercells.php");
                exit;
            } catch (Throwable $e) {
                $conn->rollback();
                $error = "Something went wrong with your purchase. You were not charged.";
            }
        }
    }
}

// Current balance
$stmt = $conn->prepare("SELECT powercellBalance FROM User WHERE pk_user = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$balance = (int)$stmt->get_result()->fetch_assoc()["powercellBalance"];

// Purchase history
$stmt = $conn->prepare("
    SELECT purchaseDateTime, amountEuro, powercells
    FROM Purchase
    WHERE fk_user_isMadeBy = ?
    ORDER BY purchaseDateTime DESC, pk_purchase DESC
    LIMIT 20
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$purchases = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include "includes/header.php";
?>

<section class="section page-header">
    <span class="section-label">POWERCELLS</span>
    <h1>Buy <span class="green">Powercells.</span></h1>
    <p>1 Powercell = €0.10. Powercells are used to activate charging ports.</p>
</section>

<section class="section">
    <div class="station-status-summary">
        <div class="summary-card available-summary">
            <span class="summary-icon">🔋</span>
            <div>
                <h2><?= $balance ?></h2>
                <p>Your Powercells</p>
            </div>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" class="buy-form">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

        <div class="section-heading">
            <div>
                <span class="section-label">QUICK PACKS</span>
                <h2>Choose a pack</h2>
            </div>
        </div>

        <div class="packs-grid">
            <?php foreach ([5 => 50, 10 => 100, 20 => 200, 50 => 500] as $euro => $cells): ?>
                <button type="submit" name="pack" value="<?= $euro ?>" class="pack-card">
                    <span class="pack-cells"><?= $cells ?></span>
                    <span class="pack-label">Powercells</span>
                    <span class="pack-price">€<?= $euro ?>.00</span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="section-heading custom-heading">
            <div>
                <span class="section-label">CUSTOM AMOUNT</span>
                <h2>Or enter your own</h2>
            </div>
        </div>

        <div class="custom-amount">
            <div class="form-group">
                <label for="amount">Amount in euros (€1 – €100)</label>
                <input type="text" id="amount" name="amount" inputmode="decimal"
                       placeholder="e.g. 7.50">
            </div>
            <button type="submit" class="btn btn-primary btn-large">Buy →</button>
        </div>
    </form>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="section-label">HISTORY</span>
            <h2>Your purchases</h2>
        </div>
    </div>

    <?php if (!$purchases): ?>
        <p class="muted">You haven't bought any Powercells yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Date</th><th>Amount</th><th>Powercells</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($purchases as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p["purchaseDateTime"]) ?></td>
                            <td>€<?= htmlspecialchars(number_format((float)$p["amountEuro"], 2)) ?></td>
                            <td class="green">+<?= (int)$p["powercells"] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include "includes/footer.php"; ?>