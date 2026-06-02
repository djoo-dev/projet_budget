<?php
$pageTitle = 'Administration';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left"><h1>Tableau de Bord Admin</h1><p>Vue globale de l'application</p></div>
</div>

<div class="admin-stats">
  <div class="admin-stat">
    <div class="admin-stat-value" style="color:var(--primary)"><?= $userStats['total'] ?></div>
    <div class="admin-stat-label">Utilisateurs total</div>
  </div>
  <div class="admin-stat">
    <div class="admin-stat-value" style="color:var(--success)"><?= $userStats['actifs'] ?></div>
    <div class="admin-stat-label">Utilisateurs actifs</div>
  </div>
  <div class="admin-stat">
    <div class="admin-stat-value" style="color:var(--warning)"><?= $userStats['admins'] ?></div>
    <div class="admin-stat-label">Administrateurs</div>
  </div>
  <div class="admin-stat">
    <div class="admin-stat-value" style="color:var(--info)"><?= $budgetStats['total'] ?></div>
    <div class="admin-stat-label">Budgets créés</div>
  </div>
  <div class="admin-stat">
    <div class="admin-stat-value" style="color:var(--success)"><?= $budgetStats['shared'] ?></div>
    <div class="admin-stat-label">Budgets partagés</div>
  </div>
</div>



<div class="card">
  <div class="card-header">
    <span class="card-title">Derniers utilisateurs inscrits</span>
    <a href="<?= BASE_URL ?>/admin/users" class="btn btn-ghost btn-sm">Voir tous</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscription</th></tr></thead>
      <tbody>
        <?php foreach ($recentUsers as $u): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.75rem">
              <div class="user-avatar" style="width:32px;height:32px;font-size:.72rem">
                <?= $u['avatar'] ? '<img src="'.BASE_URL.'/public/'.e($u['avatar']).'" alt="">' : initials($u['name']) ?>
              </div>
              <span style="font-weight:500"><?= e($u['name']) ?></span>
            </div>
          </td>
          <td style="color:var(--text-s);font-size:.875rem"><?= e($u['email']) ?></td>
          <td><span class="badge <?= $u['role']==='admin'?'badge-admin':'badge-info' ?>"><?= $u['role']==='admin'?'Admin':'Utilisateur' ?></span></td>
          <td><span class="badge <?= $u['is_active']?'badge-success':'badge-danger' ?>"><?= $u['is_active']?'Actif':'Inactif' ?></span></td>
          <td style="font-size:.82rem;color:var(--text-s)"><?= formatDate($u['created_at'],'d/m/Y') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
