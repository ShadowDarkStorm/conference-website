<?php

$stmt = $pdo->query("
SELECT *
FROM conference_info
WHERE end_date >= NOW()
ORDER BY
CASE
    WHEN start_date <= NOW() THEN 0
    ELSE 1
END ASC,
start_date ASC
LIMIT 1
");

$conference = $stmt->fetch();

