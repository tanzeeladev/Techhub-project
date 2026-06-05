<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Course deleted successfully.';
    } else {
        $error = 'Failed to delete course.';
    }
}

$courses = $pdo->query("SELECT * FROM courses ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - TechHub Admin</title>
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
                    <h2>Manage Courses</h2>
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
                        <h3><i class="fas fa-graduation-cap"></i> All Courses</h3>
                        <a href="course_form.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Course</a>
                    </div>

                    <?php if (empty($courses)): ?>
                        <div class="empty-state">
                            <i class="fas fa-graduation-cap"></i>
                            <h4>No courses yet</h4>
                            <p>Click "Add New Course" to create your first course.</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Duration</th>
                                    <th>Type</th>
                                    <th>Price</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $i => $course): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td>
                                            <?php if ($course['image_url']): ?>
                                                <img src="<?= htmlspecialchars($course['image_url']) ?>" class="img-thumb" alt="">
                                            <?php else: ?>
                                                <span style="color:var(--gray)">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="truncate"><?= htmlspecialchars($course['title']) ?></td>
                                        <td><?= htmlspecialchars($course['duration'] ?: '—') ?></td>
                                        <td><span class="badge badge-<?= $course['course_type'] ?>"><?= ucfirst($course['course_type']) ?></span></td>
                                        <td><?= $course['course_type'] === 'paid' ? 'Rs. ' . number_format($course['price']) : 'Free' ?></td>
                                        <td><?= date('d M Y', strtotime($course['created_at'])) ?></td>
                                        <td>
                                            <div class="actions">
                                                <a href="course_form.php?id=<?= $course['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                                <a href="courses.php?delete=<?= $course['id'] ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this course?')"><i class="fas fa-trash"></i></a>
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
