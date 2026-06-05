<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$error = '';
$success = '';
$isEdit = false;
$career = [
    'title' => '', 'company' => '', 'location' => '',
    'job_type' => 'full-time', 'category' => '',
    'description' => '', 'responsibilities' => '',
    'requirements' => '', 'salary_range' => '', 
    'deadline' => '', 'apply_link' => '', 'status' => 'active'
];

if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare("SELECT * FROM careers WHERE id = ?");
    $stmt->execute([(int)$_GET['id']]);
    $career = $stmt->fetch();
    if (!$career) {
        header('Location: careers.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title            = trim($_POST['title'] ?? '');
    $company          = trim($_POST['company'] ?? '');
    $location         = trim($_POST['location'] ?? '');
    $job_type         = $_POST['job_type'] ?? 'full-time';
    $category         = trim($_POST['category'] ?? '');
    $description      = trim($_POST['description'] ?? '');
    $responsibilities = trim($_POST['responsibilities'] ?? '');
    $requirements     = trim($_POST['requirements'] ?? '');
    $salary_range     = trim($_POST['salary_range'] ?? '');
    $deadline         = trim($_POST['deadline'] ?? '') ?: null;
    $apply_link       = trim($_POST['apply_link'] ?? '');
    $status           = $_POST['status'] ?? 'active';

    if (empty($title) || empty($description)) {
        $error = 'Title and Description are required.';
        $career = $_POST;
    } else {
        if ($isEdit) {
            $stmt = $pdo->prepare("UPDATE careers SET title=?, company=?, location=?, job_type=?, category=?, description=?, responsibilities=?, requirements=?, salary_range=?, deadline=?, apply_link=?, status=? WHERE id=?");
            $stmt->execute([$title, $company, $location, $job_type, $category, $description, $responsibilities, $requirements, $salary_range, $deadline, $apply_link, $status, (int)$_GET['id']]);
            $success = 'Career updated successfully.';
            $stmt2 = $pdo->prepare("SELECT * FROM careers WHERE id = ?");
            $stmt2->execute([(int)$_GET['id']]);
            $career = $stmt2->fetch();
        } else {
            $stmt = $pdo->prepare("INSERT INTO careers (title, company, location, job_type, category, description, responsibilities, requirements, salary_range, deadline, apply_link, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $company, $location, $job_type, $category, $description, $responsibilities, $requirements, $salary_range, $deadline, $apply_link, $status]);
            header('Location: careers.php');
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
    <title><?= $isEdit ? 'Edit' : 'Add' ?> Career - TechHub Admin</title>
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
                    <h2><?= $isEdit ? 'Edit' : 'Add New' ?> Career</h2>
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
                            <label for="title">Job Title *</label>
                            <input type="text" id="title" name="title" class="form-control"
                                value="<?= htmlspecialchars($career['title']) ?>"
                                placeholder="e.g. Frontend Developer" required>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label for="company">Company Name</label>
                                <input type="text" id="company" name="company" class="form-control"
                                    value="<?= htmlspecialchars($career['company']) ?>"
                                    placeholder="e.g. TechHub Pvt Ltd">
                            </div>
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" id="location" name="location" class="form-control"
                                    value="<?= htmlspecialchars($career['location']) ?>"
                                    placeholder="e.g. Lahore, Remote">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label for="job_type">Job Type</label>
                                <select id="job_type" name="job_type" class="form-control">
                                    <?php foreach (['full-time'=>'Full Time','part-time'=>'Part Time','contract'=>'Contract','internship'=>'Internship','remote'=>'Remote'] as $val => $label): ?>
                                        <option value="<?= $val ?>" <?= ($career['job_type'] ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="category">Category</label>
                                <input type="text" id="category" name="category" class="form-control"
                                    value="<?= htmlspecialchars($career['category']) ?>"
                                    placeholder="e.g. Web Development, Design">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">About the Role *</label>
                            <textarea id="description" name="description" class="form-control"
                                rows="5" required
                                placeholder="Describe the role and its purpose..."><?= htmlspecialchars($career['description']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="responsibilities">Key Responsibilities</label>
                            <textarea id="responsibilities" name="responsibilities" class="form-control"
                                rows="4"
                                placeholder="List responsibilities, one per line&#10;e.g. Build responsive UI components&#10;Collaborate with design team"><?= htmlspecialchars($career['responsibilities'] ?? '') ?></textarea>
                            <small style="color:#94a3b8; font-size:12px;">
                                <i class="fas fa-info-circle"></i> Ek line mein ek responsibility likho
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="requirements">Requirements</label>
                            <textarea id="requirements" name="requirements" class="form-control"
                                rows="4"
                                placeholder="List requirements, one per line&#10;e.g. 2+ years experience in React&#10;Strong communication skills"><?= htmlspecialchars($career['requirements'] ?? '') ?></textarea>
                            <small style="color:#94a3b8; font-size:12px;">
                                <i class="fas fa-info-circle"></i> Ek line mein ek requirement likho
                            </small>
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label for="salary_range">Salary Range</label>
                                <input type="text" id="salary_range" name="salary_range" class="form-control"
                                    value="<?= htmlspecialchars($career['salary_range']) ?>"
                                    placeholder="e.g. Rs. 50,000 - 80,000">
                            </div>
                            <div class="form-group">
                                <label for="deadline">Application Deadline</label>
                                <input type="date" id="deadline" name="deadline" class="form-control"
                                    value="<?= htmlspecialchars($career['deadline'] ?? '') ?>">
                            </div>
                        </div>

                        <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
                            <div class="form-group">
                                <label for="apply_link">Apply Link</label>
                                <input type="text" id="apply_link" name="apply_link" class="form-control"
                                    value="<?= htmlspecialchars($career['apply_link']) ?>"
                                    placeholder="https://forms.google.com/...">
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status" class="form-control">
                                    <option value="active" <?= ($career['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="closed" <?= ($career['status'] ?? '') === 'closed' ? 'selected' : '' ?>>Closed</option>
                                    <option value="draft"  <?= ($career['status'] ?? '') === 'draft'  ? 'selected' : '' ?>>Draft</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> <?= $isEdit ? 'Update' : 'Save' ?> Career
                            </button>
                            <a href="careers.php" class="btn" style="background:var(--gray-light);color:var(--dark);">
                                Cancel
                            </a>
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
    </script>
</body>
</html>