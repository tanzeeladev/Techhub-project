<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM careers WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: careers.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM careers ORDER BY created_at DESC");
$careers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="css/career.css">
     <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="admin-layout">
    <?php include 'includes/sidebar.php'; ?>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <div class="topbar">
            <div style="display:flex;align-items:center;gap:12px;">
                <button class="mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                <h2>Career Management</h2>
            </div>
            <div style="display:flex;align-items:center;gap:16px;">
                <a href="career.php" class="btn-add">
                    <i class="fas fa-plus"></i> Add Career
                </a>
                <div class="admin-info">
                    <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
                </div>
            </div>
        </div>

        <div class="content-area">

            <?php
            $total    = count($careers);
            $active   = count(array_filter($careers, fn($c) => $c['status'] === 'active'));
            $closed   = count(array_filter($careers, fn($c) => $c['status'] === 'closed'));
            $draft    = count(array_filter($careers, fn($c) => $c['status'] === 'draft'));
            ?>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-info">
                        <div class="num"><?= $total ?></div>
                        <div class="lbl">Total Jobs</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <div class="num"><?= $active ?></div>
                        <div class="lbl">Active</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon amber"><i class="fas fa-file-alt"></i></div>
                    <div class="stat-info">
                        <div class="num"><?= $draft ?></div>
                        <div class="lbl">Draft</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info">
                        <div class="num"><?= $closed ?></div>
                        <div class="lbl">Closed</div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="career-table-card">
                <div class="table-header">
                    <h3><i class="fas fa-list" style="color:#4f46e5;margin-right:8px;"></i>All Job Postings</h3>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search jobs..." onkeyup="searchTable()">
                    </div>
                </div>

                <table class="careers-table" id="careersTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($careers)): ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-briefcase"></i></div>
                                    <h3>No Job Postings Yet</h3>
                                    <p>Start by adding your first career opportunity.</p>
                                    <a href="career.php" class="btn-add"><i class="fas fa-plus"></i> Add First Job</a>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($careers as $i => $c): ?>
                        <?php
                            $typeClass = match($c['job_type']) {
                                'full-time'  => 'type-full-time',
                                'part-time'  => 'type-part-time',
                                'contract'   => 'type-contract',
                                'internship' => 'type-internship',
                                'remote'     => 'type-remote',
                                default      => 'type-full-time'
                            };
                            $typeIcon = match($c['job_type']) {
                                'full-time'  => 'fa-clock',
                                'part-time'  => 'fa-hourglass-half',
                                'contract'   => 'fa-file-signature',
                                'internship' => 'fa-user-graduate',
                                'remote'     => 'fa-laptop-house',
                                default      => 'fa-clock'
                            };
                            $statusClass = match($c['status']) {
                                'active' => 'status-active',
                                'closed' => 'status-closed',
                                'draft'  => 'status-draft',
                                default  => 'status-active'
                            };
                            $initial = strtoupper(substr($c['company'] ?? 'C', 0, 1));
                        ?>
                        <tr>
                            <td style="color:#94a3b8;font-size:13px;"><?= $i + 1 ?></td>
                            <td>
                                <div class="job-title"><?= htmlspecialchars($c['title']) ?></div>
                                <?php if (!empty($c['category'])): ?>
                                <div class="job-meta"><i class="fas fa-tag" style="font-size:10px;"></i> <?= htmlspecialchars($c['category']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="company-badge">
                                    <div class="company-icon"><?= $initial ?></div>
                                    <span><?= htmlspecialchars($c['company'] ?? '-') ?></span>
                                </div>
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt" style="color:#94a3b8;font-size:12px;margin-right:5px;"></i>
                                <?= htmlspecialchars($c['location'] ?? '-') ?>
                            </td>
                            <td>
                                <span class="type-badge <?= $typeClass ?>">
                                    <i class="fas <?= $typeIcon ?>" style="font-size:10px;"></i>
                                    <?= ucfirst(str_replace('-', ' ', $c['job_type'])) ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= ucfirst($c['status']) ?>
                                </span>
                            </td>
                            <td style="color:#64748b;font-size:13px;">
                                <i class="fas fa-calendar-alt" style="font-size:11px;margin-right:4px;"></i>
                                <?= date('d M Y', strtotime($c['created_at'])) ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="career.php?id=<?= $c['id'] ?>" class="btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="careers.php?delete=<?= $c['id'] ?>"
                                       class="btn-del" title="Delete"
                                       onclick="return confirm('Delete this job posting?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
function searchTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const rows  = document.querySelectorAll('#careersTable tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>
</body>
</html>