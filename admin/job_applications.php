<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

// Delete handler
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM job_applications WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header('Location: job_applications.php');
    exit;
}

// Status update handler
if (isset($_POST['update_status'])) {
    $id     = (int)$_POST['app_id'];
    $status = $_POST['status'];
    $allowed = ['pending', 'reviewed', 'shortlisted', 'rejected'];
    if (in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE job_applications SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }
    header('Location: job_applications.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM job_applications ORDER BY created_at DESC");
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications - TechHub Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="robots" content="noindex, nofollow">
    <style>
        .stats-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 18px 20px;
            border: 1px solid #e8edf5;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stat-icon {
            width: 46px; height: 46px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #eff6ff; color: #3b82f6; }
        .stat-icon.green  { background: #f0fdf4; color: #22c55e; }
        .stat-icon.amber  { background: #fffbeb; color: #f59e0b; }
        .stat-icon.purple { background: #faf5ff; color: #a855f7; }
        .stat-icon.blue2  { background: #eff6ff; color: #2563eb; }
        .stat-info .num   { font-size: 22px; font-weight: 700; color: var(--dark); }
        .stat-info .lbl   { font-size: 12px; color: var(--gray); margin-top: 2px; }

        .table-card {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e8edf5;
            overflow: visible;
        }
        .table-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-header h3 { font-size: 15px; font-weight: 600; color: var(--dark); }

        .search-box { position: relative; }
        .search-box input {
            padding: 8px 14px 8px 36px;
            border: 1px solid #e2e8f0;
            border-radius: 8px; font-size: 13px;
            outline: none; width: 220px; transition: border 0.2s;
        }
        .search-box input:focus { border-color: #4f46e5; }
        .search-box i {
            position: absolute; left: 12px; top: 50%;
            transform: translateY(-50%); color: #94a3b8; font-size: 13px;
        }

        .apps-table { width: 100%; border-collapse: collapse; }
        .apps-table thead tr { background: #f8fafc; }
        .apps-table th {
            padding: 12px 20px; text-align: left;
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: #94a3b8; white-space: nowrap;
        }
        .apps-table td {
            padding: 14px 20px; font-size: 13.5px;
            color: var(--dark); border-top: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .apps-table tbody tr:hover { background: #fafbff; }

        .applicant-info .name  { font-weight: 600; color: #1e293b; font-size: 14px; }
        .applicant-info .email { font-size: 12px; color: #94a3b8; margin-top: 2px; }

        /* ── Filter Buttons ── */
        .filter-btns {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }
        .filter-btn:hover { border-color: #4f46e5; color: #4f46e5; background: #eef2ff; }
        .filter-btn.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
        .filter-btn[data-filter="pending"].active    { background: #f59e0b; border-color: #f59e0b; }
        .filter-btn[data-filter="reviewed"].active   { background: #3b82f6; border-color: #3b82f6; }
        .filter-btn[data-filter="shortlisted"].active{ background: #22c55e; border-color: #22c55e; }
        .filter-btn[data-filter="rejected"].active   { background: #ef4444; border-color: #ef4444; }

        /* ── Custom Dropdown ── */
        .status-form { display: flex; align-items: center; gap: 8px; }

        .custom-select-wrapper {
            position: relative;
            display: inline-block;
        }

        .custom-select-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            user-select: none;
            white-space: nowrap;
            min-width: 118px;
            justify-content: space-between;
            transition: opacity 0.15s;
        }
        .custom-select-btn:hover { opacity: 0.82; }

        .custom-select-btn .dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .custom-select-btn .btn-label { flex: 1; text-align: left; }
        .custom-select-btn .arrow {
            font-size: 9px;
            margin-left: 2px;
            opacity: 0.65;
        }

        /* Dropdown menu */
        .custom-select-menu {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            min-width: 148px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.13);
            z-index: 99999;
            overflow: visible;
            padding: 4px;
        }
        .custom-select-menu.open { display: block; }

        .custom-select-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 7px;
            font-size: 12.5px;
            font-weight: 500;
            cursor: pointer;
            color: #334155;
            transition: background 0.12s;
        }
        .custom-select-option:hover { background: #f1f5f9; }
        .custom-select-option.active { background: #f1f5f9; font-weight: 700; }

        .opt-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Status color themes */
        .s-pending     { background: #fef9c3; color: #b45309; }
        .s-pending .dot { background: #f59e0b; }
        .s-reviewed    { background: #dbeafe; color: #1d4ed8; }
        .s-reviewed .dot { background: #3b82f6; }
        .s-shortlisted { background: #dcfce7; color: #15803d; }
        .s-shortlisted .dot { background: #22c55e; }
        .s-rejected    { background: #fee2e2; color: #b91c1c; }
        .s-rejected .dot { background: #ef4444; }

        /* Option dot colors */
        .d-pending     { background: #f59e0b; }
        .d-reviewed    { background: #3b82f6; }
        .d-shortlisted { background: #22c55e; }
        .d-rejected    { background: #ef4444; }

        .btn-save-status {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: #4f46e5; color: #fff;
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; transition: all 0.2s;
            flex-shrink: 0;
        }
        .btn-save-status:hover { background: #4338ca; transform: scale(1.1); }

        .action-btns { display: flex; align-items: center; gap: 6px; }
        .btn-del {
            width: 32px; height: 32px; border-radius: 8px;
            background: #fef2f2; color: #ef4444;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; text-decoration: none; transition: all 0.2s;
        }
        .btn-del:hover { background: #ef4444; color: #fff; }

        .social-link {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px;
            border-radius: 8px; font-size: 12px;
            text-decoration: none; font-weight: 500; transition: all 0.2s;
        }
        .li-link { background: #e0f0ff; color: #0a66c2; }
        .li-link:hover { background: #0a66c2; color: #fff; }
        .pf-link { background: #f3f0ff; color: #7c3aed; }
        .pf-link:hover { background: #7c3aed; color: #fff; }

        .resume-link {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; background: #f0fdf4; color: #16a34a;
            border-radius: 8px; font-size: 12px;
            text-decoration: none; font-weight: 500; transition: all 0.2s;
        }
        .resume-link:hover { background: #16a34a; color: #fff; }

        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state .empty-icon {
            width: 70px; height: 70px; border-radius: 50%;
            background: #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px; font-size: 28px; color: #94a3b8;
        }
        .empty-state h3 { font-size: 16px; color: #475569; margin-bottom: 8px; }
        .empty-state p  { font-size: 13px; color: #94a3b8; }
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
                <h2>Job Applications</h2>
            </div>
            <div class="admin-info">
                <span><?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_name'], 0, 1)) ?></div>
            </div>
        </div>

        <div class="content-area">

            <?php
            $total       = count($applications);
            $pending     = count(array_filter($applications, fn($a) => $a['status'] === 'pending'));
            $reviewed    = count(array_filter($applications, fn($a) => $a['status'] === 'reviewed'));
            $shortlisted = count(array_filter($applications, fn($a) => $a['status'] === 'shortlisted'));
            $rejected    = count(array_filter($applications, fn($a) => $a['status'] === 'rejected'));
            ?>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                    <div class="stat-info"><div class="num"><?= $total ?></div><div class="lbl">Total Applications</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon amber"><i class="fas fa-clock"></i></div>
                    <div class="stat-info"><div class="num"><?= $pending ?></div><div class="lbl">Pending</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue2"><i class="fas fa-eye"></i></div>
                    <div class="stat-info"><div class="num"><?= $reviewed ?></div><div class="lbl">Reviewed</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info"><div class="num"><?= $shortlisted ?></div><div class="lbl">Shortlisted</div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info"><div class="num"><?= $rejected ?></div><div class="lbl">Rejected</div></div>
                </div>
            </div>

            <!-- Table -->
            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fas fa-user-tie" style="color:#4f46e5;margin-right:8px;"></i>All Job Applications</h3>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                        <div class="filter-btns">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <button class="filter-btn" data-filter="pending">Pending</button>
                            <button class="filter-btn" data-filter="reviewed">Reviewed</button>
                            <button class="filter-btn" data-filter="shortlisted">Shortlisted</button>
                            <button class="filter-btn" data-filter="rejected">Rejected</button>
                        </div>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search applicants..." onkeyup="searchTable()">
                        </div>
                    </div>
                </div>

                <table class="apps-table" id="appsTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Applicant</th>
                            <th>Job Title</th>
                            <th>Phone</th>
                            <th>Experience</th>
                            <th>Skills</th>
                            <th>Resume</th>
                            <th>LinkedIn</th>
                            <th>Portfolio</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($applications)): ?>
                        <tr>
                            <td colspan="12">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="fas fa-user-tie"></i></div>
                                    <h3>No Applications Yet</h3>
                                    <p>Job applications will appear here once candidates apply.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php
                        $statusLabels = [
                            'pending'     => 'Pending',
                            'reviewed'    => 'Reviewed',
                            'shortlisted' => 'Shortlisted',
                            'rejected'    => 'Rejected',
                        ];
                        ?>
                        <?php foreach ($applications as $i => $a): ?>
                        <?php $st = $a['status']; ?>
                        <tr data-status="<?= $st ?>">
                            <td style="color:#94a3b8;font-size:13px;"><?= $i + 1 ?></td>
                            <td>
                                <div class="applicant-info">
                                    <div class="name"><?= htmlspecialchars($a['full_name']) ?></div>
                                    <div class="email"><?= htmlspecialchars($a['email']) ?></div>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight:500;color:#1e293b;"><?= htmlspecialchars($a['job_title'] ?? '-') ?></span>
                            </td>
                            <td style="color:#64748b;"><?= htmlspecialchars($a['phone'] ?? '-') ?></td>
                            <td style="color:#64748b;"><?= htmlspecialchars($a['experience'] ?? '-') ?></td>
                            <td style="color:#64748b;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= htmlspecialchars($a['skills'] ?? '-') ?>
                            </td>
                            <td>
                                <?php if (!empty($a['resume_path'])): ?>
                                    <a href="<?= htmlspecialchars($a['resume_path']) ?>" target="_blank" class="resume-link">
                                        <i class="fas fa-file-pdf"></i> View
                                    </a>
                                <?php else: ?>
                                    <span style="color:#94a3b8;font-size:12px;">No file</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($a['linkedin_url'])): ?>
                                    <a href="<?= htmlspecialchars($a['linkedin_url']) ?>" target="_blank" class="social-link li-link">
                                        <i class="fab fa-linkedin"></i> View
                                    </a>
                                <?php else: ?>
                                    <span style="color:#94a3b8;font-size:12px;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($a['portfolio_url'])): ?>
                                    <a href="<?= htmlspecialchars($a['portfolio_url']) ?>" target="_blank" class="social-link pf-link">
                                        <i class="fas fa-briefcase"></i> View
                                    </a>
                                <?php else: ?>
                                    <span style="color:#94a3b8;font-size:12px;">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- Custom Status Dropdown -->
                            <td>
                                <form method="POST" class="status-form">
                                    <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                                    <input type="hidden" name="status" class="status-val" value="<?= htmlspecialchars($st) ?>">

                                    <div class="custom-select-wrapper">
                                        <div class="custom-select-btn s-<?= $st ?>" onclick="toggleDropdown(this)">
                                            <span class="dot"></span>
                                            <span class="btn-label"><?= $statusLabels[$st] ?? ucfirst($st) ?></span>
                                            <i class="fas fa-chevron-down arrow"></i>
                                        </div>
                                        <div class="custom-select-menu">
                                            <?php foreach ($statusLabels as $val => $label): ?>
                                            <div class="custom-select-option <?= $val === $st ? 'active' : '' ?>"
                                                 data-value="<?= $val ?>"
                                                 onclick="selectOption(this)">
                                                <span class="opt-dot d-<?= $val ?>"></span>
                                                <?= $label ?>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <button type="submit" name="update_status" class="btn-save-status" title="Save Status">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>

                            <td style="color:#64748b;font-size:13px;">
                                <i class="fas fa-calendar-alt" style="font-size:11px;margin-right:4px;"></i>
                                <?= date('d M Y', strtotime($a['created_at'])) ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="job_applications.php?delete=<?= $a['id'] ?>"
                                       class="btn-del" title="Delete"
                                       onclick="return confirm('Delete this application?')">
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

let activeFilter = 'all';

function applyFilters() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#appsTable tbody tr').forEach(row => {
        const statusMatch = activeFilter === 'all' || row.dataset.status === activeFilter;
        const searchMatch = row.textContent.toLowerCase().includes(input);
        row.style.display = (statusMatch && searchMatch) ? '' : 'none';
    });
}

function searchTable() { applyFilters(); }

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activeFilter = this.dataset.filter;
        applyFilters();
    });
});

// Move all menus to body on page load to avoid overflow clipping
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.custom-select-wrapper').forEach(function(wrapper) {
        const menu = wrapper.querySelector('.custom-select-menu');
        if (menu) {
            menu._wrapper = wrapper;
            document.body.appendChild(menu);
        }
    });
});

function toggleDropdown(btn) {
    const wrapper = btn.closest('.custom-select-wrapper');
    // Find this wrapper's menu (now in body)
    let menu = null;
    document.querySelectorAll('.custom-select-menu').forEach(function(m) {
        if (m._wrapper === wrapper) menu = m;
    });
    if (!menu) return;

    const isOpen = menu.classList.contains('open');

    // Close all
    document.querySelectorAll('.custom-select-menu.open').forEach(m => m.classList.remove('open'));

    if (!isOpen) {
        const rect = btn.getBoundingClientRect();
        menu.style.top  = (rect.bottom + window.scrollY + 6) + 'px';
        menu.style.left = (rect.left + window.scrollX) + 'px';
        menu.classList.add('open');
    }
}

function selectOption(opt) {
    const menu   = opt.closest('.custom-select-menu');
    const wrapper = menu._wrapper;
    const btn    = wrapper.querySelector('.custom-select-btn');
    const form   = wrapper.closest('form');
    const hidden = form.querySelector('.status-val');
    const value  = opt.dataset.value;

    hidden.value = value;

    btn.className = 'custom-select-btn s-' + value;
    btn.querySelector('.btn-label').textContent = opt.textContent.trim();

    if (!btn.querySelector('.arrow')) {
        const arrow = document.createElement('i');
        arrow.className = 'fas fa-chevron-down arrow';
        btn.appendChild(arrow);
    }
    btn.querySelector('.dot').className = 'dot';

    menu.querySelectorAll('.custom-select-option').forEach(o => o.classList.remove('active'));
    opt.classList.add('active');
    menu.classList.remove('open');
}

// Close on outside click
document.addEventListener('click', function(e) {
    if (!e.target.closest('.custom-select-wrapper') && !e.target.closest('.custom-select-menu')) {
        document.querySelectorAll('.custom-select-menu.open').forEach(m => m.classList.remove('open'));
    }
});
</script>
</body>
</html>