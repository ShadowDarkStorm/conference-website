
<?php

require_once '../config/database.php';

$success = false;
$error = '';

$sessions_list = [];

$allowed_categories = [
    'Student',
    'Professional',
    'Academic'
];

$max_file_size = 5 * 1024 * 1024;

$upload_dir = '../assets/uploads/certificates/';

try
{
    $stmt = $pdo->query("
        SELECT id, title
        FROM program
        ORDER BY id ASC
    ");

    $sessions_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

}
catch (PDOException $e)
{
    error_log($e->getMessage());
    $sessions_list = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $string_fields = [
        'last_name',
        'first_name',
        'email',
        'phone',
        'organization',
        'category'
    ];

    foreach ($string_fields as $field)
    {
        if (!isset($_POST[$field]) || !is_string($_POST[$field]))
        {
            $error = "Invalid form submission.";
            break;
        }
    }

    if (empty($error))
    {

        $last_name = trim(strip_tags($_POST['last_name']));
        $first_name = trim(strip_tags($_POST['first_name']));
        $email = trim($_POST['email']);
        $phone = trim(strip_tags($_POST['phone']));
        $organization = trim(strip_tags($_POST['organization']));
        $category = trim($_POST['category']);

        if (
            $last_name === '' ||
            $first_name === '' ||
            $email === '' ||
            $phone === '' ||
            $organization === '' ||
            $category === ''
        )
        {

            $error = "Please complete all required fields.";

        }

        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $error = "Please enter a valid email address.";

        }

        elseif (!in_array($category, $allowed_categories, true)) {

            $error = "Invalid participant category.";

        }

        elseif(
            !isset($_POST['sessions']) ||
            !is_array($_POST['sessions']) ||
            empty($_POST['sessions'])
        )
        {

            $error = "Please select at least one session.";

        }

        elseif (!isset($_POST['terms'])) {

            $error = "You must accept the terms and conditions.";

        }

        else
        {
            $sessions = $_POST['sessions'];
            $valid_sessions = [];

            foreach ($sessions as $session_id) {

                if (
                    !is_string($session_id) ||
                    !ctype_digit($session_id) ||
                    (int)$session_id <= 0
                ) {
                    $error = "Invalid session selection.";
                    break;
                }

                $valid_sessions[] = (int)$session_id;
            }

            $valid_sessions = array_unique($valid_sessions);
            if (empty($error)) {

                $placeholders = implode(
                    ',',
                    array_fill(0, count($valid_sessions), '?')
                );

                try
                {

                    $stmt = $pdo->prepare("
                        SELECT id
                        FROM program
                        WHERE id IN ($placeholders)
                    ");

                    $stmt->execute(array_values($valid_sessions));

                    $existing_sessions = $stmt->fetchAll(PDO::FETCH_COLUMN);

                    $existing_sessions = array_map(
                        'intval',
                        $existing_sessions
                    );

                    sort($existing_sessions);

                    $submitted_sessions = array_values($valid_sessions);
                    sort($submitted_sessions);

                    if ($existing_sessions !== $submitted_sessions)
                    {
                        $error = "One or more selected sessions are invalid.";
                    }

                }
                catch (PDOException $e)
                {

                    error_log($e->getMessage());
                    $error = $e->getMessage();//"Unable to validate selected sessions.";

                }
            }


            $certificate = null;

            if (empty($error) && $category === 'Student') {

                if (
                    !isset($_FILES['certificate']) ||
                    !is_array($_FILES['certificate'])
                ) {

                    $error = "Students must upload an enrollment certificate.";

                } else {

                    $file = $_FILES['certificate'];

                    if ($file['error'] !== UPLOAD_ERR_OK) {

                        $error = "Certificate upload failed.";

                    }

                    elseif (
                        !is_uploaded_file($file['tmp_name'])
                    ) {

                        $error = "Invalid uploaded file.";

                    }

                    elseif ($file['size'] <= 0 || $file['size'] > $max_file_size) {

                        $error = "Certificate must not exceed 5MB.";

                    }

                    else {

                        // Determine actual MIME type
                        $finfo = new finfo(FILEINFO_MIME_TYPE);

                        $mime_type = $finfo->file($file['tmp_name']);

                        $allowed_types = [
                            'application/pdf' => 'pdf',
                            'image/jpeg' => 'jpg',
                            'image/png' => 'png'
                        ];

                        if (!isset($allowed_types[$mime_type])) {

                            $error = "Only PDF, JPG and PNG files are accepted.";

                        }

                        else {

                            // Create dedicated upload directory
                            if (
                                !is_dir($upload_dir) &&
                                !mkdir($upload_dir, 0755, true)
                            ) {

                                $error = "Unable to create upload directory.";

                            }

                            elseif (!is_writable($upload_dir)) {

                                $error = "Upload directory is not writable.";

                            }

                            else {

                                // Generate a secure random filename
                                $extension = $allowed_types[$mime_type];

                                $filename = bin2hex(random_bytes(16))
                                    . '.' . $extension;

                                $destination = $upload_dir . $filename;

                                if (
                                    move_uploaded_file(
                                        $file['tmp_name'],
                                        $destination
                                    )
                                ) {

                                    // Save only the relative file path
                                    $certificate = 'assets/uploads/certificates/'
                                        . $filename;

                                } else {

                                    $error = "Certificate upload failed.";

                                }
                            }
                        }
                    }
                }
            }


            if (empty($error)) {

                try
                {
                    $pdo->beginTransaction();

                    $stmt = $pdo->prepare("
                        INSERT INTO registrations
                        (
                            last_name,
                            first_name,
                            email,
                            phone,
                            institution,
                            category,
                            certificate
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");

                    $stmt->execute([
                        $last_name,
                        $first_name,
                        $email,
                        $phone,
                        $organization,
                        $category,
                        $certificate
                    ]);

                    $registration_id = $pdo->lastInsertId();

                    $session_stmt = $pdo->prepare("
                        INSERT INTO registration_sessions
                        (registration_id, session_id)
                        VALUES (?, ?)
                    ");

                    foreach ($valid_sessions as $session_id) {

                        $session_stmt->execute([
                            $registration_id,
                            $session_id
                        ]);

                    }

                    $pdo->commit();

                    $success = true;

                } catch (PDOException $e) {

                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }

                    error_log($e->getMessage());

                    $error = "Registration failed. Please try again.";

                }
            }
        }
    }
}

?>
