<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

try
{
    require_once '../config/current_conference.php';
    
    $title = $conference['title'] ?? "";
    $capacity = (int)($conference['capacity'] ?? 100);

    $stmt = $pdo->query("
        SELECT *
        FROM registrations
        ORDER BY created_at DESC
    ");

    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);


    $stmt = $pdo->query("
        SELECT *
        FROM registrations r
        WHERE r.status = 'pending'
        ORDER BY created_at DESC
        LIMIT 5
    ");

    $waitlisted = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT

            COUNT(DISTINCT CASE
                WHEN r.status = 'confirmed' THEN r.id
            END) AS confirmed

        FROM registrations r

        INNER JOIN registration_sessions rs
            ON r.id = rs.registration_id

        INNER JOIN program p
            ON rs.session_id = p.id

        WHERE p.conference_id = ?
    ");

    $stmt->execute([
        $conference['id']
    ]);

    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $confirmed = (int)$stats['confirmed'];

    $remaining = max(0, $capacity - $confirmed);

    $occupancy = $capacity > 0
        ? min(100, round(($confirmed / $capacity) * 100))
        : 0;
}
catch (PDOException $e)
{
    echo $e->getMessage();
    error_log($e->getMessage());

    $title = '';
    $conference = [];
    $capacity = 100;

    $remaining = 100;
    $occupancy = 0;
    $confirmed = 0;

    $registrations = [];
    $waitlisted = [];
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-dashboard.css">

<main class="dashboard-page">

    <div class="container">

        <div class="dashboard-heading">

            <div>
                <span class="section-label">ORGANIZER AREA</span>

                <h1>Dashboard</h1>

                <p>
                    Welcome back,
                    <?php echo htmlspecialchars($_SESSION['organizer_name']); ?>!
                    Here's an overview of your conference.
                </p>
            </div>

            <div class="dashboard-date">
                <?php echo date('F d, Y'); ?>
            </div>

        </div>

        <section class="stats-grid">

            <div class="stat-card">

                <div class="stat-icon blue">
                    <span>01</span>
                </div>

                <div class="stat-info">
                    <p>Total Registrants</p>
                    <h2><?php echo count($registrations); ?></h2>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon green">
                    <span>02</span>
                </div>

                <div class="stat-info">
                    <p>Confirmed</p>
                    <h2><?php echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'confirmed')); ?></h2>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon orange">
                    <span>03</span>
                </div>

                <div class="stat-info">
                    <p>Pending</p>
                    <h2><?php echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'pending')); ?></h2>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon red">
                    <span>04</span>
                </div>

                <div class="stat-info">
                    <p>Rejected</p>
                    <h2><?php echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'rejected')); ?></h2>
                </div>

            </div>

        </section>


        <section class="dashboard-card capacity-section">

            <div class="card-heading">

                <div>
                    <h2>Conference <?php echo $title ?>'s Capacity</h2>
                    <p>Overview of available registration places.</p>
                </div>

                <span class="capacity-percentage">
                    <?php echo $occupancy; ?>% Occupied
                </span>

            </div>


            <div class="capacity-numbers">

                <div>
                    <h3><?php echo $confirmed; ?></h3>
                    <span>Confirmed</span>
                </div>

                <div>
                    <h3><?php echo $remaining; ?></h3>
                    <span>Remaining Places</span>
                </div>

                <div>
                    <h3><?php echo $capacity; ?></h3>
                    <span>Total Capacity</span>
                </div>

            </div>


            <div class="progress-bar">
                <div
                    class="progress-fill"
                    style="width: <?php echo $occupancy; ?>%;"
                ></div>
            </div>

            <p class="capacity-note">
                <?php echo count($waitlisted); ?> registrant(s) currently waitlisted.
            </p>

        </section>

        <section class="dashboard-card latest-section">

            <div class="card-heading">

                <div>
                    <h2>Latest Registrations</h2>

                    <p>
                        The five most recent conference registrations.
                    </p>
                </div>

            </div>


            <div class="table-container">

                <table class="registrations-table">

                    <thead>
                        <tr>
                            <th>Registrant</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($waitlisted)): ?>

                            <?php foreach ($waitlisted as $registration): ?>

                                <tr>

                                    <td class="registrant-name">
                                        <?php
                                            echo htmlspecialchars(
                                                $registration['first_name'] . ' ' .
                                                $registration['last_name']
                                            );
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($registration['email']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($registration['category']); ?>
                                    </td>

                                    <td>
                                        <?php
                                            echo date(
                                                'M d, Y',
                                                strtotime($registration['created_at'])
                                            );
                                        ?>
                                    </td>

                                    <td>
                                        <span class="status-badge status-<?php
                                            echo htmlspecialchars($registration['status'] ?? 'pending');
                                        ?>">
                                            <?php
                                                echo ucfirst(htmlspecialchars(
                                                    $registration['status'] ?? 'pending'
                                                ));
                                            ?>
                                        </span>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="empty-table">
                                    No registrations available yet.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="dashboard-card additional-stats">

            <h2>Other Registration Information</h2>

            <div class="additional-stat-item">
                <span>Waitlisted Registrations</span>
                <strong><?php echo count($waitlisted); ?></strong>
            </div>

            <div class="additional-stat-item">
                <span>Conference Capacity</span>
                <strong><?php echo $capacity; ?> places</strong>
            </div>

            <div class="additional-stat-item">
                <span>Available Places</span>
                <strong><?php echo $remaining; ?></strong>
            </div>

        </section>

    </div>

</main>

<?php include '../config/footer.php'; ?>
