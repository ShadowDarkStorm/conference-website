
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$message = '';
$messageType = '';

$uploadDir = '../assets/uploads/speakers/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {

        $stmt = $pdo->prepare("
            SELECT photo FROM speakers WHERE id = ?
        ");

        $stmt->execute([$id]);

        $speaker = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($speaker) {

            $stmt = $pdo->prepare("
                DELETE FROM speakers WHERE id = ?
            ");

            $stmt->execute([$id]);

            if (!empty($speaker['photo'])) {

                $photoPath = $uploadDir . basename($speaker['photo']);

                if (is_file($photoPath)) {
                    unlink($photoPath);
                }
            }

            header("Location: organizer-speakers.php?success=deleted");
            exit;
        }

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $message = "Unable to delete speaker.";
        $messageType = "error";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['speaker_id'] ?? 0);

    $name = trim($_POST['name'] ?? '');
    $biography = trim($_POST['biography'] ?? '');
    $talkTopic = trim($_POST['talk_topic'] ?? '');

    $photo = $_POST['existing_photo'] ?? '';

    if ($name === '') {

        $message = "Speaker name is required.";
        $messageType = "error";

    } else {

        try {

            if (
                isset($_FILES['photo']) &&
                $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                    throw new RuntimeException("Photo upload failed.");
                }

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp'
                ];

                $fileType = mime_content_type(
                    $_FILES['photo']['tmp_name']
                );

                if (!isset($allowedTypes[$fileType])) {
                    throw new RuntimeException(
                        "Only JPG, PNG and WEBP images are allowed."
                    );
                }

                if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                    throw new RuntimeException(
                        "Photo must not exceed 5MB."
                    );
                }

                // Generate unique filename
                $fileName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$fileType];

                // Physical destination
                $destination = $uploadDir . $fileName;

                if (!move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $destination
                )) {
                    throw new RuntimeException(
                        "Unable to save uploaded photo."
                    );
                }

                // Delete old photo after successful upload
                if ($id > 0 && !empty($photo)) {

                    $oldPhoto = '../assets/' . $photo;

                    if (is_file($oldPhoto)) {
                        unlink($oldPhoto);
                    }
                }

                // Store path relative to assets/
                $photo = "uploads/speakers/" . $fileName;
            }


            // ==================================
            // UPDATE SPEAKER
            // ==================================

            if ($id > 0) {

                $stmt = $pdo->prepare("
                    UPDATE speakers
                    SET
                        name = ?,
                        photo = ?,
                        biography = ?,
                        talk_topic = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $name,
                    $photo ?: null,
                    $biography,
                    $talkTopic,
                    $id
                ]);

                header("Location: organizer-speakers.php?success=updated");
                exit;

            }

            else {

                $stmt = $pdo->prepare("
                    INSERT INTO speakers
                    (name, photo, biography, talk_topic)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $photo ?: null,
                    $biography,
                    $talkTopic
                ]);

                header("Location: organizer-speakers.php?success=added");
                exit;
            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $message = $e instanceof RuntimeException
                ? $e->getMessage()
                : "Something went wrong. Please try again.";

            $messageType = "error";
        }
    }
}

if (isset($_GET['success'])) {

    $successMessages = [
        'added' => 'Speaker added successfully!',
        'updated' => 'Speaker information updated successfully!',
        'deleted' => 'Speaker deleted successfully!'
    ];

    if (isset($successMessages[$_GET['success']])) {
        $message = $successMessages[$_GET['success']];
        $messageType = "success";
    }
}

$stmt = $pdo->query("
    SELECT *
    FROM speakers
    ORDER BY id DESC
");

$speakers = $stmt->fetchAll(PDO::FETCH_ASSOC);
$editSpeaker = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM speakers
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $editSpeaker = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>


<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link
    rel="stylesheet"
    href="/conference-website/assets/css/organizer-speaker.css"
>


<main class="speaker-page">

    <div class="container">


        <!-- PAGE HEADING -->

        <div class="speaker-heading">

            <div>

                <span class="section-label">
                    ORGANIZER AREA
                </span>

                <h1>Speaker Management</h1>

                <p>
                    Manage your conference speakers and their
                    presentation information.
                </p>

            </div>

            <div class="speaker-count">

                <strong>
                    <?php echo count($speakers); ?>
                </strong>

                <span>Total Speakers</span>

            </div>

        </div>


        <!-- NOTIFICATION -->

        <?php if ($message): ?>

            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- ADD / EDIT SPEAKER FORM -->

        <section class="speaker-form-card">

            <div class="card-heading">

                <div>

                    <h2>
                        <?php echo $editSpeaker
                            ? 'Edit Speaker'
                            : 'Add New Speaker'; ?>
                    </h2>

                    <p>
                        Enter the speaker's personal and presentation details.
                    </p>

                </div>

            </div>


            <form
                method="POST"
                enctype="multipart/form-data"
                class="speaker-form"
            >

                <!-- Speaker ID -->

                <input
                    type="hidden"
                    name="speaker_id"
                    value="<?php echo htmlspecialchars(
                        (string) ($editSpeaker['id'] ?? '')
                    ); ?>"
                >


                <!-- Existing Photo -->

                <input
                    type="hidden"
                    name="existing_photo"
                    value="<?php echo htmlspecialchars(
                        $editSpeaker['photo'] ?? ''
                    ); ?>"
                >


                <!-- Speaker Name -->

                <div class="form-group">

                    <label for="name">
                        Speaker Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter speaker's full name"
                        value="<?php echo htmlspecialchars(
                            $editSpeaker['name'] ?? ''
                        ); ?>"
                        maxlength="150"
                        required
                    >

                </div>


                <!-- Talk Topic -->

                <div class="form-group">

                    <label for="talk_topic">
                        Talk Topic
                    </label>

                    <input
                        type="text"
                        id="talk_topic"
                        name="talk_topic"
                        placeholder="Enter presentation topic"
                        value="<?php echo htmlspecialchars(
                            $editSpeaker['talk_topic'] ?? ''
                        ); ?>"
                        maxlength="255"
                    >

                </div>


                <!-- Biography -->

                <div class="form-group">

                    <label for="biography">
                        Biography
                    </label>

                    <textarea
                        id="biography"
                        name="biography"
                        rows="5"
                        placeholder="Write a short biography about the speaker..."
                    ><?php echo htmlspecialchars(
                        $editSpeaker['biography'] ?? ''
                    ); ?></textarea>

                </div>


                <!-- Speaker Photo -->

                <div class="form-group">

                    <label for="photo">
                        Speaker Photo
                    </label>

                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small>
                        JPG, PNG or WEBP. Maximum file size: 5MB.
                    </small>


                    <!-- Current Photo -->

                    <?php if (!empty($editSpeaker['photo'])): ?>

                        <div class="current-photo">

                            <img
                                src="/conference-website/assets/<?php echo htmlspecialchars(
                                    $editSpeaker['photo']
                                ); ?>"
                                alt="Current speaker photo"
                            >

                            <span>
                                Current Speaker Photo
                            </span>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- Form Actions -->

                <div class="form-actions">

                    <button
                        type="submit"
                        class="save-btn"
                    >

                        <?php echo $editSpeaker
                            ? 'Update Speaker'
                            : 'Add Speaker'; ?>

                    </button>


                    <?php if ($editSpeaker): ?>

                        <a
                            href="organizer-speakers.php"
                            class="cancel-btn"
                        >
                            Cancel
                        </a>

                    <?php endif; ?>

                </div>

            </form>

        </section>



        <!-- ALL SPEAKERS -->

        <section class="speaker-list-card">

            <div class="card-heading">

                <div>

                    <h2>All Speakers</h2>

                    <p>
                        View and manage your conference speakers.
                    </p>

                </div>

            </div>


            <div class="table-container">

                <table class="speaker-table">

                    <thead>

                        <tr>

                            <th>Speaker</th>
                            <th>Talk Topic</th>
                            <th>Biography</th>
                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (!empty($speakers)): ?>

                            <?php foreach ($speakers as $speaker): ?>

                                <tr>


                                    <!-- SPEAKER PROFILE -->

                                    <td>

                                        <div class="speaker-profile">

                                            <?php if (!empty($speaker['photo'])): ?>

                                                <img
                                                    src="/conference-website/assets/<?php echo htmlspecialchars(
                                                        $speaker['photo']
                                                    ); ?>"
                                                    alt="Speaker photo"
                                                >

                                            <?php else: ?>

                                                <div class="speaker-placeholder">

                                                    <?php echo htmlspecialchars(
                                                        strtoupper(
                                                            substr($speaker['name'], 0, 1)
                                                        )
                                                    ); ?>

                                                </div>

                                            <?php endif; ?>


                                            <strong>
                                                <?php echo htmlspecialchars(
                                                    $speaker['name']
                                                ); ?>
                                            </strong>

                                        </div>

                                    </td>


                                    <!-- TALK TOPIC -->

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $speaker['talk_topic'] ?? 'Not specified'
                                        ); ?>

                                    </td>


                                    <!-- BIOGRAPHY -->

                                    <td class="biography-cell">

                                        <?php

                                            $bio = $speaker['biography'] ?? '';

                                            echo htmlspecialchars(
                                                mb_strimwidth(
                                                    $bio,
                                                    0,
                                                    100,
                                                    '...'
                                                )
                                            );

                                        ?>

                                    </td>


                                    <!-- ACTIONS -->

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="organizer-speakers.php?edit=<?php echo (int) $speaker['id']; ?>"
                                                class="edit-btn"
                                            >
                                                Edit
                                            </a>


                                            <a
                                                href="organizer-speakers.php?delete=<?php echo (int) $speaker['id']; ?>"
                                                class="delete-btn"
                                                onclick="return confirm('Are you sure you want to delete this speaker?');"
                                            >
                                                Delete
                                            </a>

                                        </div>

                                    </td>


                                </tr>

                            <?php endforeach; ?>


                        <?php else: ?>

                            <tr>

                                <td colspan="4" class="empty-table">

                                    No speakers have been added yet.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


    </div>

</main>


<?php include '../config/footer.php'; ?>
