<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'config/db.php';

try {
    $stmt = $pdo->query("SELECT id, title, category, summary, content, image_url, created_at FROM blogs ORDER BY id DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fix image URLs so they work from pages/blog.html
    foreach ($blogs as &$blog) {
        if (!empty($blog['image_url'])) {
            $img = trim($blog['image_url']);

            // If it's already a full URL (http/https), leave it as-is
            if (strpos($img, 'http') === 0) {
                $blog['image_url'] = $img;
            } else {
                // Remove any leading slash or 'admin/' prefix duplication
                $img = ltrim($img, '/');

                // pages/blog.html is one level deep, so we go ../
                // admin/uploads/file.jpg → ../admin/uploads/file.jpg
                $blog['image_url'] = '../' . $img;
            }
        }
    }
    unset($blog); // Break the reference

    echo json_encode(['success' => true, 'blogs' => $blogs]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'blogs' => [], 'error' => $e->getMessage()]);
}
?>