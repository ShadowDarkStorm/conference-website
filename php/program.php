
<?php

require_once '../config/database.php';

try
{
    $stmt = $pdo->query("
        SELECT
            p.id,
            p.title,
            p.description,
            p.session_date,
            p.start_time,
            p.end_time,
            p.room,
            s.name AS speaker_name,
            s.photo AS speaker_photo,
            s.talk_topic,
            ci.title AS conference_title
        FROM program p
        LEFT JOIN speakers s
            ON p.speaker_id = s.id
        LEFT JOIN conference_info ci
            ON p.conference_id = ci.id
        ORDER BY
            p.session_date ASC,
            p.start_time ASC;
    ");

    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $programByDay = [];

    foreach ($sessions as $session) {
        $date = $session['session_date'];
        $programByDay[$date][] = $session;
    }
}
catch (PDOException $e)
{
    error_log($e->getMessage());
    $programByDay = [];
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/program.css">
<main>
    
    <section class="program-section">

        <div class="container">

            <div class="section-heading">

                <span>EVENT SCHEDULE</span>

                <h2>Conference Program</h2>

                <p>
                    All sessions are organized by day and time.
                </p>

            </div>


            <?php if (!empty($programByDay)): ?>

                <?php foreach ($programByDay as $date => $daySessions): ?>

                    <div class="program-day">

                        <div class="program-day-header">

                            <span>CONFERENCE DAY</span>

                            <h2>
                                <?php
                                    echo htmlspecialchars(
                                        date('l, F j, Y', strtotime($date))
                                    );
                                ?>
                            </h2>

                        </div>


                        <div class="sessions-list">

                            <?php foreach ($daySessions as $session): ?>

                                <div class="session-card">

                                    <div class="session-time">

                                        <strong>
                                            <?php
                                                echo htmlspecialchars(
                                                    date('H:i', strtotime($session['start_time']))
                                                );
                                            ?>
                                        </strong>

                                        <span>
                                            <?php
                                                echo htmlspecialchars(
                                                    date('H:i', strtotime($session['end_time']))
                                                );
                                            ?>
                                        </span>

                                    </div>

                                    <div class="session-info">

                                        <h3>
                                            <?php echo htmlspecialchars($session['title']); ?>
                                        </h3>

                                        <?php if (!empty($session['description'])): ?>

                                            <p>
                                                <?php echo htmlspecialchars($session['description']); ?>
                                            </p>

                                        <?php endif; ?>


                                        <div class="session-details">

                                            <span>
                                                <strong>Speaker:</strong>

                                                <?php
                                                    echo htmlspecialchars(
                                                        $session['speaker_name'] ?? 'To be announced'
                                                    );
                                                ?>
                                            </span>

                                            <span>
                                                <strong>Room:</strong>

                                                <?php
                                                    echo htmlspecialchars(
                                                        $session['room'] ?? 'To be announced'
                                                    );
                                                ?>
                                            </span>
                                            
                                            <span>
                                                <strong>Conference:</strong>

                                                <?php
                                                    echo htmlspecialchars(
                                                        $session['conference_title'] ?? 'To be announced'
                                                    );
                                                ?>
                                            </span>

                                        </div>

                                    </div>


                                    <?php if (!empty($session['speaker_photo'])): ?>

                                        <div class="session-speaker">

                                            <img
                                                src="/conference-website/assets/<?php
                                                    echo htmlspecialchars($session['speaker_photo']);
                                                ?>"
                                                alt="<?php
                                                    echo htmlspecialchars($session['speaker_name'] ?? 'Speaker');
                                                ?>"
                                            >

                                        </div>

                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-program">

                    <h3>No sessions available yet.</h3>

                    <p>
                        The conference program will be published soon.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </section>

</main>

<?php include '../config/footer.php'; ?>
