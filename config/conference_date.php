<?php

require_once 'database.php';

header('Content-Type: application/json');

try
{
    
    require_once 'current_conference.php';
    
    echo json_encode([
        'success' => true,
        'start_date' => $conference
            ? $conference['start_date']
            : null,

        'end_date' => $conference
            ? $conference['end_date']
            : null,
            
        'venue' => $conference
            ? $conference['venue']
            : null
    ]);

}
catch (PDOException $e)
{

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

}
