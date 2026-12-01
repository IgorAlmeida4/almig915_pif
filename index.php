<?php
$pageTitle = "Home";
include "includes/header.php";
?>

<section class="hero">

    <div class="hero-content">

        <div class="badge">
            <span class="status-dot"></span>
            Charging made simple
        </div>

        <h1>
            Power up.<br>
            <span class="green">Stay connected.</span>
        </h1>

        <p class="hero-description">
            Find convenient charging stations around Luxembourg.
            Charge your phone when you need it, wherever life takes you.
        </p>

        <div class="hero-buttons">
            <a href="locations.php" class="btn btn-primary btn-large">
                Find a station →
            </a>
            <?php if (!isLoggedIn()): ?>
                <a href="register.php" class="btn btn-outline btn-large">
                    Create account
                </a>
            <?php endif; ?>
        </div>

        <div class="hero-features">
            <div class="feature">
                <span>⚡</span>
                <p>Fast & convenient</p>
            </div>

            <div class="feature">
                <span>📍</span>
                <p>Locations around Luxembourg</p>
            </div>

            <div class="feature">
                <span>🔋</span>
                <p>Pay only for your usage</p>
            </div>
        </div>

    </div>

    <div class="hero-visual">
        <div class="charging-card">

            <div class="charging-card-header">
                <span class="station-label">PIF STATION</span>
                <span class="online-badge">● Online</span>
            </div>

            <div class="charging-icon">
                ⚡
            </div>

            <h2>Stay powered</h2>

            <p>Available charging ports</p>

            <div class="port-grid">
                <div class="port available">01</div>
                <div class="port occupied">02</div>
                <div class="port available">03</div>
                <div class="port available">04</div>
                <div class="port occupied">05</div>
                <div class="port available">06</div>
            </div>

            <div class="charging-card-footer">
                <span>4 ports available</span>
                <span class="green">Ready to charge</span>
            </div>

        </div>
    </div>

</section>

<section class="section">

    <div class="section-heading">
        <div>
            <span class="section-label">HOW IT WORKS</span>
            <h2>Charging in 3 simple steps</h2>
        </div>
    </div>

    <div class="steps-grid">

        <div class="step-card">
            <div class="step-number">01</div>
            <div class="step-icon">📍</div>
            <h3>Find a station</h3>
            <p>Find a charging station at one of our locations around Luxembourg.</p>
        </div>

        <div class="step-card">
            <div class="step-number">02</div>
            <div class="step-icon">🔋</div>
            <h3>Select a port</h3>
            <p>Choose an available charging port and how long you need it.</p>
        </div>

        <div class="step-card">
            <div class="step-number">03</div>
            <div class="step-icon">⚡</div>
            <h3>Charge your device</h3>
            <p>Activate your port using Powercells and charge your device.</p>
        </div>

    </div>

</section>

<section class="section locations-preview">

    <div class="section-heading">
        <div>
            <span class="section-label">OUR NETWORK</span>
            <h2>Find us around Luxembourg</h2>
            <p>Discover locations where you can charge your devices.</p>
        </div>

        <a href="locations.php" class="btn btn-outline">
            All locations →
        </a>
    </div>

    <div class="locations-grid">

        <div class="location-card">
            <div class="location-image image-belval">
                <span class="location-tag">Shopping</span>
            </div>

            <div class="location-info">
                <h3>Naturata Esch-Belval</h3>
                <p>📍 Esch-Belval, Luxembourg</p>
                <a href="location.php?id=1" class="card-link">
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
                <p>📍 Find us at the airport</p>
                <a href="location.php?id=2" class="card-link">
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
                <p>📍 Luxembourg City, Luxembourg</p>
                <a href="location.php?id=3" class="card-link">
                    View stations →
                </a>
            </div>
        </div>

    </div>

</section>

<?php if (!isLoggedIn()): ?>
<section class="cta-section">
    <div>
        <span class="section-label">READY TO GET STARTED?</span>
        <h2>Your next charge is just a few clicks away.</h2>
        <p>Create an account and start using PIF charging stations.</p>
    </div>
    <a href="register.php" class="btn btn-primary btn-large">
        Create your account →
    </a>
</section>
<?php endif; ?>

<?php include "includes/footer.php"; ?>