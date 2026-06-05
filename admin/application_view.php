<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

if (!isset($_GET['id'])) {
    header('Location: applications.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM applications WHERE id = ?");
$stmt->execute([(int) $_GET['id']]);
$app = $stmt->fetch();

if (!$app) {
    header('Location: applications.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Application - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="css/viewapplication.css">
</head>

<body>
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <div class="main-content">
            <div class="topbar">
                <div style="display:flex;align-items:center;gap:12px;">
                    <button class="mobile-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
                    <h2>Application Details</h2>
                </div>
                <div class="admin-info">
                    <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
                </div>
            </div>

            <div class="content-area">

                <!-- Back Button -->
                <div style="margin-bottom:24px;">
                    <a href="applications.php" class="back-btn">
                        <span class="back-icon"><i class="fas fa-arrow-left"></i></span>
                        <span class="back-text">Back to Applications</span>
                    </a>
                </div>

                <div class="content-card" style="padding:30px;">

                    <!-- Header -->
                    <div
                        style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
                        <div>
                            <h3 style="margin:0;font-size:22px;color:#1e293b;">
                                <?= htmlspecialchars($app['candidate_name']) ?>
                            </h3>
                            <p style="margin:4px 0 0;color:#64748b;font-size:13px;">
                                <i class="fas fa-clock" style="color:#94a3b8;margin-right:4px;"></i>
                                Applied on <?= date('d F Y, h:i A', strtotime($app['created_at'])) ?>
                            </p>
                        </div>
                    </div>

                    <!-- Personal Info -->
                    <div class="section-title"><i class="fas fa-user"></i> Personal Information</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Candidate Name</label>
                            <span><?= htmlspecialchars($app['candidate_name']) ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Father Name</label>
                            <span><?= htmlspecialchars($app['father_name'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>CNIC / B-Form</label>
                            <span><?= htmlspecialchars($app['cnic']) ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Date of Birth</label>
                            <span><?= !empty($app['dob']) ? date('d F Y', strtotime($app['dob'])) : '—' ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Phone Number</label>
                            <span><?= htmlspecialchars($app['phone'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Email</label>
                            <span><?= htmlspecialchars($app['email'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Domicile</label>
                            <span><?= htmlspecialchars($app['domicile'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Qualification</label>
                            <span><?= htmlspecialchars($app['qualification'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item" style="grid-column:1/-1;">
                            <label>Complete Address</label>
                            <span><?= htmlspecialchars($app['address'] ?? '—') ?></span>
                        </div>
                    </div>

                    <!-- Preferences -->
                    <div class="section-title"><i class="fas fa-graduation-cap"></i> Course Preferences</div>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <label>Branch</label>
                            <span><?= htmlspecialchars($app['branch'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>First Preference</label>
                            <span
                                style="color:#2563eb;font-weight:700;"><?= htmlspecialchars($app['first_preference'] ?? '—') ?></span>
                        </div>
                        <div class="detail-item">
                            <label>Second Preference</label>
                            <span
                                style="color:#7c3aed;font-weight:700;"><?= htmlspecialchars($app['second_preference'] ?? '—') ?></span>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="section-title"><i class="fas fa-paperclip"></i> Uploaded Documents</div>
                    <div class="docs-grid">

                        <!-- Passport Photo -->
                        <div class="doc-card">
                            <p><i class="fas fa-portrait" style="color:#3b82f6;margin-right:4px;"></i> Passport Photo
                            </p>
                            <?php if (!empty($app['passport_photo'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($app['passport_photo']) ?>" alt="Passport Photo">
                                <br>
                                <a href="../uploads/<?= htmlspecialchars($app['passport_photo']) ?>" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Open Full Size
                                </a>
                            <?php else: ?>
                                <div class="no-doc"><i class="fas fa-image"></i></div>
                                <p style="color:#94a3b8;">Not uploaded</p>
                            <?php endif; ?>
                        </div>

                        <!-- CNIC Photo -->
                        <div class="doc-card">
                            <p><i class="fas fa-id-card" style="color:#3b82f6;margin-right:4px;"></i> CNIC / B-Form</p>
                            <?php if (!empty($app['cnic_photo'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($app['cnic_photo']) ?>" alt="CNIC Photo">
                                <br>
                                <a href="../uploads/<?= htmlspecialchars($app['cnic_photo']) ?>" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Open Full Size
                                </a>
                            <?php else: ?>
                                <div class="no-doc"><i class="fas fa-id-card"></i></div>
                                <p style="color:#94a3b8;">Not uploaded</p>
                            <?php endif; ?>
                        </div>

                        <!-- Last Degree -->
                        <div class="doc-card">
                            <p><i class="fas fa-file-alt" style="color:#3b82f6;margin-right:4px;"></i> Last Degree /
                                Certificate</p>
                            <?php if (!empty($app['last_degree'])): ?>
                                <?php $ext = strtolower(pathinfo($app['last_degree'], PATHINFO_EXTENSION)); ?>
                                <?php if ($ext === 'pdf'): ?>
                                    <div style="font-size:52px;color:#ef4444;margin:16px 0;">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                <?php else: ?>
                                    <img src="../uploads/<?= htmlspecialchars($app['last_degree']) ?>" alt="Last Degree">
                                <?php endif; ?>
                                <br>
                                <a href="../uploads/<?= htmlspecialchars($app['last_degree']) ?>" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Open Full Size
                                </a>
                            <?php else: ?>
                                <div class="no-doc"><i class="fas fa-file"></i></div>
                                <p style="color:#94a3b8;">Not uploaded</p>
                            <?php endif; ?>
                        </div>

                    </div><!-- /docs-grid -->

                </div><!-- /content-card -->
            </div><!-- /content-area -->
        </div><!-- /main-content -->
    </div><!-- /admin-layout -->

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('open');
        }
    </script>
</body>

</html>