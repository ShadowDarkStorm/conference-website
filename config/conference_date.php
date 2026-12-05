
<?php

require_once 'database.php';

header('Content-Type: application/json');

try {

    $stmt = $pdo->query("
        SELECT start_date
        FROM conference_info
        WHERE id = 1
    ");

    $conference = $stmt->fetch();

    echo json_encode([
        'success' => true,
        'start_date' => $conference
            ? $conference['start_date']
            : null
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}
