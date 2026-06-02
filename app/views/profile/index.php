<?php
$pageTitle = 'Mon Profil';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left"><h1>Mon Profil</h1><p>Gérez vos informations personnelles</p></div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;max-width:900px">
  <!-- Profile Info -->
  <div class="card">
    <div class="card-header"><span class="card-title">Informations personnelles</span></div>
    <!-- Avatar -->
    <div style="display:flex;align-items:center;gap:1.25rem;margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid var(--border)">
      <div class="user-avatar" style="width:72px;height:72px;font-size:1.4rem;border-radius:50%">
        <?php if ($user['avatar']): ?>
          <img src="<?= BASE_URL ?>/public/<?= e($user['avatar']) ?>" alt="">
        <?php else: ?>
          <?= initials($user['name']) ?>
        <?php endif; ?>
      </div>
      <div>
        <div style="font-size:1.1rem;font-weight:700"><?= e($user['name']) ?></div>
        <div style="font-size:.82rem;color:var(--text-s)"><?= e($user['email']) ?></div>
        <span class="badge <?= $user['role']==='admin'?'badge-admin':'badge-info' ?>" style="margin-top:.4rem"><?= $user['role']==='admin'?'Administrateur':'Utilisateur' ?></span>
      </div>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/profile/update" enctype="multipart/form-data">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Nom complet</label>
        <input type="text" name="name" class="form-control" value="<?= e($user['name']) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Adresse email</label>
        <input type="email" name="email" class="form-control" value="<?= e($user['email']) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Photo de profil</label>
        <input type="file" name="avatar" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
        <p class="form-hint">JPG, PNG, GIF — max 2 Mo</p>
      </div>
      <button type="submit" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Mettre à jour
      </button>
    </form>
  </div>

  <!-- Password -->
  <div class="card">
    <div class="card-header"><span class="card-title">Changer le mot de passe</span></div>
    <form method="POST" action="<?= BASE_URL ?>/profile/password">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Mot de passe actuel</label>
        <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nouveau mot de passe</label>
        <input type="password" name="new_password" class="form-control" placeholder="Min. 8 caractères" required>
      </div>
      <div class="form-group">
        <label class="form-label">Confirmer le nouveau mot de passe</label>
        <input type="password" name="confirm_password" class="form-control" placeholder="Répétez" required>
      </div>
      <div style="padding:1rem;background:rgba(255,179,71,.08);border:1px solid rgba(255,179,71,.2);border-radius:var(--radius-s);margin-bottom:1.25rem;font-size:.82rem;color:var(--text-m)">
        Votre mot de passe doit contenir au moins 8 caractères.
      </div>
      <button type="submit" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        Changer le mot de passe
      </button>
    </form>

    <!-- Account info -->
    <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--border)">
      <div style="font-size:.8rem;font-weight:600;color:var(--text-s);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.75rem">Informations du compte</div>
      <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.85rem">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--text-s)">Membre depuis</span><span><?= formatDate($user['created_at'], 'd/m/Y') ?></span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--text-s)">Rôle</span><span><?= $user['role']==='admin'?'Administrateur':'Utilisateur' ?></span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--text-s)">Statut</span>
          <span style="color:<?= $user['is_active']?'var(--success)':'var(--danger)' ?>">
            <?= $user['is_active']?'Actif':'Désactivé' ?>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<!-- Scripts pour les actions du profil (Menu flottant) -->
<?php if ($user['role'] !== 'admin'): ?>
<script>
function toggleProfileActionsDropdown() {
  const dropdown = document.getElementById('profileActionsDropdown');
  if (dropdown) {
    dropdown.classList.toggle('open');
  }
}

// Fermer le menu si clic en dehors
document.addEventListener('click', function(e) {
  const dropdown = document.getElementById('profileActionsDropdown');
  const btn = document.getElementById('btnProfileActions');
  if (dropdown && btn && !btn.contains(e.target) && !dropdown.contains(e.target)) {
    dropdown.classList.remove('open');
  }
});
</script>
<?php endif; ?>

<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>

