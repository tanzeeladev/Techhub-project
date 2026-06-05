<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM elibrary WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'E-Library item deleted successfully.';
    } else {
        $error = 'Failed to delete item.';
    }
}

$items = $pdo->query("SELECT * FROM elibrary ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">
</head>
<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <div class="main-content">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px;">
                    <button class="mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <h2>E-Library</h2>
                </div>
                <div class="admin-info">
                    <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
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
                    <div class="card-header">
                        <h3><i class="fas fa-book"></i> All E-Library Items</h3>
                        <a href="elibrary_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Item</a>
                    </div>

                    <?php if (empty($items)): ?>
                        <div class="empty-state">
                            <i class="fas fa-book-open"></i>
                            <h4>No items yet</h4>
                            <p>Click "Add New Item" to add books, PDFs, or resources.</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>Type</th>
                                    <th>Category</th>
                                    <th>Link</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $i => $item): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td class="truncate"><?= htmlspecialchars($item['title']) ?></td>
                                        <td><?= htmlspecialchars($item['author']) ?></td>
                                        <td><?= ucfirst($item['type']) ?></td>
                                        <td><?= htmlspecialchars($item['category']) ?></td>
                                        <td>
                                            <?php if (!empty($item['link'])): ?>
                                                <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" class="btn btn-sm"
                                                    style="background:#e0f2fe;color:#0369a1;border-radius:6px;padding:4px 10px;font-size:.8rem;">View</a>
                                            <?php else: ?>
                                                <span style="color:#9ca3af">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($item['created_at'])) ?></td>
                                        <td>
                                            <div class="actions">
                                                <a href="elibrary_form.php?id=<?= $item['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                                <a href="elibrary.php?delete=<?= $item['id'] ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this item?')"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('open');
        }
    </script>
</body>
</html>