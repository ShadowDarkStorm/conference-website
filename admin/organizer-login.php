<?php

session_start();

require_once '../config/database.php';

if (isset($_SESSION['organizer_id']))
{
    header("Location: organizer-dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    
    if (empty($email) || empty($password))
    {
        $error = "Please enter your email and password.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Please enter a valid email address.";
    }
    else
    {
        try
        {
            $stmt = $pdo->prepare("
                SELECT *
                FROM organizers
                WHERE email = :email
                LIMIT 1
            ");

            $stmt->execute([
                ':email' => $email
            ]);

            $organizer = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($organizer && password_verify($password, $organizer['password']))
            {
                session_regenerate_id(true);

                $_SESSION['organizer_id'] = $organizer['id'];
                $_SESSION['organizer_name'] = $organizer['name'];
                $_SESSION['organizer_email'] = $organizer['email'];

                header("Location: organizer-dashboard.php");
                exit;
            }
            else
            {
                $error = "Incorrect email or password.";
            }
        }
        catch (PDOException $e)
        {
            error_log($e->getMessage());
            $error = "Something went wrong. Please try again.";
        }
    }
}

?>

<?php include '../config/header.php'; ?>
<?php include '../config/navbar.php'; ?>

<link rel="stylesheet" href="/conference-website/assets/css/organizer-login.css">

<main class="organizer-login-page">

    <div class="login-container">

        <div class="login-card">

            <div class="login-icon">
                <span>O</span>
            </div>

            <div class="login-heading">

                <span>ORGANIZER AREA</span>

                <h1>Welcome Back</h1>

                <p>
                    Sign in to manage your conference.
                </p>

            </div>

            <?php if (!empty($error)): ?>

                <div class="login-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="" class="login-form">

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        autocomplete="username"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                </div>

                <button type="submit" class="login-btn">
                    Sign In
                </button>

            </form>

            <div class="login-footer">
                <a href="index.php">← Back to Conference Website</a>
            </div>

        </div>

    </div>

</main>

<?php include '../config/footer.php'; ?>
