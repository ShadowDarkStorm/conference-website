
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$message = '';
$messageType = '';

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

                $photoPath = '../assets/' . $speaker['photo'];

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
                    View and manage your conference speakers.
                </p>

            </div>

            <div class="speaker-count">

                <strong>
                    <?php echo count($speakers); ?>
                </strong>

                <span>Total Speakers</span>

            </div>

        </div>

        <?php if ($message): ?>

            <div class="alert alert-<?php echo htmlspecialchars($messageType); ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>

        <div class="speaker-add-action">

            <a href="organizer-speakers-edit.php" class="save-btn">
                + Add New Speaker
            </a>

        </div>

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
                                    
                                    <td>

                                        <div class="speaker-profile">

                                            <?php if (!empty($speaker['photo'])): ?>

                                                <img
                                                    src="/conference-website/assets/<?php echo htmlspecialchars($speaker['photo']); ?>"
                                                    alt="Speaker photo"
                                                >

                                            <?php else: ?>

                                                <div class="speaker-placeholder">

                                                    <?php echo htmlspecialchars(
                                                        strtoupper(substr($speaker['name'], 0, 1))
                                                    ); ?>

                                                </div>

                                            <?php endif; ?>

                                            <strong>
                                                <?php echo htmlspecialchars($speaker['name']); ?>
                                            </strong>

                                        </div>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $speaker['talk_topic'] ?? 'Not specified'
                                        ); ?>

                                    </td>

                                    <td class="biography-cell">

                                        <?php

                                        $bio = $speaker['biography'] ?? '';

                                        echo htmlspecialchars(
                                            mb_strimwidth($bio, 0, 100, '...')
                                        );

                                        ?>

                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="organizer-speakers-edit.php?edit=<?php echo (int) $speaker['id']; ?>"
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
