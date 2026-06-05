<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$success = '';
$error = '';

// 1. DELETE LOGIC
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Pehle image path nikaalte hain taake file system se bhi delete kar sakein (Optional but Recommended)
    $stmtImg = $pdo->prepare("SELECT image_url FROM blogs WHERE id = ?");
    $stmtImg->execute([$id]);
    $imgData = $stmtImg->fetch();

    $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
    if ($stmt->execute([$id])) {
        // Agar image server par save thi to usse delete kar dein
        if ($imgData && !empty($imgData['image_url']) && strpos($imgData['image_url'], 'http') !== 0) {
            $fullPath = __DIR__ . '/../' . str_replace('admin/', '', $imgData['image_url']);
            if (file_exists($fullPath)) { unlink($fullPath); }
        }
        $success = 'Blog deleted successfully.';
    } else {
        $error = 'Failed to delete blog.';
    }
}

// 2. FETCH ALL BLOGS
$blogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">

    <style>
        /* Table Styling */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; border-radius: 8px; overflow: hidden; }
        .data-table th, .data-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .data-table th { background-color: #f8f9fa; color: #555; font-weight: 600; }
        .data-table tr:hover { background-color: #fafafa; }
        
        /* Image Thumbnail */
        .img-thumb { 
            width: 60px; 
            height: 45px; 
            object-fit: cover; 
            border-radius: 5px; 
            border: 1px solid #ddd;
            display: block;
        }

        /* Action Buttons */
        .actions { display: flex; gap: 10px; }
        .btn-sm { padding: 6px 10px; border-radius: 4px; font-size: 0.85rem; text-decoration: none; display: inline-block; }
        .btn-warning { background: #ffc107; color: #000; }
        .btn-danger { background: #dc3545; color: #fff; }
        
        .truncate { 
            max-width: 200px; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
        }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; border: 1px solid transparent; }
        .alert-success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .alert-danger { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
    </style>
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <div class="main-content">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px;">
                    <button class="mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <h2>Manage Blogs</h2>
                </div>
                <div class="admin-info">
                    <span><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></span>
                    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)) ?></div>
                </div>
            </div>

            <div class="content-area">
                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
                <?php endif; ?>

                <div class="content-card">
                    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
                        <h3><i class="fas fa-blog"></i> All Blogs</h3>
                        <a href="blog_form.php" class="btn btn-primary" style="background:#ad0a0a; color:#fff; padding:10px 15px; text-decoration:none; border-radius:5px;">
                            <i class="fas fa-plus"></i> Add New Blog
                        </a>
                    </div>

                    <?php if (empty($blogs)): ?>
                        <div class="empty-state" style="text-align:center; padding:40px;">
                            <i class="fas fa-blog" style="font-size:3rem; color:#ccc;"></i>
                            <h4>No blogs yet</h4>
                            <p>Click "Add New Blog" to create your first blog post.</p>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($blogs as $i => $blog): ?>
                                        <tr>
                                            <td><?= $i + 1 ?></td>
                                            <td>
                                                <?php if (!empty($blog['image_url'])): 
                                                    $imgPath = $blog['image_url'];
                                                    // FIX: Agar path admin/uploads... hai to 'admin/' remove kar dein
                                                    // Kyunki hum khud admin folder ke andar hain.
                                                    if (strpos($imgPath, 'http') !== 0) {
                                                        $imgPath = str_replace('admin/', '', $imgPath);
                                                    }
                                                ?>
                                                    <img src="<?= htmlspecialchars($imgPath) ?>" 
                                                         class="img-thumb" 
                                                         alt="Blog Image"
                                                         onerror="this.src='https://via.placeholder.com/60x45?text=Error'">
                                                <?php else: ?>
                                                    <span style="color:#aaa;">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="truncate" title="<?= htmlspecialchars($blog['title']) ?>">
                                                <?= htmlspecialchars($blog['title']) ?>
                                            </td>
                                            <td><?= htmlspecialchars($blog['category']) ?></td>
                                            <td><?= date('d M Y', strtotime($blog['created_at'])) ?></td>
                                            <td>
                                                <div class="actions">
                                                    <a href="blog_form.php?id=<?= $blog['id'] ?>" class="btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="blogs.php?delete=<?= $blog['id'] ?>" 
                                                       class="btn-sm btn-danger" 
                                                       title="Delete" 
                                                       onclick="return confirm('Are you sure you want to delete this blog?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        if(sidebar) sidebar.classList.toggle('open');
        if(overlay) overlay.classList.toggle('open');
    }
    </script>
</body>
</html>