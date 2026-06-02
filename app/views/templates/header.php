<?php
$currentUser  = Auth::user();
$alertModel   = new Alert();
$alertsCount  = $currentUser ? $alertModel->countUnread($currentUser['id']) : 0;

require_once ROOT_PATH . '/app/models/User.php';
$userModel    = new User();
$dbUser       = $currentUser ? $userModel->findById($currentUser['id']) : null;
$delReq       = $dbUser ? !empty($dbUser['deletion_requested']) : false;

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
  <title><?= e($pageTitle ?? 'Stouchi') ?> — Stouchi</title>
  <meta name="description" content="Application de gestion collaborative de budget personnel">
  <meta name="base-url" content="<?= BASE_URL ?>">
  <meta name="csrf-token" content="<?= e(Session::csrfToken()) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
  <!-- Anti-flash: apply theme BEFORE first paint -->
  <script>if(localStorage.getItem('bw-theme')==='light')document.documentElement.classList.add('lm-pre');</script>
  <style>.lm-pre body{background:#F0F2FA!important}</style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/umd/lucide.min.js"></script>
</head>
<body>
<!-- Apply theme instantly on body (before app.js loads at bottom) -->
<script>if(localStorage.getItem('bw-theme')==='light')document.body.classList.add('light-mode');</script>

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
      <span class="logo-text">Stouchi</span>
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
      <a href="<?= BASE_URL ?>/admin" class="nav-item <?= isActive('/admin', $currentPath) && !isActive('/admin/users', $currentPath) && !isActive('/admin/budgets', $currentPath) ? 'active' : '' ?>">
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
      <a href="<?= BASE_URL ?>/admin/budgets" class="nav-item <?= isActive('/admin/budgets', $currentPath) ?>">
        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        Budgets Partagés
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
              <span class="notif-count"><?= $alertsCount > 9 ? '9+' : $alertsCount ?></span>
            <?php endif; ?>
          </button>
          <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-header">
              <span>Notifications</span>
              <?php if ($alertsCount > 0): ?>
                <button onclick="markAllRead()" class="notif-read-all">Tout marquer lu</button>
              <?php endif; ?>
            </div>
            <div id="notifList">
              <?php
              $notifs = $alertModel->allForUser($currentUser['id'], 8);
              if (empty($notifs)): ?>
                <div class="notif-empty">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                  <p>Aucune notification</p>
                </div>
              <?php else: foreach ($notifs as $n): ?>
                <div class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>" id="notif-<?= $n['id'] ?>"
                     onclick="markOneRead(<?= $n['id'] ?>)">
                  <div class="notif-icon <?= e($n['type']) ?>">
                    <?php if ($n['type'] === 'danger'): ?>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?php elseif ($n['type'] === 'warning'): ?>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <?php else: ?>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?php endif; ?>
                  </div>
                  <div style="flex:1;min-width:0">
                    <div class="notif-text"><?= e($n['message']) ?></div>
                    <?php if (!empty($n['budget_name'])): ?>
                      <div class="notif-budget"><?= e($n['budget_name']) ?></div>
                    <?php endif; ?>
                    <div class="notif-time"><?= formatDate($n['created_at'], 'd/m/Y H:i') ?></div>
                  </div>
                  <?php if (!$n['is_read']): ?>
                    <span class="notif-unread-dot"></span>
                  <?php endif; ?>
                </div>
              <?php endforeach; endif; ?>
            </div>
          </div>
        </div>
        <!-- Actions du compte (Zone danger menu flottant) -->
        <?php if ($currentUser && $currentUser['role'] !== 'admin'): ?>
          <div style="position: relative;">
            <button type="button" class="btn-ellipsis" id="btnProfileActions" onclick="toggleProfileActionsDropdown()" aria-label="Actions du compte" title="Actions du compte">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px;height:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
            </button>
            
            <div class="profile-dropdown-menu" id="profileActionsDropdown" style="right:0;left:auto">
              <div class="profile-dropdown-header">Actions du compte</div>
              <?php if ($delReq): ?>
                <div class="profile-dropdown-status">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;display:inline-block;vertical-align:middle;margin-right:3px"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  <strong>Suppression en attente</strong><br>
                  Demande en cours d'examen par l'administrateur.
                </div>
                <form method="POST" action="<?= BASE_URL ?>/profile/cancel-deletion" style="margin:0">
                  <?= csrfField() ?>
                  <button type="submit" class="profile-dropdown-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    <span>Annuler la demande</span>
                  </button>
                </form>
              <?php else: ?>
                <form method="POST" action="<?= BASE_URL ?>/profile/request-deletion" style="margin:0" onsubmit="return confirm('Demander la suppression de votre compte ?\nUn administrateur devra valider cette action.')">
                  <?= csrfField() ?>
                  <button type="submit" class="profile-dropdown-item danger">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:16px;height:16px"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>Supprimer le compte</span>
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Theme Toggle -->
        <button class="theme-toggle" id="themeToggle" onclick="toggleTheme()" aria-label="Changer le thème" title="Mode clair / sombre">
          <!-- Moon icon (shown in dark mode) -->
          <svg class="icon-moon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
          </svg>
          <!-- Sun icon (shown in light mode) -->
          <svg class="icon-sun" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </button>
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
