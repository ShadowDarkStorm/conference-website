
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

$editSession = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['program_csrf'], $_POST['csrf_token'])
    ) {
        die('Invalid request. Please refresh the page and try again.');
    }

    $action = $_POST['action'] ?? '';

    try
    {

        if ($action === 'add' || $action === 'update')
        {

            $id = (int)($_POST['id'] ?? 0);

            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $speakerId = trim($_POST['speaker_id'] ?? '');
            $sessionDate = $_POST['session_date'] ?? '';
            $startTime = $_POST['start_time'] ?? '';
            $endTime = $_POST['end_time'] ?? '';
            $room = trim($_POST['room'] ?? '');
            $conferenceId = filter_var (

                $_POST['conference_id'] ?? '',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

        if ($conferenceId === false || $conferenceId === null)
        {
            throw new Exception('Please select a valid conference.');
        }

            if (
                empty($title) ||
                empty($sessionDate) ||
                empty($startTime) ||
                empty($endTime)
            ) {
                throw new Exception('Please fill in all required fields.');
            }

            // Validate date and time
            $date = DateTime::createFromFormat('Y-m-d', $sessionDate);
            $start = DateTime::createFromFormat('H:i', $startTime);
            $end = DateTime::createFromFormat('H:i', $endTime);

            if (
                !$date ||
                $date->format('Y-m-d') !== $sessionDate ||
                !$start ||
                !$end
            ) {
                throw new Exception('Please enter a valid date and time.');
            }

            if ($end <= $start) {
                throw new Exception('End time must be later than start time.');
            }

            $speakerId = $speakerId === '' ? null : filter_var(
                $speakerId,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if (
                isset($_POST['speaker_id']) &&
                trim($_POST['speaker_id']) !== '' &&
                $speakerId === false
            ) {
                throw new Exception('Invalid speaker ID.');
            }

            if ($action === 'add') {

                $stmt = $pdo->prepare("
                    INSERT INTO program
                    (
                        title,
                        description,
                        speaker_id,
                        conference_id,
                        session_date,
                        start_time,
                        end_time,
                        room
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $title,
                    $description,
                    $speakerId,
                    $conferenceId,
                    $sessionDate,
                    $startTime,
                    $endTime,
                    $room
                ]);

                $_SESSION['program_message'] = 'Session added successfully!';
            }

            // UPDATE SESSION
            elseif ($action === 'update') {

                if ($id <= 0) {
                    throw new Exception('Invalid session ID.');
                }

                $stmt = $pdo->prepare("
                    UPDATE program
                    SET
                        title = ?,
                        description = ?,
                        speaker_id = ?,
                        conference_id = ?,
                        session_date = ?,
                        start_time = ?,
                        end_time = ?,
                        room = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $title,
                    $description,
                    $speakerId,
                    $conferenceId,
                    $sessionDate,
                    $startTime,
                    $endTime,
                    $room,
                    $id
                ]);

                $_SESSION['program_message'] = 'Session updated successfully!';
            }

            // Prevent form resubmission
            header('Location: organizer-program.php');
            exit;
        }


        // DELETE SESSION
        elseif ($action === 'delete') {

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
        }

    }
    catch (Exception $e) {

        $message = $e->getMessage();
        $messageType = 'error';

    }
    catch (PDOException $e) {

        error_log($e->getMessage());

        $message = 'A database error occurred. Please try again.';
        $messageType = 'error';

    }
}


// Retrieve success messages
if (isset($_SESSION['program_message'])) {

    $message = $_SESSION['program_message'];
    $messageType = 'success';

    unset($_SESSION['program_message']);
}


if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    if ($id > 0) {

        $stmt = $pdo->prepare("
            SELECT *
            FROM program
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $editSession = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$editSession) {
            $message = 'Session not found.';
            $messageType = 'error';
        }
    }
}

$stmt = $pdo->query("
    SELECT id, name
    FROM speakers
    ORDER BY name ASC
");

$speakers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("
    SELECT id, title
    FROM conference_info
    ORDER BY title ASC
");

$conferences = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

?>


<?php

// Escape output safely
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$isEditing = !empty($editSession);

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
                    Manage your conference sessions, schedules, speakers
                    and room assignments.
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


        <section class="program-card">

            <div class="program-card-heading">

                <div>
                    <h2>
                        <?php echo $isEditing ? 'Edit Session' : 'Add New Session'; ?>
                    </h2>

                    <p>
                        <?php echo $isEditing
                            ? 'Update the information of this session.'
                            : 'Enter the details of your new conference session.';
                        ?>
                    </p>
                </div>

                <?php if ($isEditing): ?>

                    <a href="organizer-program.php" class="cancel-btn">
                        Cancel Editing
                    </a>

                <?php endif; ?>

            </div>


            <form method="POST" action="organizer-program.php" class="program-form">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo e($_SESSION['program_csrf']); ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="<?php echo $isEditing ? 'update' : 'add'; ?>"
                >

                <?php if ($isEditing): ?>

                    <input
                        type="hidden"
                        name="id"
                        value="<?php echo e($editSession['id']); ?>"
                    >

                <?php endif; ?>


                <div class="form-group">

                    <label for="title">Session Title *</label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter session title"
                        maxlength="255"
                        value="<?php echo e($editSession['title'] ?? ''); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="conference_id">Select Conference *</label>

                    <select
                        id="conference_id"
                        name="conference_id"
                        required
                    >

                        <option value="">-- Select a Conference --</option>

                        <?php foreach ($conferences as $conference): ?>

                            <option
                                value="<?php echo e($conference['id']); ?>"
                                <?php echo (
                                    isset($editSession['conference_id']) &&
                                    $editSession['conference_id'] == $conference['id']
                                ) ? 'selected' : ''; ?>
                            >
                                <?php echo e($conference['title']); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label for="description">Session Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        placeholder="Describe the session..."
                    ><?php echo e($editSession['description'] ?? ''); ?></textarea>

                </div>


                <div class="form-row">

                <div class="form-group">

                    <label for="speaker_id">Select Speaker</label>

                    <select
                        id="speaker_id"
                        name="speaker_id"
                    >

                        <option value="">-- Select a Speaker --</option>

                        <?php foreach ($speakers as $speaker): ?>

                            <option
                                value="<?php echo e($speaker['id']); ?>"
                                <?php echo (
                                    isset($editSession['speaker_id']) &&
                                    $editSession['speaker_id'] == $speaker['id']
                                ) ? 'selected' : ''; ?>
                            >
                                <?php echo e($speaker['name']); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                    <div class="form-group">

                        <label for="room">Room</label>

                        <input
                            type="text"
                            id="room"
                            name="room"
                            maxlength="100"
                            placeholder="e.g. Conference Room A"
                            value="<?php echo e($editSession['room'] ?? ''); ?>"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="session_date">Session Date *</label>

                    <input
                        type="date"
                        id="session_date"
                        name="session_date"
                        value="<?php echo e($editSession['session_date'] ?? ''); ?>"
                        required
                    >

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="start_time">Start Time *</label>

                        <input
                            type="time"
                            id="start_time"
                            name="start_time"
                            value="<?php echo isset($editSession['start_time'])
                                ? e(substr($editSession['start_time'], 0, 5))
                                : ''; ?>"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="end_time">End Time *</label>

                        <input
                            type="time"
                            id="end_time"
                            name="end_time"
                            value="<?php echo isset($editSession['end_time'])
                                ? e(substr($editSession['end_time'], 0, 5))
                                : ''; ?>"
                            required
                        >

                    </div>

                </div>


                <div class="form-actions">

                    <button type="submit" class="save-btn">

                        <?php echo $isEditing
                            ? 'Update Session'
                            : 'Add Session';
                        ?>

                    </button>

                    <?php if ($isEditing): ?>

                        <a href="organizer-program.php" class="cancel-btn">
                            Cancel
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>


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
                                                href="organizer-program.php?edit=<?php echo (int)$session['id']; ?>"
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

                                    Add your first session using the form above.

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
