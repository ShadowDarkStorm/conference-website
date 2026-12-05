<?php

require_once '../config/database.php';

try
{
    $stmt = $pdo->query("
        SELECT *
        FROM conference_info
        ORDER BY updated_at DESC, id DESC
        LIMIT 1
    ");

    $conference = $stmt->fetch();

}
catch (PDOException $e)
{
    error_log($e->getMessage());
    $conference = false;
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/venue.css">

<main>

    <section class="venue-section">

        <div class="container">

            <?php if ($conference && !empty($conference['venue'])): ?>

                <div class="venue-card">

                    <div class="venue-details">

                        <span class="venue-label">
                            CONFERENCE LOCATION
                        </span>

                        <h2>
                            <?php echo htmlspecialchars($conference['venue']); ?>
                        </h2>

                        <p class="venue-description">
                            <?php echo nl2br(htmlspecialchars(
                                $conference['description'] ?? ''
                            )); ?>
                        </p>

                        <div class="venue-information">

                            <div class="info-item">

                                <div class="info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>

                                <div>
                                    <h4>Address</h4>

                                    <p>
                                        <?php echo nl2br(htmlspecialchars(
                                            $conference['address'] ?? 'Address not available'
                                        )); ?>
                                    </p>
                                </div>

                            </div>

                            <div class="info-item">

                                <div class="info-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>

                                <div>
                                    <h4>Conference</h4>

                                    <p>
                                        <?php echo htmlspecialchars($conference['title']); ?>
                                    </p>
                                </div>

                            </div>

                            <?php if (!empty($conference['theme'])): ?>

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="fas fa-lightbulb"></i>
                                    </div>

                                    <div>
                                        <h4>Theme</h4>

                                        <p>
                                            <?php echo htmlspecialchars($conference['theme']); ?>
                                        </p>
                                    </div>

                                </div>

                            <?php endif; ?>

                        </div>

                        <?php if (
                            !empty($conference['latitude']) &&
                            !empty($conference['longitude'])
                        ): ?>

                            <a
                                href="https://www.google.com/maps/dir/?api=1&destination=<?php
                                    echo urlencode(
                                        $conference['latitude'] . ',' .
                                        $conference['longitude']
                                    );
                                ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="directions-btn"
                            >
                                <i class="fas fa-directions"></i>
                                Get Directions
                            </a>

                        <?php endif; ?>

                    </div>


                    <div class="venue-map">

                        <?php if (
                            $conference['latitude'] !== null &&
                            $conference['longitude'] !== null &&
                            $conference['latitude'] !== '' &&
                            $conference['longitude'] !== ''
                        ): ?>

                            <iframe
                                src="https://maps.google.com/maps?q=<?php
                                    echo urlencode(
                                        $conference['latitude'] . ',' .
                                        $conference['longitude']
                                    );
                                ?>&output=embed"
                                width="100%"
                                height="100%"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Conference venue location"
                            ></iframe>

                        <?php else: ?>

                            <div class="map-placeholder">
                                <i class="fas fa-map-marked-alt"></i>
                                <h3>Map Not Available</h3>
                                <p>Location coordinates have not been provided yet.</p>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            <?php else: ?>

                <div class="no-venue">

                    <i class="fas fa-map-marker-alt"></i>

                    <h3>Venue Not Announced Yet</h3>

                    <p>
                        Our conference venue will be announced soon.
                        Please check back later!
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php include '../config/footer.php'; ?>