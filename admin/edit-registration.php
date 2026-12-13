<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

$id = (int)$_GET['id'];

try {

    $stmt = $pdo->prepare("
        SELECT *
        FROM registrations
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $registration = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$registration) {
        header('Location: organizer-register.php');
        exit;
    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    die("Unable to retrieve registration.");

}


$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $institution = trim($_POST['institution'] ?? '');
    $category = $_POST['category'] ?? '';
    $status = $_POST['status'] ?? '';

    $allowedCategories = [
        'Student',
        'Professional',
        'Academic'
    ];

    $allowedStatuses = [
        'pending',
        'confirmed',
        'rejected'
    ];

    if ($first_name === '' || $last_name === '') {
        $errors[] = "First name and last name are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (!in_array($category, $allowedCategories, true)) {
        $errors[] = "Invalid registration category.";
    }

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = "Invalid registration status.";
    }

    if (strlen($first_name) > 100 || strlen($last_name) > 100) {
        $errors[] = "Names must not exceed 100 characters.";
    }

    if (strlen($email) > 150 || strlen($phone) > 30 || strlen($institution) > 255) {
        $errors[] = "One or more fields exceed their maximum length.";
    }

    if (empty($errors)) {

        try {

            $stmt = $pdo->prepare("
                UPDATE registrations
                SET
                    first_name = ?,
                    last_name = ?,
                    email = ?,
                    phone = ?,
                    institution = ?,
                    category = ?,
                    status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $first_name,
                $last_name,
                $email,
                $phone ?: null,
                $institution ?: null,
                $category,
                $status,
                $id
            ]);

            header('Location: organizer-register.php');
            exit;

        } catch (PDOException $e) {

            error_log($e->getMessage());
            $errors[] = "Unable to update registration.";

        }

    }

    $registration = array_merge($registration, [
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $phone,
        'institution' => $institution,
        'category' => $category,
        'status' => $status
    ]);

}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/organizer-navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/edit-registeration.css">
<script src="../assets/js/register.js"></script>

<main>

<section class="management-section">

<div class="container">

    <div class="edit-container">

        <a href="organizer-register.php" class="back-link">
            &larr; Back to Registrations
        </a>

        <div class="edit-heading">

            <span class="section-label">REGISTRATION MANAGEMENT</span>

            <h1>Edit Registration</h1>

            <p>
                Update the participant's information and registration status.
            </p>

        </div>


        <?php if (!empty($errors)): ?>

            <div class="error-message">

                <?php foreach ($errors as $error): ?>

                    <p><?php echo htmlspecialchars($error); ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>


        <form method="POST" class="registration-form">

            <div class="form-grid">

                <div class="form-group">

                    <label>First Name</label>

                    <input
                        type="text"
                        name="first_name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($registration['first_name']); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Last Name</label>

                    <input
                        type="text"
                        name="last_name"
                        maxlength="100"
                        value="<?php echo htmlspecialchars($registration['last_name']); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        maxlength="150"
                        value="<?php echo htmlspecialchars($registration['email']); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        maxlength="30"
                        value="<?php echo htmlspecialchars($registration['phone'] ?? ''); ?>"
                    >

                </div>


                <div class="form-group full-width">

                    <label>Institution</label>

                    <input
                        type="text"
                        name="institution"
                        maxlength="255"
                        value="<?php echo htmlspecialchars($registration['institution'] ?? ''); ?>"
                    >

                </div>


                <div class="form-group">

                    <label>Registration Category</label>

                    <select id="category" name="category" required>

                        <?php
                        $categories = [
                            'Student',
                            'Professional',
                            'Academic'
                        ];
                        ?>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?php echo $category; ?>"
                                <?php echo $registration['category'] === $category ? 'selected' : ''; ?>
                            >
                                <?php echo $category; ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label>Registration Status</label>

                    <select name="status" required>

                        <option value="pending"
                            <?php echo $registration['status'] === 'pending' ? 'selected' : ''; ?>>
                            Pending
                        </option>

                        <option value="confirmed"
                            <?php echo $registration['status'] === 'confirmed' ? 'selected' : ''; ?>>
                            Confirmed
                        </option>

                        <option value="rejected"
                            <?php echo $registration['status'] === 'rejected' ? 'selected' : ''; ?>>
                            Rejected
                        </option>

                    </select>

                </div>

                <div
                    class="form-group full-width"
                    id="certificate-group"
                >

                    <label>Enrollment Certificate</label>
                    <?php $path = '/conference-website/' . $registration['certificate']; ?>
                    
                    <?php if(file_exists($path)): ?>

                        <img
                            src="<?php echo $path?>"
                            alt="Enrollment Certificate"
                            class="img-fluid"
                            style="max-width: 100%; height: auto; border-radius: 8px;"
                        >
                    
                    <?php else: ?>

                        <p>Doesn't have certificate</p>

                    <?php endif; ?>

                </div>
                
            </div>


            <div class="form-actions">

                <a href="organizer-register.php" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

</section>

</main>

<?php include '../config/footer.php'; ?>
