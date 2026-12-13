
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$message = '';
$messageType = '';

$uploadDir = '../assets/uploads/speakers/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// ==================================
// GET SPEAKER FOR EDITING
// ==================================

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

    if (!$editSpeaker) {
        header("Location: organizer-speakers.php");
        exit;
    }
}

// ==================================
// ADD / UPDATE SPEAKER
// ==================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['speaker_id'] ?? 0);

    $name = trim($_POST['name'] ?? '');
    $biography = trim($_POST['biography'] ?? '');
    $talkTopic = trim($_POST['talk_topic'] ?? '');

    $photo = $_POST['existing_photo'] ?? '';

    if ($name === '') {

        $message = "Speaker name is required.";
        $messageType = "error";

    }
    else
    {

        try
        {

            if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE)
            {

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

                $fileName = bin2hex(random_bytes(16))
                    . '.' . $allowedTypes[$fileType];

                $destination = $uploadDir . $fileName;

                if (!move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $destination
                )) {
                    throw new RuntimeException(
                        "Unable to save uploaded photo."
                    );
                }

                if ($id > 0 && !empty($photo))
                {

                    $oldPhoto = '../assets/' . $photo;

                    if (is_file($oldPhoto)) {
                        unlink($oldPhoto);
                    }
                }

                $photo = "uploads/speakers/" . $fileName;
            }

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

// ==================================
// LOAD SPEAKER AGAIN AFTER POST ERROR
// ==================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {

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

        <div class="speaker-heading">

            <div>

                <span class="section-label">
                    ORGANIZER AREA
                </span>

                <h1>Speaker Management</h1>

                <p>
                    Add a new speaker or update existing speaker information.
                </p>

            </div>

        </div>

        <?php if ($message): ?>

            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>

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

                <input
                    type="hidden"
                    name="speaker_id"
                    value="<?php echo htmlspecialchars(
                        (string) ($editSpeaker['id'] ?? '')
                    ); ?>"
                >

                <input
                    type="hidden"
                    name="existing_photo"
                    value="<?php echo htmlspecialchars(
                        $editSpeaker['photo'] ?? ''
                    ); ?>"
                >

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

                <div class="form-actions">

                    <button type="submit" class="save-btn">

                        <?php echo $editSpeaker
                            ? 'Update Speaker'
                            : 'Add Speaker'; ?>

                    </button>

                    <a
                        href="organizer-speakers.php"
                        class="cancel-btn"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </section>

    </div>

</main>

<?php include '../config/footer.php'; ?>
