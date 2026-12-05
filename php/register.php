<?php include 'registeration_code.php'; ?>
<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/register.css">
<script src="../assets/js/register.js"></script>

<main>

<section class="registration-section">

    <div class="container">

        <div class="section-heading">
            <span>JOIN OUR CONFERENCE</span>

            <h2>Participant Registration</h2>

            <p>
                Complete the form below to reserve your place
                and participate in our conference.
            </p>
        </div>

        <?php if ($success): ?>

            <div class="success-message">
                <h3>Registration Successful!</h3>

                <p>
                    Thank you for registering.
                    Your registration has been received successfully.
                </p>
            </div>

        <?php else: ?>

            <?php if (!empty($error)): ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form
                action=""
                method="POST"
                enctype="multipart/form-data"
                class="registration-form"
            >

                <div class="form-heading">
                    <h3>Personal Information</h3>
                    <p>Fields marked with * are required.</p>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="last_name">Last Name *</label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            required
                            value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="first_name">First Name *</label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            required
                            value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail Address *</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            required
                            value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group full-width">
                        <label for="organization">
                            Organization / Institution *
                        </label>

                        <input
                            type="text"
                            id="organization"
                            name="organization"
                            required
                            value="<?php echo htmlspecialchars($_POST['organization'] ?? ''); ?>"
                        >
                    </div>

                    <div class="form-group full-width">

                        <label for="category">
                            Participant Category *
                        </label>

                        <select id="category" name="category" required>

                            <option value="">Select your category</option>

                            <option value="Student"
                                <?php echo (($_POST['category'] ?? '') === 'Student') ? 'selected' : ''; ?>>
                                Student
                            </option>

                            <option value="Professional"
                                <?php echo (($_POST['category'] ?? '') === 'Professional') ? 'selected' : ''; ?>>
                                Professional
                            </option>

                            <option value="Academic"
                                <?php echo (($_POST['category'] ?? '') === 'Academic') ? 'selected' : ''; ?>>
                                Academic
                            </option>

                        </select>

                    </div>

                    <div
                        class="form-group full-width"
                        id="certificate-group"
                        style="display: <?php echo (($_POST['category'] ?? '') === 'Student') ? 'block' : 'none'; ?>;"
                    >

                        <label for="certificate">
                            Enrollment Certificate *
                        </label>

                        <input
                            type="file"
                            id="certificate"
                            name="certificate"
                            accept=".pdf,.jpg,.jpeg,.png"
                        >

                        <small>
                            Accepted formats: PDF, JPG, PNG. Maximum size: 5MB.
                        </small>

                    </div>

                </div>

                <div class="sessions-group">

                    <h3>Desired Sessions *</h3>

                    <p>Select the sessions you wish to attend.</p>

                    <div class="sessions-list">

                        <?php if (!empty($sessions_list)): ?>

                            <?php foreach ($sessions_list as $session): ?>

                                <label class="session-option">

                                    <input
                                        type="checkbox"
                                        name="sessions[]"
                                        value="<?php echo (int)$session['id']; ?>"
                                        <?php
                                        echo in_array(
                                            $session['id'],
                                            $_POST['sessions'] ?? []
                                        ) ? 'checked' : '';
                                        ?>
                                    >

                                    <span>
                                        <?php echo htmlspecialchars($session['title']); ?>
                                    </span>

                                </label>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <p>No sessions are currently available.</p>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="terms-group">

                    <label>

                        <input
                            type="checkbox"
                            name="terms"
                            required
                            <?php echo isset($_POST['terms']) ? 'checked' : ''; ?>
                        >

                        <span>
                            I accept the
                            <a href="#" target="_blank">terms of use</a>
                            and agree to the processing of my registration information.
                        </span>

                    </label>

                </div>

                <div class="form-actions">

                    <button type="submit" class="submit-btn">
                        Complete Registration
                    </button>

                </div>

            </form>

        <?php endif; ?>

    </div>

</section>

</main>

<?php include '../config/footer.php'; ?>