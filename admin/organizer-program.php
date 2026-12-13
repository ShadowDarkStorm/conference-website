
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF protection
if (empty($_SESSION['program_csrf'])) {
    $_SESSION['program_csrf'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

// Retrieve success messages
if (isset($_SESSION['program_message'])) {
    $message = $_SESSION['program_message'];
    $messageType = 'success';
    unset($_SESSION['program_message']);
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['program_csrf'], $_POST['csrf_token'])
    ) {
        die('Invalid request. Please refresh the page and try again.');
    }

    if (($_POST['action'] ?? '') === 'delete') {

        try {

            $id = (int)($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception('Invalid session ID.');
            }

            $stmt = $pdo->prepare("
                DELETE FROM program
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            $_SESSION['program_message'] = 'Session deleted successfully!';

            header('Location: organizer-program.php');
            exit;

        } catch (Exception $e) {

            $message = $e->getMessage();
            $messageType = 'error';

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $message = 'A database error occurred. Please try again.';
            $messageType = 'error';
        }
    }
}

// Retrieve program sessions
$stmt = $pdo->query("
    SELECT
        program.*,
        speakers.name AS speaker_name,
        conference_info.title AS conference_name
    FROM program

    LEFT JOIN speakers
        ON program.speaker_id = speakers.id

    LEFT JOIN conference_info
        ON program.conference_id = conference_info.id

    ORDER BY
        program.session_date ASC,
        program.start_time ASC
");

$programSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Escape output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-program.css">

<main class="program-page">

    <div class="container">

        <div class="program-heading">

            <div>
                <span class="section-label">ORGANIZER AREA</span>

                <h1>Program Management</h1>

                <p>
                    View and manage your conference sessions,
                    schedules, speakers and room assignments.
                </p>
            </div>

            <div class="program-date">
                <?php echo date('F d, Y'); ?>
            </div>

        </div>

        <?php if (!empty($message)): ?>

            <div class="program-message <?php echo e($messageType); ?>">
                <?php echo e($message); ?>
            </div>

        <?php endif; ?>

        <section class="program-card sessions-section">

            <div class="program-card-heading">

                <div>
                    <h2>Conference Sessions</h2>

                    <p>
                        All scheduled sessions for your conference.
                    </p>
                </div>

                <span class="session-count">
                    <?php echo count($programSessions); ?> Sessions
                </span>

            </div>

            <div style="margin-bottom: 20px;">

                <a href="organizer-program-edit.php" class="save-btn">
                    + Add New Session
                </a>

            </div>

            <div class="table-container">

                <table class="program-table">

                    <thead>
                        <tr>
                            <th>Session</th>
                            <th>Conference</th>
                            <th>Speaker</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Room</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($programSessions)): ?>

                            <?php foreach ($programSessions as $session): ?>

                                <tr>

                                    <td class="session-title">

                                        <strong>
                                            <?php echo e($session['title']); ?>
                                        </strong>

                                        <small>
                                            <?php echo e($session['description'] ?? 'No description'); ?>
                                        </small>

                                    </td>

                                    <td>
                                        <?php echo !empty($session['conference_name'])
                                            ? e($session['conference_name'])
                                            : 'Not assigned';
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo $session['speaker_name']
                                            ? e($session['speaker_name'])
                                            : 'Not assigned';
                                        ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            'M d, Y',
                                            strtotime($session['session_date'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo date(
                                            'h:i A',
                                            strtotime($session['start_time'])
                                        ); ?>

                                        -

                                        <?php echo date(
                                            'h:i A',
                                            strtotime($session['end_time'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <?php echo e($session['room'] ?? 'Not assigned'); ?>
                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="organizer-program-edit.php?edit=<?php echo (int)$session['id']; ?>"
                                                class="edit-btn"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="organizer-program.php"
                                                class="delete-form"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?php echo e($_SESSION['program_csrf']); ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="delete"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?php echo (int)$session['id']; ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="delete-btn"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="empty-table">
                                    No program sessions available yet.
                                    Add your first session using the button above.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </div>

</main>

<script src="/conference-website/assets/js/delete-form.js"></script>

<?php include '../config/footer.php'; ?>
