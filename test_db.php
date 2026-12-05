
<?php

require_once __DIR__ . "/config/database.php";

$nom = "Admin";
$prenom = "Conference";

$email = "admin@conference.com";

$password = "Admin@12345";

// Generate a secure password hash
$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO organisateurs
        (name, firstname, email, password)
        VALUES
        (:nom, :prenom, :email, :password)";

$stmt = $pdo->prepare($sql);

try {

    $stmt->execute([
        ":nom" => $nom,
        ":prenom" => $prenom,
        ":email" => $email,
        ":password" => $passwordHash
    ]);

    echo "Organizer account created successfully!";

} catch (PDOException $e) {

    error_log($e->getMessage());

    echo "Could not create organizer account.";

}

?>
