
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$message = '';
$messageType = '';

$uploadDir = '../assets/uploads/organizers/';

if (!is_dir($uploadDir))
{
    mkdir($uploadDir, 0755, true);
}

$editOrganizer = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = $pdo->prepare("
        SELECT *
        FROM organizers
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $editOrganizer = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$editOrganizer) {
        header("Location: organizer-organizers.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['organizer_id'] ?? 0);

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $institution = trim($_POST['institution'] ?? '');

    $photo = '';

    if ($name === '' || $email === '')
    {

        $message = "Organizer name and email are required.";
        $messageType = "error";

    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    }
    else
    {

        try
        {

            if ($id > 0) {

                $stmt = $pdo->prepare("
                    SELECT photo
                    FROM organizers
                    WHERE id = ?
                ");

                $stmt->execute([$id]);

                $existingOrganizer = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$existingOrganizer) {
                    throw new RuntimeException("Organizer not found.");
                }

                $photo = $existingOrganizer['photo'] ?? '';
            }

            if (isset($_POST['remove_photo']) && $_POST['remove_photo'] === '1') {

                if (!empty($photo)) {

                    $oldPhoto = '../' . ltrim($photo, '/');

                    if (is_file($oldPhoto)) {
                        unlink($oldPhoto);
                    }
                }

                $photo = '';
            }

            if (
                isset($_FILES['photo']) &&
                $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
            )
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

                $fileName = 'organizer_'
                    . bin2hex(random_bytes(16))
                    . '.'
                    . $allowedTypes[$fileType];

                $destination = $uploadDir . $fileName;

                if (!move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $destination
                )) {
                    throw new RuntimeException(
                        "Unable to save uploaded photo."
                    );
                }

                if (!empty($photo)) {

                    $oldPhoto = '../' . ltrim($photo, '/');

                    if (is_file($oldPhoto)) {
                        unlink($oldPhoto);
                    }
                }

                $photo = 'assets/uploads/organizers/' . $fileName;
            }

            if ($id > 0)
            {

                $stmt = $pdo->prepare("
                    UPDATE organizers
                    SET
                        name = ?,
                        email = ?,
                        role = ?,
                        institution = ?,
                        photo = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $role ?: null,
                    $institution ?: null,
                    $photo ?: null,
                    $id
                ]);

                header("Location: organizer-organizers.php?success=updated");
                exit;

            }

            else
            {

                $stmt = $pdo->prepare("
                    INSERT INTO organizers
                    (name, email, role, institution, photo)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $name,
                    $email,
                    $role ?: null,
                    $institution ?: null,
                    $photo ?: null
                ]);

                header("Location: organizer-organizers.php?success=added");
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

    if ($id > 0)
    {

        $stmt = $pdo->prepare("
            SELECT *
            FROM organizers
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $editOrganizer = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link
    rel="stylesheet"
    href="/conference-website/assets/css/organizer-program.css"
>

<main class="program-page">

    <div class="container">

        <div class="program-heading">

            <div>

                <span class="section-label">
                    ORGANIZER AREA
                </span>

                <h1>Organizer Management</h1>

                <p>
                    Add a new organizer or update existing organizer information.
                </p>

            </div>

        </div>

        <?php if ($message): ?>

            <div class="program-message <?php echo htmlspecialchars($messageType); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>
    
        <section class="program-card">

            <div class="program-card-heading">

                <div>

                    <h2>

                        <?php echo $editOrganizer
                            ? 'Edit Organizer'
                            : 'Add New Organizer'; ?>

                    </h2>

                    <p>
                        Enter the organizer's personal and professional information.
                    </p>

                </div>

            </div>

            <form method="POST" enctype="multipart/form-data" class="program-form"
            >

                <input
                    type="hidden"
                    name="organizer_id"
                    value="<?php echo htmlspecialchars(
                        (string) ($editOrganizer['id'] ?? '')
                    ); ?>"
                >

                <div class="form-group">

                    <label for="name">
                        Organizer Name *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter organizer's full name"
                        value="<?php echo htmlspecialchars(
                            $editOrganizer['name'] ?? ''
                        ); ?>"
                        maxlength="150"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="email">
                        Email Address *
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter email address"
                        value="<?php echo htmlspecialchars(
                            $editOrganizer['email'] ?? ''
                        ); ?>"
                        maxlength="255"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="role">
                        Organizer Role
                    </label>

                    <input
                        type="text"
                        id="role"
                        name="role"
                        placeholder="e.g. Conference Chairperson"
                        value="<?php echo htmlspecialchars(
                            $editOrganizer['role'] ?? ''
                        ); ?>"
                        maxlength="255"
                    >

                </div>

                <div class="form-group">

                    <label for="institution">
                        Institution
                    </label>

                    <input
                        type="text"
                        id="institution"
                        name="institution"
                        placeholder="e.g. University of Constantine"
                        value="<?php echo htmlspecialchars(
                            $editOrganizer['institution'] ?? ''
                        ); ?>"
                        maxlength="255"
                    >

                </div>

                <div class="form-group">

                    <label for="photo">
                        Profile Photo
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

                    <?php if (!empty($editOrganizer['photo'])): ?>

                        <div class="current-photo">

                            <img
                                src="/conference-website/<?php echo htmlspecialchars(
                                    ltrim($editOrganizer['photo'], '/')
                                ); ?>"
                                alt="Current organizer photo"
                                style="
                                    width: 100px;
                                    height: 100px;
                                    object-fit: cover;
                                    border-radius: 8px;
                                "
                            >

                            <span>
                                Current Organizer Photo
                            </span>

                            <label style="margin-top: 10px;">

                                <input
                                    type="checkbox"
                                    name="remove_photo"
                                    value="1"
                                >

                                Remove current photo

                            </label>

                        </div>

                    <?php endif; ?>

                </div>

                <div class="form-actions">

                    <button type="submit" class="save-btn">

                        <?php echo $editOrganizer
                            ? 'Update Organizer'
                            : 'Add Organizer'; ?>

                    </button>

                    <a
                        href="organizer-organizers.php"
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
