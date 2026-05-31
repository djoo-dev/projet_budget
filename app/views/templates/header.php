<?php
$currentUser  = Auth::user();
$alertModel   = new Alert();
$alertsCount  = $currentUser ? $alertModel->countUnread($currentUser['id']) : 0;
$currentPath  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base         = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($base && strpos($currentPath, $base) === 0) {
    $currentPath = substr($currentPath, strlen($base));
}
$currentPath = '/' . trim($currentPath, '/') ?: '/';

function isActive(string $path, string $current): string {
    return strpos($current, $path) === 0 ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'BudgetWise') ?> — BudgetWise</title>
  <meta name="description" content="Application de gestion collaborative de budget personnel">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <meta name="csrf-token" content="<?= e(Session::csrfToken()) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body>

<div class="overlay-bg" id="overlay" onclick="closeSidebar()"></div>

<div class="app-layout">
  <!-- ═══ SIDEBAR ═══ -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
      </div>
      <span class="logo-text">BudgetWise</span>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Principal</div>
      <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= isActive('/dashboard', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Tableau de Bord
      </a>

      <div class="nav-section">Finances</div>
      <a href="<?= BASE_URL ?>/transactions" class="nav-item <?= isActive('/transactions', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
        </svg>
        Transactions
      </a>
      <a href="<?= BASE_URL ?>/budgets" class="nav-item <?= isActive('/budgets', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        Budgets
      </a>
      <a href="<?= BASE_URL ?>/categories" class="nav-item <?= isActive('/categories', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
        Catégories
      </a>

      <div class="nav-section">Compte</div>
      <a href="<?= BASE_URL ?>/profile" class="nav-item <?= isActive('/profile', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        Mon Profil
      </a>

      <?php if (Auth::isAdmin()): ?>
      <div class="nav-section">Administration</div>
      <a href="<?= BASE_URL ?>/admin" class="nav-item <?= isActive('/admin', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Tableau Admin
      </a>
      <a href="<?= BASE_URL ?>/admin/users" class="nav-item <?= isActive('/admin/users', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        Utilisateurs
      </a>
      <?php endif; ?>
    </nav>

    <div class="sidebar-user">
      <div class="user-avatar">
        <?php if ($currentUser['avatar']): ?>
          <img src="<?= BASE_URL ?>/public/<?= e($currentUser['avatar']) ?>" alt="">
        <?php else: ?>
          <?= initials($currentUser['name']) ?>
        <?php endif; ?>
      </div>
      <div class="user-info">
        <div class="name"><?= e($currentUser['name']) ?></div>
        <div class="role"><?= $currentUser['role'] === 'admin' ? 'Administrateur' : 'Utilisateur' ?></div>
      </div>
      <a href="<?= BASE_URL ?>/logout" class="logout-btn" title="Déconnexion">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
        </svg>
      </a>
    </div>
  </aside>

  <!-- ═══ MAIN CONTENT ═══ -->
  <div class="main-content">
    <!-- Topbar -->
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:1rem">
        <button class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Menu">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
        <h1 class="topbar-title"><?= e($pageTitle ?? 'Tableau de Bord') ?></h1>
      </div>
      <div class="topbar-right">
        <!-- Notifications -->
        <div style="position:relative">
          <button class="notif-btn" id="notifBtn" onclick="toggleNotif()" aria-label="Notifications">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <?php if ($alertsCount > 0): ?>
              <span class="notif-dot"></span>
            <?php endif; ?>
          </button>
          <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-header">
              Notifications
              <?php if ($alertsCount > 0): ?>
                <button onclick="markAllRead()" style="font-size:.75rem;color:var(--primary);background:none;border:none;cursor:pointer;font-weight:600">Tout lire</button>
              <?php endif; ?>
            </div>
            <div id="notifList">
              <?php
              $notifs = $alertModel->allForUser($currentUser['id'], 5);
              if (empty($notifs)): ?>
                <div style="padding:1.5rem;text-align:center;color:var(--text-s);font-size:.85rem">Aucune notification</div>
              <?php else: foreach ($notifs as $n): ?>
                <div class="notif-item">
                  <div class="notif-icon <?= e($n['type']) ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                  </div>
                  <div>
                    <div class="notif-text"><?= e($n['message']) ?></div>
                    <div class="notif-time"><?= formatDate($n['created_at'], 'd/m/Y H:i') ?></div>
                  </div>
                </div>
              <?php endforeach; endif; ?>
            </div>
          </div>
        </div>
        <!-- User avatar -->
        <a href="<?= BASE_URL ?>/profile" style="display:flex;align-items:center;gap:.6rem">
          <div class="user-avatar" style="width:34px;height:34px;font-size:.78rem">
            <?php if ($currentUser['avatar']): ?>
              <img src="<?= BASE_URL ?>/public/<?= e($currentUser['avatar']) ?>" alt="">
            <?php else: ?>
              <?= initials($currentUser['name']) ?>
            <?php endif; ?>
          </div>
        </a>
      </div>
    </header>

    <!-- Flash messages -->
    <?php if ($success = Session::flash('success')): ?>
    <div style="padding:0 2rem;margin-top:1rem">
      <div class="alert alert-success">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span><?= e($success) ?></span>
      </div>
    </div>
    <?php endif; ?>
    <?php if ($err = Session::flash('error')): ?>
    <div style="padding:0 2rem;margin-top:1rem">
      <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span><?= e($err) ?></span>
      </div>
    </div>
    <?php endif; ?>
    <?php if ($errors = Session::flash('errors')): ?>
    <div style="padding:0 2rem;margin-top:1rem">
      <div class="alert alert-error">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php endif; ?>

    <!-- Page Content -->
    <main class="page-content">
