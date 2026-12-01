<?php

$pageTitle = "Location";

$locations = [
    1 => [
        "name" => "Naturata Esch-Belval",
        "description" => "Organic supermarket in the Belval area. Charge your device while shopping.",
        "address" => "Esch-Belval, Luxembourg",
        "image" => "belval.jpg",
        "stations" => [
            1 => [
                "name" => "Entrance Station",
                "description" => "Located near the main entrance.",
                "ports" => 6
            ],
            2 => [
                "name" => "Shopping Area Station",
                "description" => "Located inside the shopping area.",
                "ports" => 4
            ]
        ]
    ],

    2 => [
        "name" => "Luxembourg Airport",
        "description" => "Convenient charging for passengers and visitors at Luxembourg Airport.",
        "address" => "Findel, Luxembourg",
        "image" => "airport.jpg",
        "stations" => [
            3 => [
                "name" => "Terminal A",
                "description" => "Located in the main passenger terminal.",
                "ports" => 6
            ],
            4 => [
                "name" => "Waiting Area",
                "description" => "Located near the passenger waiting area.",
                "ports" => 8
            ]
        ]
    ],

    3 => [
        "name" => "Luxembourg City",
        "description" => "A convenient charging point for people visiting Luxembourg City.",
        "address" => "Luxembourg City, Luxembourg",
        "image" => "luxembourg-city.jpg",
        "stations" => [
            5 => [
                "name" => "City Center",
                "description" => "Located in the city center.",
                "ports" => 4
            ]
        ]
    ]
];

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || !isset($locations[$id])) {
    http_response_code(404);
    $location = null;
} else {
    $location = $locations[$id];
}

include "includes/header.php";
?>

<?php if (!$location): ?>

    <section class="section error-page">
        <h1>Location not found</h1>
        <p>The requested location does not exist.</p>
        <a href="locations.php" class="btn btn-primary">
            Back to locations
        </a>
    </section>

<?php else: ?>

    <section class="section page-header">

        <a href="locations.php" class="back-link">
            ← Back to locations
        </a>

        <span class="section-label">LOCATION DETAILS</span>

        <h1><?= htmlspecialchars($location["name"]) ?></h1>

        <p><?= htmlspecialchars($location["description"]) ?></p>

        <div class="location-meta-header">
            <span>📍 <?= htmlspecialchars($location["address"]) ?></span>
            <span>⚡ <?= count($location["stations"]) ?> charging stations</span>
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

            <?php foreach ($location["stations"] as $stationId => $station): ?>

                <div class="station-card">

                    <div class="station-card-icon">
                        ⚡
                    </div>

                    <div class="station-card-info">

                        <span class="station-tag">PIF STATION</span>

                        <h3><?= htmlspecialchars($station["name"]) ?></h3>

                        <p><?= htmlspecialchars($station["description"]) ?></p>

                        <div class="station-meta">
                            <span>🔌 <?= $station["ports"] ?> ports</span>
                            <span>● Connected</span>
                        </div>

                        <a
                            href="station.php?id=<?= $stationId ?>"
                            class="btn btn-primary station-button"
                        >
                            View port status →
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>

<?php include "includes/footer.php"; ?>