<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
  :root {
    --primary: #4f46e5;
    --primary-light: rgba(79, 70, 229, 0.1);
    --sidebar-bg: #ffffff;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --border: #e2e8f0;
    --font: 'Inter', sans-serif;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  .sidebar {
    width: 240px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: var(--sidebar-bg);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    font-family: var(--font);
    z-index: 100;
  }

  /* ── LOGO ── */
  .logo {
    width: 100%;
    display: flex;
    justify-content: left;
    align-items: left;
    padding: 0px 39px;
    border-bottom: 1px solid var(--border);
  }

  .logo img {
    max-width: 175px;
    height: auto;
    max-height: 120px;
    object-fit: contain;
    display: block;
  }

  /* ── NAV ── */
  .nav-container {
    flex: 1;
    width: 100%;
    padding: 20px 16px;
    overflow-y: auto;
  }

  .nav-container::-webkit-scrollbar {
    width: 3px;
  }

  .nav-container::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
  }

  .sidebar-nav {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .sidebar-nav a {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 16px;
    text-decoration: none;
    color: var(--text-muted);
    font-size: 13.5px;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.18s ease;
  }

  /* Fixed icon box — same size for ALL icons */
  .sidebar-nav a .nav-icon {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .sidebar-nav a .nav-icon i {
    font-size: 15px;
    width: 15px;
    text-align: center;
    line-height: 1;
  }

  .sidebar-nav a span {
    flex: 1;
  }

  .sidebar-nav a:hover {
    background: #f1f5f9;
    color: var(--text-main);
  }

  .sidebar-nav a.active {
    background: var(--primary-light);
    color: var(--primary);
    font-weight: 600;
  }

  .sidebar-nav a.active .nav-icon i {
    color: var(--primary);
  }

  /* ── FOOTER ── */
  .sidebar-footer {
    width: 100%;
    padding: 14px 16px;
    border-top: 1px solid var(--border);
  }

  .user-card {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid var(--border);
  }

  .user-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: var(--primary-light);
    border: 2px solid rgba(79, 70, 229, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12px;
    color: var(--primary);
    flex-shrink: 0;
  }

  .user-meta {
    flex: 1;
    min-width: 0;
  }

  .user-meta .name {
    display: block;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--text-main);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .user-meta .role {
    display: block;
    font-size: 10.5px;
    color: var(--text-muted);
  }

  .btn-logout {
    color: #94a3b8;
    padding: 6px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    transition: all 0.15s;
    flex-shrink: 0;
  }

  .btn-logout:hover {
    background: #fee2e2;
    color: #ef4444;
  }
</style>

<aside class="sidebar">

  <!-- Logo -->
  <div class="logo">
    <img src="./public/logo/new logo.png" alt="TechHub Logo">
  </div>

  <!-- Nav -->
  <div class="nav-container">
    <nav class="sidebar-nav">

      <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
        <div class="nav-icon"><i class="fas fa-th-large"></i></div>
        <span>Dashboard</span>
      </a>

      <a href="blogs.php" class="<?= in_array($currentPage, ['blogs.php', 'blog_form.php']) ? 'active' : '' ?>">
        <div class="nav-icon"><i class="fas fa-pen-nib"></i></div>
        <span>Blogs</span>
      </a>

      <a href="elibrary.php"
        class="<?= in_array($currentPage, ['elibrary.php', 'elibrary_form.php']) ? 'active' : '' ?>">
        <div class="nav-icon"><i class="fas fa-book-open"></i></div>
        <span>E-Library</span>
      </a>

      <a href="careers.php" class="<?= in_array($currentPage, ['careers.php', 'career.php']) ? 'active' : '' ?>">
    <div class="nav-icon"><i class="fas fa-briefcase"></i></div>
    <span>Career</span>
</a>

<a href="job_applications.php" class="<?= in_array($currentPage, ['job_applications.php']) ? 'active' : '' ?>">
    <div class="nav-icon"><i class="fas fa-user-tie"></i></div>
    <span>Job Applications</span>
</a>


      <a href="applications.php"
        class="<?= in_array($currentPage, ['applications.php', 'application_view.php']) ? 'active' : '' ?>">
        <div class="nav-icon"><i class="fas fa-envelope-open-text"></i></div>
        <span>Applications</span>
      </a>

    </nav>
  </div>

  <!-- User Card -->
  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar">AD</div>
      <div class="user-meta">
        <span class="name">Administrator</span>
        <span class="role">Super Admin</span>
      </div>
      <a href="logout.php" class="btn-logout" title="Logout">
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </div>
  </div>

</aside>