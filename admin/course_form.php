<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$error = '';
$success = '';
$isEdit = false;
$course = ['title' => '', 'description' => '', 'duration' => '', 'course_type' => 'free', 'price' => '0', 'image_url' => ''];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $course = $stmt->fetch();
    if (!$course) {
        header('Location: courses.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');
    $course_type = $_POST['course_type'] ?? 'free';
    $price = (float)($_POST['price'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');

    if (empty($title) || empty($description)) {
        $error = 'Title and Description are required.';
        $course = $_POST;
    } else {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE courses SET title=?, description=?, duration=?, course_type=?, price=?, image_url=? WHERE id=?");
            $stmt->execute([$title, $description, $duration, $course_type, $price, $image_url, (int)$_GET['id']]);
            $success = 'Course updated successfully.';
            $stmt2 = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
            $stmt2->execute([(int)$_GET['id']]);
            $course = $stmt2->fetch();
        } else {
            $stmt = $pdo->prepare("INSERT INTO courses (title, description, duration, course_type, price, image_url) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $duration, $course_type, $price, $image_url]);
            header('Location: courses.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit' : 'Add' ?> Course - TechHub Admin</title>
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
                    <h2><?= $isEdit ? 'Edit' : 'Add New' ?> Course</h2>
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

                <div class="form-card">
                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Course Title *</label>
                            <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($course['title']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" class="form-control" rows="5" required placeholder="Course description..."><?= htmlspecialchars($course['description']) ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="duration">Duration</label>
                            <input type="text" id="duration" name="duration" class="form-control" placeholder="e.g. 3 Months, 6 Weeks" value="<?= htmlspecialchars($course['duration']) ?>">
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label for="course_type">Course Type</label>
                                <select id="course_type" name="course_type" class="form-control" onchange="togglePrice()">
                                    <option value="free" <?= ($course['course_type'] ?? 'free') === 'free' ? 'selected' : '' ?>>Free</option>
                                    <option value="paid" <?= ($course['course_type'] ?? 'free') === 'paid' ? 'selected' : '' ?>>Paid</option>
                                </select>
                            </div>
                            <div class="form-group" id="priceGroup" style="<?= ($course['course_type'] ?? 'free') === 'free' ? 'opacity:0.5' : '' ?>">
                                <label for="price">Price (Rs.)</label>
                                <input type="number" id="price" name="price" class="form-control" min="0" step="1" value="<?= htmlspecialchars($course['price'] ?? 0) ?>" <?= ($course['course_type'] ?? 'free') === 'free' ? 'disabled' : '' ?>>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="image_url">Image URL</label>
                            <input type="text" id="image_url" name="image_url" class="form-control" placeholder="https://example.com/course-image.jpg" value="<?= htmlspecialchars($course['image_url']) ?>">
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Save' ?> Course</button>
                            <a href="courses.php" class="btn" style="background:var(--gray-light);color:var(--dark);">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('open');
        document.getElementById('sidebarOverlay').classList.toggle('open');
    }

    function togglePrice() {
        var type = document.getElementById('course_type').value;
        var priceGroup = document.getElementById('priceGroup');
        var priceInput = document.getElementById('price');
        if (type === 'paid') {
            priceGroup.style.opacity = '1';
            priceInput.disabled = false;
        } else {
            priceGroup.style.opacity = '0.5';
            priceInput.disabled = true;
            priceInput.value = '0';
        }
    }
    </script>
</body>
</html>
