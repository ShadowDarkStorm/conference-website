<?php

require_once '../config/database.php';

try
{

    $stmt = $pdo->query("
        SELECT *
        FROM organizers
        ORDER BY id ASC
    ");

    $organizers = $stmt->fetchAll();

}
catch (PDOException $e)
{

    error_log($e->getMessage());
    $organizers = [];

}
?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/about.css">
<main>

    <section class="page-header">
        <div class="container">
            <span>GET TO KNOW US</span>
            <h1>About Our Conference</h1>
            <p>
                Discover our mission, scientific vision
                and the people behind this event.
            </p>
        </div>
    </section>

    <section class="about-section">
        <div class="container about-content">

            <div class="about-text">
                <span class="section-label">WHO WE ARE</span>

                <h2>Connecting Science, Technology and Innovation</h2>

                <p>
                    Science Conference is an academic and
                    technological event that brings together
                    researchers, university professors,
                    students and professionals.
                </p>

                <p>
                    Our conference provides a platform for
                    sharing scientific discoveries, presenting
                    innovative projects and discussing the
                    future of science and technology.
                </p>
            </div>

            <div class="about-image">
                <img src="/conference-website/assets/imgs/conference.jpg"
                     alt="Scientific conference">
            </div>

        </div>
    </section>

    <section class="context-section">
        <div class="container">

            <div class="section-heading">
                <span>OUR VISION</span>
                <h2>Why This Conference?</h2>
            </div>

            <p class="context-text">
                In a world where science and technology are
                constantly evolving, exchanging knowledge
                and encouraging collaboration have become
                essential.

                This conference aims to create an environment
                where participants can present their work,
                exchange experiences and discover new
                scientific perspectives.
            </p>

        </div>
    </section>

    <section class="objectives-section">
        <div class="container">

            <div class="section-heading">
                <span>OUR MISSION</span>
                <h2>Conference Objectives</h2>
            </div>

            <div class="objective-grid">

                <div class="objective-card">
                    <img src="/conference-website/assets/imgs/research.png"
                         alt="Scientific research">

                    <h3>Promote Research</h3>

                    <p>
                        Encourage scientific research and
                        share recent discoveries.
                    </p>
                </div>

                <div class="objective-card">
                    <img src="/conference-website/assets/imgs/innovation.png"
                         alt="Innovation">

                    <h3>Encourage Innovation</h3>

                    <p>
                        Explore new technologies and
                        innovative solutions.
                    </p>
                </div>

                <div class="objective-card">
                    <img src="/conference-website/assets/imgs/networking.png"
                         alt="Collaboration">

                    <h3>Build Collaboration</h3>

                    <p>
                        Connect researchers, academics
                        and professionals.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <section class="audience-section">
        <div class="container audience-content">

            <div>
                <span class="section-label">WHO CAN PARTICIPATE?</span>

                <h2>Our Target Audience</h2>

                <p>
                    Our conference welcomes participants
                    from different academic and professional
                    backgrounds.
                </p>
            </div>

            <ul class="audience-list">
                <li>University students</li>
                <li>Researchers and academics</li>
                <li>University professors</li>
                <li>Technology professionals</li>
                <li>Scientific institutions</li>
            </ul>

        </div>
    </section>

    
    <section class="team-section">
        <div class="container">

            <div class="section-heading">
                <span>THE PEOPLE BEHIND THE EVENT</span>
                <h2>Meet Our Organizing Team</h2>
                <p>
                    The people working together to make
                    this conference possible.
                </p>
            </div>

            <div class="team-grid">

                <?php if (!empty($organizers)): ?>
                    <?php foreach ($organizers as $organizer): ?>

                        <div class="team-card">

                            <img
                                src="/conference-website/assets/imgs/<?php
                                    echo htmlspecialchars($organizer['photo']);
                                ?>"
                                alt="<?php
                                    echo htmlspecialchars($organizer['name']);
                                ?>"
                            >

                            <h3>
                                <?php echo htmlspecialchars($organizer['name']); ?>
                            </h3>

                            <span>
                                <?php echo htmlspecialchars($organizer['role']); ?>
                            </span>

                            <p>
                                <?php echo htmlspecialchars($organizer['institution']); ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No organizers have been added yet.</p>

                <?php endif; ?>

            </div>

        </div>
    </section>
</main>

<?php include '../config/footer.php'; ?>
