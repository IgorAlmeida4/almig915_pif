<?php

$pageTitle = "Charging Station";

$stations = [
    1 => [
        "name" => "Entrance Station",
        "description" => "Located near the main entrance.",
        "location" => "Naturata Esch-Belval",
        "address" => "Esch-Belval, Luxembourg",
        "ports" => [
            1 => "available",
            2 => "occupied",
            3 => "available",
            4 => "available",
            5 => "occupied",
            6 => "available"
        ]
    ],

    2 => [
        "name" => "Shopping Area Station",
        "description" => "Located inside the shopping area.",
        "location" => "Naturata Esch-Belval",
        "address" => "Esch-Belval, Luxembourg",
        "ports" => [
            1 => "occupied",
            2 => "available",
            3 => "available",
            4 => "occupied"
        ]
    ],

    3 => [
        "name" => "Terminal A",
        "description" => "Located in the main passenger terminal.",
        "location" => "Luxembourg Airport",
        "address" => "Findel, Luxembourg",
        "ports" => [
            1 => "available",
            2 => "available",
            3 => "occupied",
            4 => "occupied",
            5 => "available",
            6 => "available"
        ]
    ],

    4 => [
        "name" => "Waiting Area",
        "description" => "Located near the passenger waiting area.",
        "location" => "Luxembourg Airport",
        "address" => "Findel, Luxembourg",
        "ports" => [
            1 => "available",
            2 => "occupied",
            3 => "available",
            4 => "available",
            5 => "available",
            6 => "occupied",
            7 => "available",
            8 => "available"
        ]
    ],

    5 => [
        "name" => "City Center",
        "description" => "Located in the city center.",
        "location" => "Luxembourg City",
        "address" => "Luxembourg City, Luxembourg",
        "ports" => [
            1 => "occupied",
            2 => "available",
            3 => "available",
            4 => "available"
        ]
    ]
];

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || !isset($stations[$id])) {
    http_response_code(404);
    $station = null;
} else {
    $station = $stations[$id];
}

include "includes/header.php";
?>

<?php if (!$station): ?>

    <section class="section error-page">
        <h1>Station not found</h1>

        <p>The requested charging station does not exist.</p>

        <a href="locations.php" class="btn btn-primary">
            Back to locations
        </a>
    </section>

<?php else: ?>

    <?php

    $availablePorts = 0;
    $occupiedPorts = 0;

    foreach ($station["ports"] as $status) {
        if ($status === "available") {
            $availablePorts++;
        } else {
            $occupiedPorts++;
        }
    }

    ?>

    <section class="section page-header">

        <a href="locations.php" class="back-link">
            ← Back to locations
        </a>

        <span class="section-label">CHARGING STATION</span>

        <h1><?= htmlspecialchars($station["name"]) ?></h1>

        <p><?= htmlspecialchars($station["description"]) ?></p>

        <div class="station-location-header">
            <span>📍 <?= htmlspecialchars($station["location"]) ?></span>
            <span>📌 <?= htmlspecialchars($station["address"]) ?></span>
        </div>

    </section>

    <section class="section">

        <div class="station-status-summary">

            <div class="summary-card">
                <span class="summary-icon">🔌</span>
                <div>
                    <h2><?= count($station["ports"]) ?></h2>
                    <p>Total ports</p>
                </div>
            </div>

            <div class="summary-card available-summary">
                <span class="summary-icon">🟢</span>
                <div>
                    <h2><?= $availablePorts ?></h2>
                    <p>Available</p>
                </div>
            </div>

            <div class="summary-card occupied-summary">
                <span class="summary-icon">🔴</span>
                <div>
                    <h2><?= $occupiedPorts ?></h2>
                    <p>Occupied</p>
                </div>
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

            <?php foreach ($station["ports"] as $portNumber => $status): ?>

                <div class="port-card <?= $status ?>">

                    <div class="port-card-top">
                        <span class="port-number">
                            PORT <?= $portNumber ?>
                        </span>

                        <span class="port-status-dot"></span>
                    </div>

                    <div class="port-card-icon">
                        🔌
                    </div>

                    <h3>USB Port <?= $portNumber ?></h3>

                    <p class="port-status-text">
                        <?= ucfirst($status) ?>
                    </p>

                    <?php if ($status === "available"): ?>

                        <a
                            href="login.php"
                            class="port-action"
                        >
                            Log in to activate →
                        </a>

                    <?php else: ?>

                        <span class="port-action disabled">
                            Currently in use
                        </span>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="port-legend">

            <div>
                <span class="legend-dot available-dot"></span>
                Available
            </div>

            <div>
                <span class="legend-dot occupied-dot"></span>
                Occupied
            </div>

        </div>

    </section>

<?php endif; ?>

<?php include "includes/footer.php"; ?>