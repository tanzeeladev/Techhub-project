<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$blogCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
$libraryCount = $pdo->query("SELECT COUNT(*) FROM elibrary")->fetchColumn();
$jobCount = $pdo->query("SELECT COUNT(*) FROM careers")->fetchColumn();
$appCount = $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();
$pendingApps = $pdo->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetchColumn();

$recentBlogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentJobs  = $pdo->query("SELECT * FROM careers ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentApps  = $pdo->query("SELECT * FROM applications ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TechHub Admin</title>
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
                    <h2>Dashboard</h2>
                </div>
                <div class="admin-info">
                    <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
                </div>
            </div>

            <div class="content-area">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blogs"><i class="fas fa-blog"></i></div>
                        <div class="stat-info">
                            <h3><?= $blogCount ?></h3>
                            <p>Total Blogs</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon library"><i class="fas fa-book"></i></div>
                        <div class="stat-info">
                            <h3><?= $libraryCount ?></h3>
                            <p>E-Library Items</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon courses"><i class="fas fa-briefcase"></i></div>
                        <div class="stat-info">
                            <h3><?= $jobCount ?></h3>
                            <p>Total Jobs</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);"><i class="fas fa-file-alt"></i></div>
                        <div class="stat-info">
                            <h3><?= $appCount ?></h3>
                            <p>Applications <?php if ($pendingApps > 0): ?><span style="color:#f59e0b;font-size:12px;">(<?= $pendingApps ?> pending)</span><?php endif; ?></p>
                        </div>
                    </div>
                </div>

                <div class="content-card" style="margin-bottom:24px;">
                    <div class="card-header">
                        <h3>Recent Applications</h3>
                        <a href="applications.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
                    </div>
                    <?php if (empty($recentApps)): ?>
                        <div class="empty-state" style="padding:30px;">
                            <p>No applications yet</p>
                        </div>
                    <?php else: ?>
                        <table class="data-table">
                            <thead><tr><th>Name</th><th>Phone</th><th>Course</th><th>Status</th><th>Date</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentApps as $a): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($a['candidate_name']) ?></strong></td>
                                        <td><?= htmlspecialchars($a['phone']) ?></td>
                                        <td class="truncate"><?= htmlspecialchars($a['first_preference']) ?></td>
                                        <td><span style="padding:3px 10px;border-radius:10px;font-size:11px;font-weight:700;
                                            <?php
                                            $colors = ['pending'=>'background:#fef3c7;color:#92400e;','reviewed'=>'background:#dbeafe;color:#1e40af;','accepted'=>'background:#d1fae5;color:#065f46;','rejected'=>'background:#fee2e2;color:#991b1b;'];
                                            echo $colors[$a['status']] ?? '';
                                            ?>"><?= ucfirst($a['status']) ?></span></td>
                                        <td><?= date('d M', strtotime($a['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">
                    <div class="content-card">
                        <div class="card-header">
                            <h3>Recent Blogs</h3>
                            <a href="blogs.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
                        </div>
                        <?php if (empty($recentBlogs)): ?>
                            <div class="empty-state" style="padding:30px;">
                                <p>No blogs yet</p>
                            </div>
                        <?php else: ?>
                            <table class="data-table">
                                <thead><tr><th>Title</th><th>Category</th></tr></thead>
                                <tbody>
                                    <?php foreach ($recentBlogs as $blog): ?>
                                        <tr>
                                            <td class="truncate"><?= htmlspecialchars($blog['title']) ?></td>
                                            <td><?= htmlspecialchars($blog['category']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>

                    <div class="content-card">
                        <div class="card-header">
                            <h3>Recent Jobs</h3>
                            <a href="careers.php" class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> View All</a>
                        </div>
                        <?php if (empty($recentJobs)): ?>
                            <div class="empty-state" style="padding:30px;">
                                <p>No jobs yet</p>
                            </div>
                        <?php else: ?>
                            <table class="data-table">
                                <thead><tr><th>Title</th><th>Type</th></tr></thead>
                                <tbody>
                                    <?php foreach ($recentJobs as $job): ?>
                                        <tr>
                                            <td class="truncate"><?= htmlspecialchars($job['title']) ?></td>
                                            <td><?= htmlspecialchars($job['job_type'] ?? $job['type'] ?? '—') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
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