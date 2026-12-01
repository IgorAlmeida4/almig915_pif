<?php

require_once "includes/db.php";

$pageTitle = "Locations";

$sql = "
    SELECT
        Location.pk_location,
        Location.name,
        Location.description,
        Location.photoPath,
        COUNT(DISTINCT Station.pk_station) AS stationCount,
        COUNT(Port.pk_port) AS portCount
    FROM Location
    LEFT JOIN Station
        ON Station.fk_location_isInstalledAt = Location.pk_location
    LEFT JOIN Port
        ON Port.fk_station_belongsTo = Station.pk_station
    GROUP BY
        Location.pk_location,
        Location.name,
        Location.description,
        Location.photoPath
    ORDER BY Location.name
";

$result = $conn->query($sql);

include "includes/header.php";
?>

<section class="section page-header">

    <span class="section-label">PIF NETWORK</span>

    <h1>Find a <span class="green">charging station.</span></h1>

    <p>
        Explore our charging locations and find an available port
        near you.
    </p>

</section>

<section class="section locations-page">

    <div class="locations-grid">

        <?php while ($location = $result->fetch_assoc()): ?>

            <div class="location-card">

                <div
                    class="location-image"
                    style="background-image:
                    linear-gradient(rgba(8,13,23,0.2), rgba(8,13,23,0.6)),
                    url('<?= htmlspecialchars($location["photoPath"]) ?>')">
                    <span class="location-tag">Charging location</span>
                </div>

                <div class="location-info">

                    <h3><?= htmlspecialchars($location["name"]) ?></h3>

                    <p>
                        <?= htmlspecialchars($location["description"]) ?>
                    </p>

                    <div class="location-meta">
                        <span>⚡ <?= $location["stationCount"] ?> stations</span>
                        <span>🔌 <?= $location["portCount"] ?> ports</span>
                    </div>

                    <a
                        href="location.php?id=<?= $location["pk_location"] ?>"
                        class="btn btn-primary location-button">
                        View stations →
                    </a>

                </div>

            </div>

        <?php endwhile; ?>

    </div>

</section>

<?php include "includes/footer.php"; ?>