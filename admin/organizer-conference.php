
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

try
{

    $stmt = $pdo->query("
        SELECT *
        FROM conference_info
        ORDER BY id DESC
    ");

    $conferences = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
catch (PDOException $e)
{

    error_log($e->getMessage());
    $conferences = [];

}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-conference.css">

<main>

<section class="management-section">

    <div class="container">

        <div class="management-heading">

            <div>

                <span class="section-label">ADMINISTRATION</span>

                <h1>Conference Management</h1>

                <p>
                    Create, search, update and manage all conferences
                    registered on the platform.
                </p>

            </div>

            <a href="add-conference.php" class="add-conference-btn">
                + Add Conference
            </a>

        </div>

        <?php if (isset($_GET['success'])): ?>

            <?php if ($_GET['success'] === 'added'): ?>

                <div class="alert alert-success">
                    Conference added successfully!
                </div>

            <?php elseif ($_GET['success'] === 'updated'): ?>

                <div class="alert alert-success">
                    Conference updated successfully!
                </div>

            <?php endif; ?>

        <?php endif; ?>

        <div class="conference-stats">

            <div class="stat-card">

                <span>Total Conferences</span>

                <h2><?php echo count($conferences); ?></h2>

            </div>

            <div class="stat-card">

                <span>Upcoming Conferences</span>

                <h2>
                    <?php

                    $upcoming = count(array_filter(
                        $conferences,
                        fn($c) =>
                            !empty($c['start_date']) &&
                            strtotime($c['start_date']) > time()
                    ));

                    echo $upcoming;

                    ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Past Conferences</span>

                <h2>
                    <?php

                    $past = count(array_filter(
                        $conferences,
                        fn($c) =>
                            !empty($c['end_date']) &&
                            strtotime($c['end_date']) < time()
                    ));

                    echo $past;

                    ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Total Capacity</span>

                <h2>
                    <?php

                    echo number_format(array_sum(array_map(
                        fn($c) => (int)($c['capacity'] ?? 0),
                        $conferences
                    )));

                    ?>

                </h2>

            </div>

        </div>

        <div class="conferences-container">

            <div class="table-heading">

                <div>

                    <h2>All Conferences</h2>

                    <p>
                        View and manage conference information.
                    </p>

                </div>

            </div>

            <div class="filters">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by title, theme, venue or address..."
                >

            </div>

            <div class="table-wrapper">

                <table class="conferences-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Conference</th>
                            <th>Venue</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Capacity</th>
                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody id="conferencesTable">

                    <?php if (!empty($conferences)): ?>

                        <?php foreach ($conferences as $conference): ?>

                            <tr>

                                <td>
                                    #<?php echo (int)$conference['id']; ?>
                                </td>


                                <td class="conference-name">

                                    <strong>
                                        <?php echo htmlspecialchars(
                                            $conference['title'] ?? '',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                    </strong>

                                    <small>
                                        <?php echo htmlspecialchars(
                                            $conference['theme'] ?? 'No theme',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ); ?>
                                    </small>

                                </td>


                                <td>
                                    <?php echo htmlspecialchars(
                                        $conference['venue'] ?? 'Not specified',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ); ?>
                                </td>


                                <td>

                                    <?php

                                    echo !empty($conference['start_date'])
                                        ? date(
                                            'd M Y',
                                            strtotime($conference['start_date'])
                                        )
                                        : 'Not specified';

                                    ?>

                                </td>


                                <td>

                                    <?php

                                    echo !empty($conference['end_date'])
                                        ? date(
                                            'd M Y',
                                            strtotime($conference['end_date'])
                                        )
                                        : 'Not specified';

                                    ?>

                                </td>


                                <td>
                                    <?php echo number_format(
                                        (int)($conference['capacity'] ?? 0)
                                    ); ?>
                                </td>


                                <td class="action-buttons">

                                    <a
                                        href="edit-conference.php?id=<?php
                                            echo (int)$conference['id'];
                                        ?>"
                                        class="edit-btn"
                                    >
                                        Edit
                                    </a>


                                    <form
                                        action="organizer-conference.php"
                                        method="POST"
                                        class="delete-form"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo (int)$conference['id']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="delete-btn"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7" class="empty-message">
                                No conferences found.
                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>


                <p id="noResults" class="empty-message" hidden>
                    No conferences match your search.
                </p>

            </div>

        </div>

    </div>

</section>

</main>


<script src="/conference-website/assets/js/org-conferences.js"></script>
<script src="/conference-website/assets/js/delete-form.js"></script>

<?php include '../config/footer.php'; ?>
