<?php
$pageTitle = "Locations";
include "includes/header.php";
?>

<section class="page-header section">

    <span class="section-label">PIF NETWORK</span>

    <h1>Find a <span class="green">charging station.</span></h1>

    <p>
        Explore our charging locations and find an available port
        near you.
    </p>

</section>

<section class="section locations-page">

    <div class="locations-grid">

        <div class="location-card">

            <div class="location-image image-belval">
                <span class="location-tag">Shopping</span>
            </div>

            <div class="location-info">

                <h3>Naturata Esch-Belval</h3>

                <p>
                    Organic supermarket in the Belval area.
                    Find convenient charging while shopping.
                </p>

                <div class="location-meta">
                    <span>📍 Esch-Belval</span>
                    <span>⚡ 2 stations</span>
                </div>

                <a href="location.php?id=1" class="btn btn-primary location-button">
                    View stations →
                </a>

            </div>

        </div>

        <div class="location-card">

            <div class="location-image image-airport">
                <span class="location-tag">Transport</span>
            </div>

            <div class="location-info">

                <h3>Luxembourg Airport</h3>

                <p>
                    Charge your device while waiting for your flight
                    or meeting someone.
                </p>

                <div class="location-meta">
                    <span>📍 Findel</span>
                    <span>⚡ 2 stations</span>
                </div>

                <a href="location.php?id=2" class="btn btn-primary location-button">
                    View stations →
                </a>

            </div>

        </div>

        <div class="location-card">

            <div class="location-image image-city">
                <span class="location-tag">City</span>
            </div>

            <div class="location-info">

                <h3>Luxembourg City</h3>

                <p>
                    A convenient charging point for people
                    exploring the city.
                </p>

                <div class="location-meta">
                    <span>📍 Luxembourg</span>
                    <span>⚡ 1 station</span>
                </div>

                <a href="location.php?id=3" class="btn btn-primary location-button">
                    View stations →
                </a>

            </div>

        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>