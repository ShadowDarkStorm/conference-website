<?php

require_once '../config/database.php';

try
{
    $stmt = $pdo->query("
        SELECT *
        FROM speakers
        ORDER BY id ASC
    ");

    $speakers = $stmt->fetchAll();

}
catch (PDOException $e)
{
    error_log($e->getMessage());
    $speakers = [];
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/speakers.css">

<main>

    <section class="speakers-section">

        <div class="container">

            <div class="section-heading">

                <span>OUR SPEAKERS</span>

                <h2>Meet the Experts</h2>

                <p>
                    Learn from experienced professionals and
                    discover new perspectives through their talks.
                </p>

            </div>


            <div class="speakers-grid">

                <?php if (!empty($speakers)): ?>

                    <?php foreach ($speakers as $speaker): ?>

                        <div class="speaker-card">

                            <div class="speaker-image">

                                <?php if (!empty($speaker['photo'])): ?>

                                    <img
                                        src="/conference-website/assets/imgs/<?php
                                            echo htmlspecialchars($speaker['photo']);
                                        ?>"
                                        alt="<?php
                                            echo htmlspecialchars($speaker['name']);
                                        ?>"
                                    >

                                <?php else: ?>

                                    <div class="no-photo">
                                        No Photo Available
                                    </div>

                                <?php endif; ?>

                            </div>


                            <div class="speaker-info">

                                <h3>
                                    <?php
                                        echo htmlspecialchars($speaker['name']);
                                    ?>
                                </h3>


                                <p class="speaker-biography">
                                    <?php
                                        echo nl2br(htmlspecialchars(
                                            $speaker['biography'] ?? ''
                                        ));
                                    ?>
                                </p>


                                <div class="speaker-topic">

                                    <span class="topic-label">
                                        TALK TOPIC
                                    </span>

                                    <h4>
                                        <?php
                                            echo htmlspecialchars(
                                                $speaker['talk_topic'] ?? ''
                                            );
                                        ?>
                                    </h4>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="no-speakers">
                        <h3>No Speakers Available</h3>

                        <p>
                            Our speakers will be announced soon.
                            Stay tuned!
                        </p>
                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</main>

<?php include '../config/footer.php'; ?>