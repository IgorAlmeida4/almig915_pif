<?php
require_once "includes/db.php";
$pageTitle = "Location";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$location = null;
$stations = [];

if ($id) {
    $stmt = $conn->prepare(
        "SELECT pk_location, name, description FROM Location WHERE pk_location = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $location = $stmt->get_result()->fetch_assoc();

    if ($location) {
        $stmt = $conn->prepare("
            SELECT
                Station.pk_station,
                Station.name,
                Station.description,
                COUNT(Port.pk_port) AS portCount,
                COALESCE(SUM(CASE WHEN EXISTS (
                    SELECT 1 FROM Activation
                    WHERE Activation.fk_port_runsOn = Port.pk_port
                    AND NOW() < DATE_ADD(Activation.startDateTime,
                        INTERVAL Activation.durationMinutes MINUTE)
                ) THEN 1 ELSE 0 END), 0) AS occupiedCount
            FROM Station
            LEFT JOIN Port ON Port.fk_station_belongsTo = Station.pk_station
            WHERE Station.fk_location_isInstalledAt = ?
            GROUP BY Station.pk_station, Station.name, Station.description
            ORDER BY Station.pk_station
        ");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        http_response_code(404);
    }
} else {
    http_response_code(404);
}

include "includes/header.php";
?>

<?php if (!$location): ?>
<section class="section error-page">
    <h1>Location not found</h1>
    <p>The requested location does not exist.</p>
    <a href="locations.php" class="btn btn-primary">Back to locations</a>
</section>
<?php else: ?>

<section class="section page-header">
    <a href="locations.php" class="back-link">← Back to locations</a>
    <span class="section-label">LOCATION DETAILS</span>
    <h1><?= htmlspecialchars($location["name"]) ?></h1>
    <p><?= htmlspecialchars($location["description"]) ?></p>
    <div class="location-meta-header">
        <span>⚡ <?= count($stations) ?> charging stations</span>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="section-label">CHARGING NETWORK</span>
            <h2>Stations at this location</h2>
        </div>
    </div>

    <div class="stations-grid">
        <?php foreach ($stations as $station):
            $free = $station["portCount"] - $station["occupiedCount"]; ?>
        <div class="station-card">
            <div class="station-card-icon">⚡</div>
            <div class="station-card-info">
                <span class="station-tag">PIF STATION</span>
                <h3><?= htmlspecialchars($station["name"]) ?></h3>
                <p><?= htmlspecialchars($station["description"]) ?></p>
                <div class="station-meta">
                    <span>🔌 <?= (int)$station["portCount"] ?> ports</span>
                    <span><?= (int)$free ?> available</span>
                </div>
                <a href="station.php?id=<?= (int)$station["pk_station"] ?>"
                   class="btn btn-primary station-button">
                    View port status →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<?php endif; ?>
<?php include "includes/footer.php"; ?>