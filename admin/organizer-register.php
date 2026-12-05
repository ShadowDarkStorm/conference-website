
<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

try
{
    $stmt = $pdo->query("
        SELECT *
        FROM registrations
        ORDER BY created_at DESC
    ");

    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
catch (PDOException $e)
{
    error_log($e->getMessage());
    $registrations = [];
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-registeration.css">

<main>

<section class="management-section">

    <div class="container">

        <div class="management-heading">

            <div>
                <span class="section-label">ADMINISTRATION</span>

                <h1>Registration Management</h1>

                <p>
                    Manage conference registrations, update participant
                    information and monitor registration statuses.
                </p>
            </div>

        </div>


        <!-- Statistics -->
        <div class="registration-stats">

            <div class="stat-card">
                <span>Total Registrations</span>
                <h2><?php echo count($registrations); ?></h2>
            </div>

            <div class="stat-card">
                <span>Pending</span>
                <h2>
                    <?php
                    echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'pending'));
                    ?>
                </h2>
            </div>

            <div class="stat-card">
                <span>Confirmed</span>
                <h2>
                    <?php
                    echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'confirmed'));
                    ?>
                </h2>
            </div>

            <div class="stat-card">
                <span>Rejected</span>
                <h2>
                    <?php
                    echo count(array_filter($registrations,
                        fn($r) => $r['status'] === 'rejected'));
                    ?>
                </h2>
            </div>

        </div>


        <!-- Registrations Table -->
        <div class="registrations-container">

            <div class="table-heading">

                <div>
                    <h2>All Registrations</h2>
                    <p>View and manage registered participants.</p>
                </div>

            </div>


            <!-- Search and Filters -->
            <div class="filters">

                <input
                    type="text"
                    id="searchInput"
                    placeholder="Search by name, email or institution..."
                >

                <select id="categoryFilter">

                    <option value="">All Categories</option>
                    <option value="Student">Student</option>
                    <option value="Professional">Professional</option>
                    <option value="Academic">Academic</option>

                </select>


                <select id="statusFilter">

                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="rejected">Rejected</option>
                    <option value="waitlisted">Waitlisted</option>

                </select>

            </div>


            <div class="table-wrapper">

                <table class="registrations-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Participant</th>
                            <th>Email</th>
                            <th>Category</th>
                            <th>Institution</th>
                            <th>Date Registered</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="registrationsTable">

                    <?php if (!empty($registrations)): ?>

                        <?php foreach ($registrations as $registration): ?>

                            <tr>

                                <td>
                                    #<?php echo (int)$registration['id']; ?>
                                </td>

                                <td class="participant-name">

                                    <?php
                                    echo htmlspecialchars(
                                        $registration['first_name'] . ' ' .
                                        $registration['last_name']
                                    );
                                    ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['email']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($registration['category']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars(
                                        $registration['institution'] ?? 'N/A'
                                    ); ?>
                                </td>

                                <td>
                                    <?php
                                    echo date(
                                        'd M Y',
                                        strtotime($registration['created_at'])
                                    );
                                    ?>
                                </td>

                                <td>

                                    <span class="status-badge status-<?php
                                        echo htmlspecialchars($registration['status'] ?? 'pending');
                                    ?>">
                                        <?php
                                        echo ucfirst(htmlspecialchars(
                                            $registration['status'] ?? 'pending'
                                        ));
                                        ?>
                                    </span>

                                </td>

                                <td class="action-buttons">

                                    <a
                                        class="edit-btn"
                                        href="edit-registration.php?id=<?php
                                            echo (int)$registration['id'];
                                        ?>"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="delete-registration.php"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this registration?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?php echo (int)$registration['id']; ?>"
                                        >

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="empty-message">
                                No registrations found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

                <p id="noResults" class="empty-message" hidden>
                    No registrations match your search.
                </p>

            </div>

        </div>

    </div>

</section>

</main>


<script>

const searchInput = document.getElementById('searchInput');
const categoryFilter = document.getElementById('categoryFilter');
const statusFilter = document.getElementById('statusFilter');

const rows = document.querySelectorAll('#registrationsTable tr');
const noResults = document.getElementById('noResults');

function filterRegistrations() {

    const search = searchInput.value.toLowerCase();
    const category = categoryFilter.value.toLowerCase();
    const status = statusFilter.value.toLowerCase();

    let visibleCount = 0;

    rows.forEach(row => {

        const text = row.textContent.toLowerCase();

        const matchesSearch = text.includes(search);

        const matchesCategory =
            !category || row.cells[3]?.textContent.trim().toLowerCase() === category;

        const matchesStatus =
            !status || row.cells[6]?.textContent.trim().toLowerCase() === status;

        const visible =
            matchesSearch && matchesCategory && matchesStatus;

        row.style.display = visible ? '' : 'none';

        if (visible && row.cells.length > 1) {
            visibleCount++;
        }

    });

    noResults.hidden = visibleCount !== 0;

}

searchInput.addEventListener('input', filterRegistrations);
categoryFilter.addEventListener('change', filterRegistrations);
statusFilter.addEventListener('change', filterRegistrations);

</script>

<?php include '../config/footer.php'; ?>
