<?php
$pageTitle = 'Gestion des Utilisateurs';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left"><h1>Gestion des Utilisateurs</h1><p><?= count($users) ?> utilisateurs enregistrés</p></div>
  <a href="<?= BASE_URL ?>/admin/budgets" class="btn btn-ghost">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
    Voir budgets partagés
  </a>
</div>

<?php
// Filtrer les demandes de suppression depuis la liste complète
$deletionRequests = array_filter($users, fn($u) => !empty($u['deletion_requested']));
?>
<?php if (!empty($deletionRequests)): ?>
<div class="alert alert-warning" style="margin-bottom:1.5rem">
  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
  <div style="flex:1">
    <strong><?= count($deletionRequests) ?> demande(s) de suppression en attente :</strong>
    <?php foreach ($deletionRequests as $r): ?>
    <div style="display:flex;align-items:center;gap:.75rem;margin-top:.6rem;padding:.6rem;background:rgba(255,179,71,.08);border-radius:6px">
      <span style="flex:1;font-size:.875rem"><?= e($r['name']) ?> <span style="color:var(--text-s)">&lt;<?= e($r['email']) ?>&gt;</span></span>
      <form method="POST" action="<?= BASE_URL ?>/admin/users/approve-deletion/<?= $r['id'] ?>" style="display:inline">
        <?= csrfField() ?>
        <button class="btn btn-danger btn-sm" data-confirm="Supprimer définitivement le compte de <?= e($r['name']) ?> ?">Approuver</button>
      </form>
      <form method="POST" action="<?= BASE_URL ?>/admin/users/reject-deletion/<?= $r['id'] ?>" style="display:inline">
        <?= csrfField() ?>
        <button class="btn btn-ghost btn-sm">Refuser</button>
      </form>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<div class="card" style="padding:0">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscription</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:.75rem">
              <div class="user-avatar" style="width:36px;height:36px;font-size:.78rem">
                <?= $u['avatar'] ? '<img src="'.BASE_URL.'/public/'.e($u['avatar']).'" alt="">' : initials($u['name']) ?>
              </div>
              <span style="font-weight:600"><?= e($u['name']) ?></span>
            </div>
          </td>
          <td style="color:var(--text-s);font-size:.875rem"><?= e($u['email']) ?></td>
          <td>
            <form method="POST" action="<?= BASE_URL ?>/admin/users/role/<?= $u['id'] ?>" style="display:inline">
              <?= csrfField() ?>
              <select name="role" class="form-control" style="padding:.3rem .6rem;font-size:.78rem;width:auto"
                      onchange="this.form.submit()" <?= $u['id'] == Auth::user()['id'] ? 'disabled' : '' ?>>
                <option value="user"  <?= $u['role']==='user' ?'selected':'' ?>>Utilisateur</option>
                <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>Administrateur</option>
              </select>
            </form>
          </td>
          <td>
            <span class="badge <?= $u['is_active']?'badge-success':'badge-danger' ?>">
              <?= $u['is_active']?'Actif':'Inactif' ?>
            </span>
          </td>
          <td style="font-size:.82rem;color:var(--text-s)"><?= formatDate($u['created_at'],'d/m/Y') ?></td>
          <td>
            <div style="display:flex;gap:.4rem">
              <?php if ($u['id'] != Auth::user()['id']): ?>
                <form method="POST" action="<?= BASE_URL ?>/admin/users/toggle/<?= $u['id'] ?>">
                  <?= csrfField() ?>
                  <button type="submit" class="btn btn-ghost btn-sm" title="<?= $u['is_active']?'Désactiver':'Activer' ?>">
                    <?php if ($u['is_active']): ?>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                      Désactiver
                    <?php else: ?>
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                      Activer
                    <?php endif; ?>
                  </button>
                </form>
                <form method="POST" action="<?= BASE_URL ?>/admin/users/delete/<?= $u['id'] ?>" onsubmit="return confirm('Supprimer cet utilisateur ? Toutes ses données seront perdues.')">
                  <?= csrfField() ?>
                  <button type="submit" class="btn btn-danger btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Supprimer
                  </button>
                </form>
              <?php else: ?>
                <span style="font-size:.78rem;color:var(--text-s);padding:.4rem">Votre compte</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
