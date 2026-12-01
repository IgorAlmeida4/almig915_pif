<?php
require_once "includes/db.php";
$pageTitle = "Charging Station";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$station = null;
$ports = [];

if ($id) {
    $stmt = $conn->prepare("
        SELECT Station.name, Station.description,
               Location.pk_location, Location.name AS locationName
        FROM Station
        JOIN Location ON Location.pk_location = Station.fk_location_isInstalledAt
        WHERE Station.pk_station = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $station = $stmt->get_result()->fetch_assoc();

    if ($station) {
        $stmt = $conn->prepare("
            SELECT Port.pk_port, Port.portNumber,
                EXISTS (
                    SELECT 1 FROM Activation
                    WHERE Activation.fk_port_runsOn = Port.pk_port
                    AND NOW() < DATE_ADD(Activation.startDateTime,
                        INTERVAL Activation.durationMinutes MINUTE)
                ) AS occupied
            FROM Port
            WHERE Port.fk_station_belongsTo = ?
            ORDER BY Port.portNumber
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $ports = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        http_response_code(404);
    }
} else {
    http_response_code(404);
}

include "includes/header.php";
?>

<?php if (!$station): ?>
<section class="section error-page">
    <h1>Station not found</h1>
    <p>The requested charging station does not exist.</p>
    <a href="locations.php" class="btn btn-primary">Back to locations</a>
</section>
<?php else:
    $occupiedPorts = array_sum(array_column($ports, "occupied"));
    $availablePorts = count($ports) - $occupiedPorts;
?>

<section class="section page-header">
    <a href="location.php?id=<?= (int)$station["pk_location"] ?>" class="back-link">
        ← Back to <?= htmlspecialchars($station["locationName"]) ?>
    </a>
    <span class="section-label">CHARGING STATION</span>
    <h1><?= htmlspecialchars($station["name"]) ?></h1>
    <p><?= htmlspecialchars($station["description"]) ?></p>
    <div class="station-location-header">
        <span>📍 <?= htmlspecialchars($station["locationName"]) ?></span>
    </div>
</section>

<section class="section">
    <div class="station-status-summary">
        <div class="summary-card">
            <span class="summary-icon">🔌</span>
            <div><h2><?= count($ports) ?></h2><p>Total ports</p></div>
        </div>
        <div class="summary-card available-summary">
            <span class="summary-icon">🟢</span>
            <div><h2><?= $availablePorts ?></h2><p>Available</p></div>
        </div>
        <div class="summary-card occupied-summary">
            <span class="summary-icon">🔴</span>
            <div><h2><?= $occupiedPorts ?></h2><p>Occupied</p></div>
        </div>
    </div>

    <div class="section-heading">
        <div>
            <span class="section-label">PORT OVERVIEW</span>
            <h2>Select a port</h2>
            <p>Check which USB ports are currently available.</p>
        </div>
    </div>

    <div class="ports-grid">
        <?php foreach ($ports as $port):
            $status = $port["occupied"] ? "occupied" : "available"; ?>
        <div class="port-card <?= $status ?>">
            <div class="port-card-top">
                <span class="port-number">PORT <?= (int)$port["portNumber"] ?></span>
                <span class="port-status-dot"></span>
            </div>
            <div class="port-card-icon">🔌</div>
            <h3>USB Port <?= (int)$port["portNumber"] ?></h3>
            <p class="port-status-text"><?= ucfirst($status) ?></p>
            <?php if ($status === "available"): ?>
                <a href="login.php" class="port-action">Log in to activate →</a>
            <?php else: ?>
                <span class="port-action disabled">Currently in use</span>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="port-legend">
        <div><span class="legend-dot available-dot"></span> Available</div>
        <div><span class="legend-dot occupied-dot"></span> Occupied</div>
    </div>
</section>

<?php endif; ?>
<?php include "includes/footer.php"; ?>