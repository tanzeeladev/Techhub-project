<?php
require_once 'auth.php';
requireLogin();
require_once 'config/db.php';

$success = '';
$error = '';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $app = $pdo->prepare("SELECT passport_photo, cnic_photo, last_degree FROM applications WHERE id = ?");
    $app->execute([$id]);
    $files = $app->fetch();
    if ($files) {
        $uploadDir = __DIR__ . '/../uploads/';
        foreach (['passport_photo', 'cnic_photo', 'last_degree'] as $f) {
            if (!empty($files[$f]) && file_exists($uploadDir . $files[$f])) {
                unlink($uploadDir . $files[$f]);
            }
        }
    }
    $stmt = $pdo->prepare("DELETE FROM applications WHERE id = ?");
    if ($stmt->execute([$id])) {
        $success = 'Application deleted successfully.';
    } else {
        $error = 'Failed to delete application.';
    }
}

$filter = $_GET['filter'] ?? 'all';
$sql = "SELECT * FROM applications";
if ($filter !== 'all' && in_array($filter, ['pending', 'reviewed', 'accepted', 'rejected'])) {
    $sql .= " WHERE status = " . $pdo->quote($filter);
}
$sql .= " ORDER BY created_at DESC";
$applications = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applications - TechHub Admin</title>
    <link rel="stylesheet" href="css/application.css">
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SheetJS for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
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
                    <h2>Applications</h2>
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
                        <h3><i class="fas fa-file-alt"></i> Student Applications</h3>
                    </div>

                    <?php if (empty($applications)): ?>
                        <div class="empty-state">
                            <i class="fas fa-file-alt"></i>
                            <h4>No applications yet</h4>
                            <p>Applications submitted from the Apply form will appear here.</p>
                        </div>
                    <?php else: ?>

                        <!-- ── Search Bar ── -->
                        <div class="search-wrapper">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input
                                    type="text"
                                    id="searchInput"
                                    placeholder="Search by Name or CNIC..."
                                    oninput="applyFilters()"
                                    autocomplete="off"
                                >
                                <button class="clear-btn" id="clearBtn" onclick="clearSearch()" title="Clear">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div class="search-count" id="searchCount">
                                Total: <span><?= count($applications) ?></span> applications
                            </div>
                        </div>

                        <!-- ── Date Range Filter ── -->
                        <div class="date-filter-wrapper">
                            <div class="df-label">
                                <i class="fas fa-calendar-alt"></i> Date Filter:
                            </div>
                            <div class="date-input-group">
                                <label for="dateFrom">From:</label>
                                <input type="date" id="dateFrom" onchange="applyFilters()">
                                <span class="df-sep">—</span>
                                <label for="dateTo">To:</label>
                                <input type="date" id="dateTo" onchange="applyFilters()">
                            </div>
                            <button class="btn-reset-date" onclick="resetDateFilter()" title="Reset date filter">
                                <i class="fas fa-times"></i> Reset
                            </button>
                            <span class="date-active-badge" id="dateActiveBadge">
                                <i class="fas fa-filter"></i> Date filter active
                            </span>
                        </div>

                        <!-- ── Export Bar ── -->
                        <div class="export-bar">
                            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-left:auto;">
                                <span class="export-info" id="exportInfo">All students will be exported</span>
                                <button class="btn-export" onclick="exportToExcel()" id="exportBtn">
                                    <i class="fas fa-file-excel"></i>
                                    Download Excel
                                    <span class="export-count" id="exportCount"><?= count($applications) ?></span>
                                </button>
                            </div>
                        </div>

                        <div style="overflow-x:auto;">
                        <table class="data-table" id="applicationsTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>CNIC</th>
                                    <th>Branch</th>
                                    <th>1st Preference</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php foreach ($applications as $i => $app): ?>
                                    <tr
                                        data-name="<?= strtolower(htmlspecialchars($app['candidate_name'])) ?>"
                                        data-cnic="<?= htmlspecialchars($app['cnic']) ?>"
                                        data-date="<?= date('Y-m-d', strtotime($app['created_at'])) ?>"
                                        data-raw-name="<?= htmlspecialchars($app['candidate_name']) ?>"
                                        data-raw-cnic="<?= htmlspecialchars($app['cnic']) ?>"
                                        data-branch="<?= htmlspecialchars($app['branch'] ?? '') ?>"
                                        data-pref="<?= htmlspecialchars($app['first_preference'] ?? '') ?>"
                                        data-display-date="<?= date('d M Y', strtotime($app['created_at'])) ?>"
                                        data-display-time="<?= date('h:i A', strtotime($app['created_at'])) ?>"
                                        data-father="<?= htmlspecialchars($app['father_name'] ?? '') ?>"
                                        data-dob="<?= !empty($app['dob']) ? date('d F Y', strtotime($app['dob'])) : '' ?>"
                                        data-phone="<?= htmlspecialchars($app['phone'] ?? '') ?>"
                                        data-email="<?= htmlspecialchars($app['email'] ?? '') ?>"
                                    >
                                        <td class="row-num"><?= $i + 1 ?></td>
                                        <td><strong class="cell-name"><?= htmlspecialchars($app['candidate_name']) ?></strong></td>
                                        <td class="cell-cnic"><?= htmlspecialchars($app['cnic']) ?></td>
                                        <td><?= htmlspecialchars($app['branch'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($app['first_preference'] ?? '') ?></td>
                                        <td><?= date('d M Y', strtotime($app['created_at'])) ?></td>
                                        <td><?= date('h:i A', strtotime($app['created_at'])) ?></td>
                                        <td>
                                            <div class="actions">
                                                <a href="application_view.php?id=<?= $app['id'] ?>" class="btn btn-primary btn-sm" title="View Details"><i class="fas fa-eye"></i></a>
                                                <a href="applications.php?delete=<?= $app['id'] ?>&filter=<?= $filter ?>" class="btn btn-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this application?')"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr id="noResultsRow" style="display:none;" class="no-results-row">
                                    <td colspan="8">
                                        <i class="fas fa-search nr-icon"></i>
                                        No records found — please check and try again.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        </div>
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

    function applyFilters() {
        const query    = document.getElementById('searchInput').value.trim();
        const lower    = query.toLowerCase();
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo   = document.getElementById('dateTo').value;

        const rows     = document.querySelectorAll('#tableBody tr[data-name]');
        const clearBtn = document.getElementById('clearBtn');
        const countEl  = document.getElementById('searchCount');
        const noRow    = document.getElementById('noResultsRow');
        const badge    = document.getElementById('dateActiveBadge');

        clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';
        badge.style.display    = (dateFrom || dateTo) ? 'inline-block' : 'none';

        let visible = 0;

        rows.forEach(row => {
            const name    = row.getAttribute('data-name');
            const cnic    = row.getAttribute('data-cnic');
            const rowDate = row.getAttribute('data-date');

            const searchMatch = lower === '' || name.includes(lower) || cnic.includes(lower);

            let dateMatch = true;
            if (dateFrom && rowDate < dateFrom) dateMatch = false;
            if (dateTo   && rowDate > dateTo)   dateMatch = false;

            const show = searchMatch && dateMatch;
            row.style.display = show ? '' : 'none';

            if (show) {
                visible++;
                row.querySelector('.row-num').textContent = visible;

                const nameCell = row.querySelector('.cell-name');
                const cnicCell = row.querySelector('.cell-cnic');
                nameCell.innerHTML = highlight(nameCell.textContent, query);
                cnicCell.innerHTML = highlight(cnicCell.textContent, query);
            }
        });

        noRow.style.display = visible === 0 ? '' : 'none';

        const total = rows.length;
        if (lower === '' && !dateFrom && !dateTo) {
            countEl.innerHTML = 'Total: <span>' + total + '</span> applications';
        } else {
            countEl.innerHTML = '<span>' + visible + '</span> / ' + total + ' results';
        }

        // Update export button count & info
        document.getElementById('exportCount').textContent = visible;
        document.getElementById('exportInfo').textContent =
            visible === total
                ? 'All students will be exported'
                : 'Only ' + visible + ' visible students will be exported';
    }

    /* ── Excel Export (Full Fields) ── */
    function exportToExcel() {
        const rows = document.querySelectorAll('#tableBody tr[data-name]');

        const data = [];
        let serial = 1;

        rows.forEach(row => {
            if (row.style.display === 'none') return;

            data.push({
                '#'              : serial++,
                'Candidate Name' : row.getAttribute('data-raw-name'),
                'Father Name'    : row.getAttribute('data-father'),
                'CNIC / B-Form'  : row.getAttribute('data-raw-cnic'),
                'Date of Birth'  : row.getAttribute('data-dob'),
                'Phone Number'   : row.getAttribute('data-phone'),
                'Email'          : row.getAttribute('data-email'),
                '1st Preference' : row.getAttribute('data-pref'),
            });
        });

        if (data.length === 0) {
            alert('No records available to export!');
            return;
        }

        const ws = XLSX.utils.json_to_sheet(data);

        // Column widths
        ws['!cols'] = [
            { wch: 5  },  // #
            { wch: 24 },  // Candidate Name
            { wch: 24 },  // Father Name
            { wch: 18 },  // CNIC / B-Form
            { wch: 16 },  // Date of Birth
            { wch: 16 },  // Phone Number
            { wch: 28 },  // Email
            { wch: 30 },  // 1st Preference
        ];

        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Applications');

        // Filename with date range or current date
        const dateFrom = document.getElementById('dateFrom').value;
        const dateTo   = document.getElementById('dateTo').value;
        let filename   = 'Applications';
        if (dateFrom && dateTo)    filename += '_' + dateFrom + '_to_' + dateTo;
        else if (dateFrom)         filename += '_from_' + dateFrom;
        else if (dateTo)           filename += '_upto_' + dateTo;
        else                       filename += '_' + new Date().toISOString().slice(0,10);
        filename += '.xlsx';

        XLSX.writeFile(wb, filename);
    }

    function resetDateFilter() {
        document.getElementById('dateFrom').value = '';
        document.getElementById('dateTo').value   = '';
        applyFilters();
    }

    function clearSearch() {
        document.getElementById('searchInput').value = '';
        applyFilters();
        document.getElementById('searchInput').focus();
    }

    function highlight(text, query) {
        if (!query) return escHtml(text);
        const re = new RegExp('(' + escRe(query) + ')', 'gi');
        return escHtml(text).replace(re, '<span class="highlight">$1</span>');
    }

    function escHtml(t) {
        return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    function escRe(s) {
        return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }
    </script>
</body>
</html>