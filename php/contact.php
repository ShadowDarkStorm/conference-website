<?php

require_once '../config/database.php';

$success = '';
$error = '';

$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message))
    {
        $error = "Please fill in all fields.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Please enter a valid email address.";
    }
    elseif (
        preg_match('/[\r\n]/', $name) ||
        preg_match('/[\r\n]/', $email) ||
        preg_match('/[\r\n]/', $subject)
    )
    {
        $error = "Invalid form information.";
    }
    elseif (
        mb_strlen($name) > 150 ||
        mb_strlen($email) > 150 ||
        mb_strlen($subject) > 255
    )
    {
        $error = "One or more fields exceed the allowed length.";
    }
    else
    {
        try
        {
            $stmt = $pdo->prepare("
                INSERT INTO messages_contact
                    (name, email, subject, message)
                VALUES
                    (:name, :email, :subject, :message)
            ");

            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':message' => $message
            ]);

            $success = "Your message has been sent successfully! We will get back to you soon.";

            $name = '';
            $email = '';
            $subject = '';
            $message = '';
        }
        catch (PDOException $e)
        {
            error_log($e->getMessage());

            $error = "Sorry, your message could not be saved. Please try again later.";
        }
    }
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/contact.css">

<main>

    <section class="contact-section">

        <div class="container">

            <div class="section-heading">

                <span>GET IN TOUCH</span>

                <h2>Contact Us</h2>

                <p>
                    Have a question or need more information?
                    We'd love to hear from you.
                </p>

            </div>

            <div class="contact-container">

                <div class="contact-form-card">

                    <h3>Send Us a Message</h3>

                    <p class="form-description">
                        Fill out the form below and our team
                        will get back to you.
                    </p>

                    <?php if (!empty($success)): ?>

                        <div class="alert success">
                            <?php echo htmlspecialchars($success); ?>
                        </div>

                    <?php endif; ?>

                    <?php if (!empty($error)): ?>

                        <div class="alert error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" action="contact.php">

                        <div class="form-group">

                            <label for="name">Full Name</label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Enter your full name"
                                value="<?php echo htmlspecialchars($name); ?>"
                                maxlength="100"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="email">Email Address</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email address"
                                value="<?php echo htmlspecialchars($email); ?>"
                                maxlength="254"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="subject">Subject</label>

                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                placeholder="What is your message about?"
                                value="<?php echo htmlspecialchars($subject); ?>"
                                maxlength="150"
                                required
                            >

                        </div>

                        <div class="form-group">

                            <label for="message">Message</label>

                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                placeholder="Write your message here..."
                                maxlength="5000"
                                required
                            ><?php echo htmlspecialchars($message); ?></textarea>

                        </div>

                        <button type="submit" class="send-btn">
                            Send Message
                        </button>

                    </form>

                </div>


                <div class="contact-info-card">

                    <h3>Get in Touch</h3>

                    <p>
                        We're here to answer your questions
                        and help you make the most of our conference.
                    </p>

                    <div class="contact-info-item">

                        <div class="info-icon">✉</div>

                        <div>
                            <h4>Email Us</h4>

                            <p>science-conference@gmail.com</p>
                        </div>

                    </div>

                    <div class="contact-info-item">

                        <div class="info-icon">📍</div>

                        <div>
                            <h4>Our Location</h4>

                            <p>Conference Venue</p>
                        </div>

                    </div>


                    <div class="social-section">

                        <h4>Follow Us</h4>

                        <p>
                            Stay connected and follow our latest updates.
                        </p>

                        <div class="social-links">

                            <a href="https://www.facebook.com/universiteconstantine2"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Facebook">
                                Facebook
                            </a>

                            <a href="https://www.instagram.com/universite_constantine2"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Instagram">
                                Instagram
                            </a>

                            <a href="https://www.linkedin.com/company/university-abdelhamid-mehri-constantine-2"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="LinkedIn">
                                LinkedIn
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</main>

<?php include '../config/footer.php'; ?>
