
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$success = '';
$error = '';

$uploadDirectory = '../assets/uploads/organizers/';
$uploadPath = '/conference-website/assets/uploads/organizers/';

if (!is_dir($uploadDirectory)) {
    mkdir($uploadDirectory, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $organizerId = filter_input(INPUT_POST, 'organizer_id', FILTER_VALIDATE_INT);

    $role = trim($_POST['role'] ?? '');
    $institution = trim($_POST['institution'] ?? '');

    $removePhoto = isset($_POST['remove_photo']);

    if (!$organizerId) {

        $error = 'Invalid organizer selected.';

    } else {

        try {

            $stmt = $pdo->prepare("
                SELECT id, photo
                FROM organizers
                WHERE id = ?
            ");

            $stmt->execute([$organizerId]);

            $organizer = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$organizer) {

                $error = 'Organizer not found.';

            } else {

                $photo = $organizer['photo'];

                // Remove existing photo
                if ($removePhoto) {

                    if ($photo && file_exists('../' . ltrim($photo, '/'))) {
                        unlink('../' . ltrim($photo, '/'));
                    }

                    $photo = null;
                }

                // Upload new photo
                if (
                    isset($_FILES['photo']) &&
                    $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE
                ) {

                    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                        throw new Exception('Photo upload failed.');
                    }

                    $allowedTypes = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    $fileType = mime_content_type($_FILES['photo']['tmp_name']);

                    if (!isset($allowedTypes[$fileType])) {
                        throw new Exception('Only JPG, PNG and WEBP images are allowed.');
                    }

                    if ($_FILES['photo']['size'] > 5 * 1024 * 1024) {
                        throw new Exception('Photo must not exceed 5MB.');
                    }

                    $extension = $allowedTypes[$fileType];

                    $newFileName = 'organizer_' . $organizerId . '_' . bin2hex(random_bytes(8)) . '.' . $extension;

                    $destination = $uploadDirectory . $newFileName;

                    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destination)) {
                        throw new Exception('Unable to save uploaded photo.');
                    }

                    // Delete old photo after successful upload
                    if ($photo && file_exists('../' . ltrim($photo, '/'))) {
                        unlink('../' . ltrim($photo, '/'));
                    }

                    $photo = $uploadPath . $newFileName;
                }

                $stmt = $pdo->prepare("
                    UPDATE organizers
                    SET role = ?,
                        institution = ?,
                        photo = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $role ?: null,
                    $institution ?: null,
                    $photo,
                    $organizerId
                ]);

                $success = 'Organizer information updated successfully.';
            }

        } catch (Exception $e) {

            error_log($e->getMessage());
            $error = $e->getMessage();

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $error = 'A database error occurred. Please try again.';

        }

    }

}

$stmt = $pdo->query("
    SELECT id, name, email, role, institution, photo
    FROM organizers
    ORDER BY id ASC
");

$organizers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-organizers.css">

<main class="team-page">

    <div class="container">

        <div class="team-heading">

            <div>
                <span class="section-label">ORGANIZER AREA</span>

                <h1>Edit Organizing Team</h1>

                <p>
                    Manage how your organizing team appears on the conference website.
                    Update their roles, institutions and profile photos.
                </p>
            </div>

        </div>


        <?php if ($success): ?>

            <div class="alert alert-success">
                <?php echo htmlspecialchars($success); ?>
            </div>

        <?php endif; ?>


        <?php if ($error): ?>

            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>


        <div class="team-list">

            <?php if (!empty($organizers)): ?>

                <?php foreach ($organizers as $organizer): ?>

                    <form
                        class="team-card"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        <input
                            type="hidden"
                            name="organizer_id"
                            value="<?php echo (int)$organizer['id']; ?>"
                        >

                        <div class="team-card-header">

                            <div class="member-photo">

                                <?php if (!empty($organizer['photo'])): ?>

                                    <img
                                        src="<?php echo htmlspecialchars(
                                            $organizer['photo']
                                        ); ?>"
                                        alt="Organizer photo"
                                    >

                                <?php else: ?>

                                    <div class="photo-placeholder">
                                        <?php echo strtoupper(substr($organizer['name'], 0, 1)); ?>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="member-info">

                                <h2>
                                    <?php echo htmlspecialchars($organizer['name']); ?>
                                </h2>

                                <p>
                                    <?php echo htmlspecialchars($organizer['email']); ?>
                                </p>

                            </div>

                        </div>


                        <div class="team-form-fields">

                            <div class="form-group">

                                <label>Organizer Role</label>

                                <input
                                    type="text"
                                    name="role"
                                    value="<?php echo htmlspecialchars($organizer['role'] ?? ''); ?>"
                                    placeholder="e.g. Conference Chairperson"
                                >

                            </div>


                            <div class="form-group">

                                <label>Institution</label>

                                <input
                                    type="text"
                                    name="institution"
                                    value="<?php echo htmlspecialchars($organizer['institution'] ?? ''); ?>"
                                    placeholder="e.g. University of Constantine"
                                >

                            </div>


                            <div class="form-group photo-upload">

                                <label>Profile Photo</label>

                                <input
                                    type="file"
                                    name="photo"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small>
                                    JPG, PNG or WEBP. Maximum size: 5MB.
                                </small>

                            </div>


                            <?php if (!empty($organizer['photo'])): ?>

                                <div class="remove-photo">

                                    <label>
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


                        <div class="team-card-footer">

                            <button type="submit" class="save-btn">
                                Save Changes
                            </button>

                        </div>

                    </form>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-team">
                    <h2>No organizers found</h2>
                    <p>There are currently no organizers registered in the database.</p>
                </div>

            <?php endif; ?>

        </div>

    </div>

</main>

<?php include '../config/footer.php'; ?>
