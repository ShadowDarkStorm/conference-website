
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$success = '';
$error = '';

try
{

    $stmt = $pdo->query("
        SELECT *
        FROM conference_info
        ORDER BY id ASC
        LIMIT 1
    ");

    $conference = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$conference) {
        throw new Exception("No conference information found.");
    }

} catch (Exception $e) {
    error_log($e->getMessage());
    $conference = [];
    $error = "Unable to load conference information.";
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);

    $title = trim($_POST['title'] ?? '');
    $theme = trim($_POST['theme'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $objectives = trim($_POST['objectives'] ?? '');
    $audience = trim($_POST['audience'] ?? '');
    $topics = trim($_POST['topics'] ?? '');

    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    $venue = trim($_POST['venue'] ?? '');
    $address = trim($_POST['address'] ?? '');

    $latitude = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';

    $capacity = (int)($_POST['capacity'] ?? 0);

    if (
        $id <= 0 ||
        $title === '' ||
        $capacity <= 0
    ) {
        $error = "Please complete all required fields correctly.";
    }

    elseif (
        ($start_date !== '' && strtotime($start_date) === false) ||
        ($end_date !== '' && strtotime($end_date) === false)
    ) {
        $error = "Please enter valid conference dates.";
    }

    elseif (
        $start_date !== '' &&
        $end_date !== '' &&
        strtotime($end_date) < strtotime($start_date)
    ) {
        $error = "The end date cannot be earlier than the start date.";
    }

    elseif (
        ($latitude !== '' && (!is_numeric($latitude) || $latitude < -90 || $latitude > 90)) ||
        ($longitude !== '' && (!is_numeric($longitude) || $longitude < -180 || $longitude > 180))
    ) {
        $error = "Please enter valid map coordinates.";
    }

    else {

        try {

            $stmt = $pdo->prepare("
                UPDATE conference_info
                SET
                    title = :title,
                    theme = :theme,
                    description = :description,
                    objectives = :objectives,
                    audience = :audience,
                    topics = :topics,
                    start_date = :start_date,
                    end_date = :end_date,
                    venue = :venue,
                    address = :address,
                    latitude = :latitude,
                    longitude = :longitude,
                    capacity = :capacity
                WHERE id = :id
            ");

            $stmt->execute([
                ':title' => $title,
                ':theme' => $theme,
                ':description' => $description,
                ':objectives' => $objectives,
                ':audience' => $audience,
                ':topics' => $topics,
                ':start_date' => $start_date !== '' ? $start_date : null,
                ':end_date' => $end_date !== '' ? $end_date : null,
                ':venue' => $venue,
                ':address' => $address,
                ':latitude' => $latitude !== '' ? $latitude : null,
                ':longitude' => $longitude !== '' ? $longitude : null,
                ':capacity' => $capacity,
                ':id' => $id
            ]);

            $success = "Conference information updated successfully!";

            $stmt = $pdo->prepare("
                SELECT *
                FROM conference_info
                WHERE id = ?
            ");

            $stmt->execute([$id]);
            $conference = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = "Something went wrong while updating the conference.";

        }
    }

    if ($error !== '') {
        $conference = array_merge($conference, $_POST);
    }
}


function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}


function formatDateTime($value) {

    if (empty($value)) {
        return '';
    }

    return date('Y-m-d\TH:i', strtotime($value));
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/edit-conference.css">


<main class="edit-conference-page">

    <div class="container">

        <div class="dashboard-heading">

            <div>

                <span class="section-label">ORGANIZER AREA</span>

                <h1>Edit Conference</h1>

                <p>
                    Manage and update your conference information.
                </p>

            </div>

            <a href="organizer-dashboard.php" class="back-btn">
                ← Back to Dashboard
            </a>

        </div>

        <?php if ($success): ?>

            <div class="alert alert-success">
                <?php echo e($success); ?>
            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="alert alert-error">
                <?php echo e($error); ?>
            </div>

        <?php endif; ?>


        <?php if (!empty($conference)): ?>

        <form method="POST" class="conference-form">

            <input
                type="hidden"
                name="id"
                value="<?php echo e($conference['id'] ?? ''); ?>"
            >

            <section class="dashboard-card form-section">

                <div class="form-section-heading">

                    <span class="form-number">01</span>

                    <div>
                        <h2>General Information</h2>
                        <p>Basic details about your conference.</p>
                    </div>

                </div>


                <div class="form-group">

                    <label for="title">
                        Conference Title <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        maxlength="255"
                        value="<?php echo e($conference['title'] ?? ''); ?>"
                        placeholder="Enter conference title"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="theme">Conference Theme</label>

                    <input
                        type="text"
                        id="theme"
                        name="theme"
                        maxlength="255"
                        value="<?php echo e($conference['theme'] ?? ''); ?>"
                        placeholder="Enter conference theme"
                    >

                </div>


                <div class="form-group">

                    <label for="description">Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe your conference..."
                    ><?php echo e($conference['description'] ?? ''); ?></textarea>

                </div>


                <div class="form-group">

                    <label for="objectives">Conference Objectives</label>

                    <textarea
                        id="objectives"
                        name="objectives"
                        rows="5"
                        placeholder="Explain the main objectives of this conference..."
                    ><?php echo e($conference['objectives'] ?? ''); ?></textarea>

                </div>


                <div class="form-group">

                    <label for="audience">Target Audience</label>

                    <textarea
                        id="audience"
                        name="audience"
                        rows="4"
                        placeholder="Who is this conference intended for?"
                    ><?php echo e($conference['audience'] ?? ''); ?></textarea>

                </div>


                <div class="form-group">

                    <label for="topics">Conference Topics</label>

                    <textarea
                        id="topics"
                        name="topics"
                        rows="5"
                        placeholder="Enter the main topics covered by the conference..."
                    ><?php echo e($conference['topics'] ?? ''); ?></textarea>

                    <small>
                        You can separate individual topics using commas or new lines.
                    </small>

                </div>

            </section>

            <section class="dashboard-card form-section">

                <div class="form-section-heading">

                    <span class="form-number">02</span>

                    <div>
                        <h2>Dates and Location</h2>
                        <p>Set when and where the conference will take place.</p>
                    </div>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="start_date">Start Date and Time</label>

                        <input
                            type="datetime-local"
                            id="start_date"
                            name="start_date"
                            value="<?php echo e(formatDateTime($conference['start_date'] ?? '')); ?>"
                        >

                    </div>


                    <div class="form-group">

                        <label for="end_date">End Date and Time</label>

                        <input
                            type="datetime-local"
                            id="end_date"
                            name="end_date"
                            value="<?php echo e(formatDateTime($conference['end_date'] ?? '')); ?>"
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="venue">Venue</label>

                    <input
                        type="text"
                        id="venue"
                        name="venue"
                        maxlength="255"
                        value="<?php echo e($conference['venue'] ?? ''); ?>"
                        placeholder="Enter conference venue"
                    >

                </div>


                <div class="form-group">

                    <label for="address">Full Address</label>

                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        placeholder="Enter the complete conference address..."
                    ><?php echo e($conference['address'] ?? ''); ?></textarea>

                </div>


                <div class="form-row">

                    <div class="form-group">

                        <label for="latitude">Latitude</label>

                        <input
                            type="number"
                            step="any"
                            id="latitude"
                            name="latitude"
                            value="<?php echo e($conference['latitude'] ?? ''); ?>"
                            placeholder="Example: 36.3650"
                        >

                    </div>


                    <div class="form-group">

                        <label for="longitude">Longitude</label>

                        <input
                            type="number"
                            step="any"
                            id="longitude"
                            name="longitude"
                            value="<?php echo e($conference['longitude'] ?? ''); ?>"
                            placeholder="Example: 6.6147"
                        >

                    </div>

                </div>


                <small class="coordinate-note">
                    Enter the geographical coordinates of your conference venue.
                </small>

            </section>

            <section class="dashboard-card form-section">

                <div class="form-section-heading">

                    <span class="form-number">03</span>

                    <div>
                        <h2>Registration Capacity</h2>
                        <p>Control the maximum number of confirmed participants.</p>
                    </div>

                </div>


                <div class="form-group capacity-input-group">

                    <label for="capacity">
                        Maximum Conference Capacity <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="capacity"
                        name="capacity"
                        min="1"
                        value="<?php echo e($conference['capacity'] ?? 100); ?>"
                        required
                    >

                    <small>
                        This represents the maximum number of conference places.
                    </small>

                </div>

            </section>


            <div class="form-actions">

                <a href="organizer-dashboard.php" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    Save Changes →
                </button>

            </div>


        </form>

        <?php endif; ?>

    </div>

</main>


<?php include '../config/footer.php'; ?>
