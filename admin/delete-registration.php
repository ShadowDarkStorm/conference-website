<?php

require_once 'organizer-auth.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: organizer-register.php');
    exit;
}

if (!isset($_POST['id']) || !ctype_digit($_POST['id'])) {
    header('Location: organizer-register.php');
    exit;
}

$id = (int)$_POST['id'];

try {

    $stmt = $pdo->prepare("
        DELETE FROM registrations
        WHERE id = ?
    ");

    $stmt->execute([$id]);

} catch (PDOException $e) {

    error_log($e->getMessage());

}

header('Location: organizer-register.php');
exit;
