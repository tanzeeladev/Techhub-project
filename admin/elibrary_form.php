<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$item    = null;
$error   = '';
$success = '';
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM elibrary WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) { header('Location: elibrary.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim($_POST['title']    ?? '');
    $author   = trim($_POST['author']   ?? '');
    $type     = $_POST['type']          ?? 'book';
    $category = $_POST['category']      ?? 'webdev';
    $link     = trim($_POST['link']     ?? '');
    $cover    = $item['cover_image']    ?? '';

    if (!empty($_FILES['cover_image']['name'])) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext     = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $error = 'Invalid image. Allowed: jpg, jpeg, png, gif, webp';
        } else {
            $uploadDir = 'uploads/elibrary/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $filename = uniqid('cover_') . '.' . $ext;
            if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $uploadDir . $filename)) {
                $cover = $uploadDir . $filename;
            } else {
                $error = 'Image upload fail ho gayi.';
            }
        }
    }

    if (!$title || !$author) $error = 'Title aur Author required hain.';

    if (!$error) {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE elibrary SET title=?, author=?, type=?, category=?, cover_image=?, link=? WHERE id=?");
            $stmt->execute([$title, $author, $type, $category, $cover, $link, $id]);
            $success = 'Item update ho gaya!';
            $stmt = $pdo->prepare("SELECT * FROM elibrary WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
        } else {
            $stmt = $pdo->prepare("INSERT INTO elibrary (title, author, type, category, cover_image, link) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$title, $author, $type, $category, $cover, $link]);
            header('Location: elibrary.php');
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
    <title><?= $id ? 'Edit' : 'Add' ?> E-Library Item</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .form-card{background:#fff;border-radius:12px;padding:32px;max-width:680px;}
        .form-group{margin-bottom:20px;}
        .form-group label{display:block;font-weight:600;margin-bottom:6px;color:#374151;font-size:.9rem;}
        .form-group input,.form-group select{width:100%;padding:10px 14px;border:1.5px solid #e5e7eb;border-radius:8px;font-size:.95rem;outline:none;transition:border .2s;box-sizing:border-box;}
        .form-group input:focus,.form-group select:focus{border-color:#6366f1;}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
        .img-preview{width:100px;height:130px;object-fit:cover;border-radius:8px;margin-top:10px;border:2px solid #e5e7eb;display:none;}
        .btn-group{display:flex;gap:12px;margin-top:8px;}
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
                <h2><?= $id ? 'Edit' : 'Add New' ?> E-Library Item</h2>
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
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label><i class="fas fa-heading"></i> Title *</label>
                        <input type="text" name="title" required value="<?= htmlspecialchars($item['title'] ?? '') ?>" placeholder="e.g. Full Stack Roadmap">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Author *</label>
                        <input type="text" name="author" required value="<?= htmlspecialchars($item['author'] ?? '') ?>" placeholder="e.g. TechHub Admin">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label><i class="fas fa-tag"></i> Type</label>
                            <select name="type">
                                <option value="book"     <?= ($item['type'] ?? '') === 'book'     ? 'selected' : '' ?>>Book</option>
                                <option value="research" <?= ($item['type'] ?? '') === 'research' ? 'selected' : '' ?>>Research</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-folder"></i> Category</label>
                            <select name="category">
                                <?php
                                $cats = ['webdev'=>'Web Development','graphics'=>'Graphics Designing','marketing'=>'Digital Marketing & SEO','ai'=>'AI','data'=>'Data Analysis'];
                                foreach ($cats as $val => $label):
                                    $sel = ($item['category'] ?? 'webdev') === $val ? 'selected' : '';
                                ?>
                                <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-link"></i> Resource Link (Google Drive / PDF)</label>
                        <input type="url" name="link" value="<?= htmlspecialchars($item['link'] ?? '') ?>" placeholder="https://drive.google.com/...">
                    </div>
                   
                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <?= $id ? 'Update Item' : 'Add Item' ?></button>
                        <a href="elibrary.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
function toggleSidebar(){document.querySelector('.sidebar').classList.toggle('open');document.getElementById('sidebarOverlay').classList.toggle('open');}
function previewImg(input){const p=document.getElementById('imgPreview');if(input.files&&input.files[0]){p.src=URL.createObjectURL(input.files[0]);p.style.display='block';}}
</script>
</body>
</html>