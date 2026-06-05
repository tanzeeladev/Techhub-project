<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$error   = '';
$success = '';
$isEdit  = false;
$blog    = ['title' => '', 'category' => '', 'summary' => '', 'content' => '', 'image_url' => ''];

// 1. EDIT MODE: Data Fetching
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $isEdit = true;
    $stmt   = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $result = $stmt->fetch();
    
    if ($result) {
        $blog = $result;
    } else {
        header('Location: blogs.php');
        exit;
    }
}

// 2. FORM SUBMISSION HANDLING
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title     = trim($_POST['title']     ?? '');
    $category  = trim($_POST['category']  ?? '');
    $summary   = trim($_POST['summary']   ?? '');
    $content   = trim($_POST['content']   ?? '');
    $image_url = trim($_POST['image_url'] ?? ''); // Default URL

    // IMAGE UPLOAD LOGIC
    if (!empty($_FILES['image_file']['name'])) {
        $uploadDir = __DIR__ . '/uploads/blogs/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $tmpPath      = $_FILES['image_file']['tmp_name'];
        $fileType     = mime_content_type($tmpPath);
        $fileSize     = $_FILES['image_file']['size'];

        if (!in_array($fileType, $allowedTypes)) {
            $error = 'Sirf JPG, PNG, WEBP, ya GIF images allowed hain.';
        } elseif ($fileSize > 5 * 1024 * 1024) {
            $error = 'Image size 5MB se zyada nahi honi chahiye.';
        } else {
            $ext      = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $filename = 'blog_' . bin2hex(random_bytes(8)) . '.' . strtolower($ext);
            $destPath = $uploadDir . $filename;

            if (move_uploaded_file($tmpPath, $destPath)) {
                $image_url = 'admin/uploads/blogs/' . $filename;
            } else {
                $error = 'Image upload fail ho gayi. Folder permissions check karein.';
            }
        }
    }

    // DATABASE SAVING
    if (empty($error)) {
        if (empty($title) || empty($category) || empty($content)) {
            $error = 'Title, Category, aur Content zaruri hain.';
        } else {
            try {
                if ($isEdit) {
                    $id = (int)$_GET['id'];
                    $stmt = $pdo->prepare("UPDATE blogs SET title=?, category=?, summary=?, content=?, image_url=? WHERE id=?");
                    $stmt->execute([$title, $category, $summary, $content, $image_url, $id]);
                    $success = 'Blog successfully update ho gaya.';
                    
                    // Refresh current data for display
                    $blog['title'] = $title;
                    $blog['category'] = $category;
                    $blog['summary'] = $summary;
                    $blog['content'] = $content;
                    $blog['image_url'] = $image_url;
                } else {
                    $stmt = $pdo->prepare("INSERT INTO blogs (title, category, summary, content, image_url) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $category, $summary, $content, $image_url]);
                    header('Location: blogs.php?success=1');
                    exit;
                }
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }

    // Preserve data if error occurs
    if (!empty($error)) {
        $blog = $_POST;
        $blog['image_url'] = $image_url;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit' : 'Add' ?> Blog - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">

    <style>
        :root { --primary: #ad0a0a; --gray-light: #f4f4f4; --dark: #333; }
        .image-upload-area {
            border: 2px dashed var(--primary);
            border-radius: 10px;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
            background: rgba(173,10,10,0.03);
            position: relative;
        }
        .image-upload-area:hover, .image-upload-area.dragover { background: rgba(173,10,10,0.08); border-color: #cc1111; }
        #image_file { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .image-preview-box, .current-image-preview { 
            margin-top: 14px; border-radius: 8px; overflow: hidden; border: 1px solid #ddd; max-height: 220px; 
        }
        .image-preview-box img, .current-image-preview img { width: 100%; max-height: 220px; object-fit: cover; display: block; }
        .image-preview-box { display: none; position: relative; }
        .remove-preview-btn {
            position: absolute; top: 8px; right: 8px; background: rgba(0,0,0,0.6); color: #fff;
            border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer;
        }
        .or-divider { display: flex; align-items: center; gap: 10px; margin: 14px 0; color: #aaa; font-size: 0.85rem; }
        .or-divider::before, .or-divider::after { content: ''; flex: 1; height: 1px; background: #ddd; }
        .alert { padding: 12px; margin-bottom: 20px; border-radius: 5px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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
                    <h2><?= $isEdit ? 'Edit' : 'Add New' ?> Blog</h2>
                </div>
            </div>

            <div class="content-area">
                <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

                <div class="form-card">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="title">Blog Title *</label>
                            <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($blog['title']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="category">Category *</label>
                            <input type="text" id="category" name="category" class="form-control" value="<?= htmlspecialchars($blog['category']) ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="summary">Summary</label>
                            <textarea id="summary" name="summary" class="form-control" rows="3"><?= htmlspecialchars($blog['summary']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="content">Content *</label>
                            <textarea id="content" name="content" class="form-control" rows="8" required><?= htmlspecialchars($blog['content']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Blog Image</label>
                            <?php if ($isEdit && !empty($blog['image_url'])): 
                                $isExternal = (strpos($blog['image_url'], 'http') === 0);
                                $displayUrl = $isExternal ? $blog['image_url'] : '../' . $blog['image_url'];
                            ?>
                                <p style="font-size:0.8rem; color:#666;">Current Image:</p>
                                <div class="current-image-preview" id="currentImageBox">
                                    <img src="<?= htmlspecialchars($displayUrl) ?>" onerror="this.parentElement.style.display='none'">
                                </div>
                            <?php endif; ?>

                            <div class="image-upload-area" id="uploadArea">
                                <input type="file" name="image_file" id="image_file" accept="image/*">
                                <i class="fas fa-cloud-upload-alt" style="font-size:2rem; color:var(--primary);"></i>
                                <p>Upload or Drag Image Here</p>
                            </div>

                            <div class="image-preview-box" id="previewBox">
                                <img id="previewImg" src="">
                                <button type="button" class="remove-preview-btn" id="removePreviewBtn"><i class="fas fa-times"></i></button>
                            </div>

                            <div class="or-divider">ya URL paste karein</div>
                            <input type="text" id="image_url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg" value="<?= htmlspecialchars($blog['image_url']) ?>">
                        </div>

                        <div class="form-actions" style="margin-top:20px;">
                            <button type="submit" class="btn btn-primary" style="background:var(--primary); color:#fff; padding:10px 20px; border:none; border-radius:4px; cursor:pointer;">
                                <i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Save' ?> Blog
                            </button>
                            <a href="blogs.php" class="btn" style="padding:10px 20px; text-decoration:none; color:#333; background:#eee; border-radius:4px; margin-left:10px;">Cancel</a>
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

    const fileInput = document.getElementById('image_file'),
          uploadArea = document.getElementById('uploadArea'),
          previewBox = document.getElementById('previewBox'),
          previewImg = document.getElementById('previewImg'),
          removeBtn  = document.getElementById('removePreviewBtn'),
          urlInput   = document.getElementById('image_url'),
          currentBox = document.getElementById('currentImageBox');

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImg.src = e.target.result;
                previewBox.style.display = 'block';
                if(currentBox) currentBox.style.display = 'none';
                urlInput.value = '';
            }
            reader.readAsDataURL(file);
        }
    });

    removeBtn.addEventListener('click', () => {
        fileInput.value = '';
        previewBox.style.display = 'none';
        if(currentBox) currentBox.style.display = 'block';
    });

    // Drag and Drop support
    ['dragover', 'drop'].forEach(evt => {
        uploadArea.addEventListener(evt, e => e.preventDefault());
    });
    uploadArea.addEventListener('drop', e => {
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            fileInput.files = e.dataTransfer.files;
            fileInput.dispatchEvent(new Event('change'));
        }
    });
    </script>
</body>
</html>