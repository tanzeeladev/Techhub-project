<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/config/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM careers WHERE status = 'active' ORDER BY created_at DESC");
    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'jobs'    => $jobs
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'jobs'    => [],
        'message' => $e->getMessage()
    ]);
}
?>
