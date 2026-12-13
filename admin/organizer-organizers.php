
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$message = '';
$messageType = '';

// ==================================
// DELETE ORGANIZER
// ==================================

if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    try {

        $stmt = $pdo->prepare("
            SELECT photo FROM organizers WHERE id = ?
        ");

        $stmt->execute([$id]);

        $organizer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($organizer) {

            $stmt = $pdo->prepare("
                DELETE FROM organizers WHERE id = ?
            ");

            $stmt->execute([$id]);

            if (!empty($organizer['photo'])) {

                $photoPath = '../' . ltrim($organizer['photo'], '/');

                if (is_file($photoPath)) {
                    unlink($photoPath);
                }
            }

            header("Location: organizer-organizers.php?success=deleted");
            exit;
        }

    } catch (PDOException $e) {

        error_log($e->getMessage());

        $message = "Unable to delete organizer.";
        $messageType = "error";
    }
}

// ==================================
// SUCCESS MESSAGES
// ==================================

if (isset($_GET['success'])) {

    $successMessages = [
        'added' => 'Organizer added successfully!',
        'updated' => 'Organizer information updated successfully!',
        'deleted' => 'Organizer deleted successfully!'
    ];

    if (isset($successMessages[$_GET['success']])) {

        $message = $successMessages[$_GET['success']];
        $messageType = "success";
    }
}

// ==================================
// LOAD ORGANIZERS
// ==================================

$stmt = $pdo->query("
    SELECT *
    FROM organizers
    ORDER BY id ASC
");

$organizers = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
                    View and manage your conference organizing team.
                </p>

            </div>

            <div class="session-count">

                <?php echo count($organizers); ?>
                Total Organizers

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

                    <h2>All Organizers</h2>

                    <p>
                        View and manage organizer information.
                    </p>

                </div>

                <span class="session-count">
                    <?php echo count($organizers); ?> Organizers
                </span>

            </div>

            

            <div style="margin-bottom: 25px;">

                <a
                    href="organizer-organizers-edit.php"
                    class="save-btn"
                >
                    + Add New Organizer
                </a>

            </div>

            <div class="table-container">

                <table class="program-table">

                    <thead>

                        <tr>
                            <th>Organizer</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Institution</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($organizers)): ?>

                            <?php foreach ($organizers as $organizer): ?>

                                <tr>

                                    <td>

                                        <div class="session-title">

                                            <strong>

                                                <?php echo htmlspecialchars(
                                                    $organizer['name']
                                                ); ?>

                                            </strong>

                                            <?php if (!empty($organizer['photo'])): ?>

                                                <img
                                                    src="/<?php echo htmlspecialchars(
                                                        ltrim($organizer['photo'], '/')
                                                    ); ?>"
                                                    alt="Organizer photo"
                                                    style="
                                                        width: 45px;
                                                        height: 45px;
                                                        object-fit: cover;
                                                        border-radius: 50%;
                                                        margin-top: 8px;
                                                    "
                                                >

                                            <?php endif; ?>

                                        </div>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $organizer['email']
                                        ); ?>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $organizer['role'] ?? 'Not specified'
                                        ); ?>

                                    </td>

                                    <td>

                                        <?php echo htmlspecialchars(
                                            $organizer['institution'] ?? 'Not specified'
                                        ); ?>

                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="organizer-organizers-edit.php?edit=<?php echo (int) $organizer['id']; ?>"
                                                class="edit-btn"
                                            >
                                                Edit
                                            </a>

                                            <a
                                                href="organizer-organizers.php?delete=<?php echo (int) $organizer['id']; ?>"
                                                class="delete-btn"
                                                onclick="return confirm('Are you sure you want to delete this organizer?');"
                                            >
                                                Delete
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="5" class="empty-table">

                                    No organizers have been added yet.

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
