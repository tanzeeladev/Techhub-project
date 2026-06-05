<?php

header('Content-Type: application/json');
require_once '../admin/config/db.php';

$items = $pdo->query("
    SELECT id, title, author, type, category, cover_image, link,
           DATE_FORMAT(created_at, '%b %d, %Y') AS date
    FROM elibrary
    ORDER BY created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($items);