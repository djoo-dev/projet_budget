<?php
$pageTitle = 'Catégories';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
$currentUserId = Auth::user()['id'];
$defaults = array_filter($categories, fn($c) => $c['user_id'] === null);
$customs  = array_filter($categories, fn($c) => $c['user_id'] !== null);
$iconList = ['tag','shopping-cart','car','home','heart','music','book','laptop','briefcase','coffee','gift','zap','film','phone','camera','smile','star','award','anchor','activity'];
$colorList = ['#6C63FF','#00D4AA','#FF6B6B','#FFB347','#3FC6F1','#A78BFA','#F472B6','#34D399','#FB923C','#60A5FA'];
?>
<div class="page-header">
  <div class="page-header-left"><h1>Catégories</h1><p>Gérez vos catégories de transactions</p></div>
  <button class="btn btn-primary" onclick="document.getElementById('createModal').classList.add('open')">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    Nouvelle catégorie
  </button>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
  <!-- Default Categories -->
  <div class="card">
    <div class="card-header"><span class="card-title">Catégories par défaut</span><span class="badge badge-info"><?= count($defaults) ?></span></div>
    <div style="display:flex;flex-direction:column;gap:.5rem">
      <?php foreach ($defaults as $c): ?>
      <div style="display:flex;align-items:center;gap:.75rem;padding:.6rem .75rem;background:var(--surface2);border-radius:var(--radius-s)">
        <div class="cat-icon-wrap" style="background:<?= e($c['color']) ?>22">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="<?= e($c['color']) ?>" stroke-width="2" style="width:15px;height:15px"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        </div>
        <span style="flex:1;font-size:.875rem;font-weight:500"><?= e($c['name']) ?></span>
        <span class="badge badge-<?= $c['type']==='income'?'income':'expense' ?>"><?= $c['type']==='income'?'Revenu':'Dépense' ?></span>
        <span style="font-size:.72rem;color:var(--text-s)">Défaut</span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Custom Categories -->
  <div class="card">
    <div class="card-header"><span class="card-title">Mes catégories</span><span class="badge badge-admin"><?= count($customs) ?></span></div>
    <?php if (empty($customs)): ?>
      <div class="empty-state" style="padding:2rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
        <h3>Aucune catégorie personnalisée</h3>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:.5rem">
        <?php foreach ($customs as $c): ?>
        <div style="display:flex;align-items:center;gap:.75rem;padding:.6rem .75rem;background:var(--surface2);border-radius:var(--radius-s)">
          <div class="cat-icon-wrap" style="background:<?= e($c['color']) ?>22">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="<?= e($c['color']) ?>" stroke-width="2" style="width:15px;height:15px"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
          </div>
          <span style="flex:1;font-size:.875rem;font-weight:500"><?= e($c['name']) ?></span>
          <span class="badge badge-<?= $c['type']==='income'?'income':'expense' ?>"><?= $c['type']==='income'?'Revenu':'Dépense' ?></span>
          <div style="display:flex;gap:.3rem">
            <form method="POST" action="<?= BASE_URL ?>/categories/delete/<?= $c['id'] ?>" onsubmit="return confirm('Supprimer cette catégorie ?')">
              <?= csrfField() ?>
              <button type="submit" class="btn btn-danger btn-icon btn-sm">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
              </button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Create Modal -->
<div class="modal-overlay" id="createModal">
  <div class="modal">
    <div class="modal-header">
      <h2 class="modal-title">Nouvelle catégorie</h2>
      <button class="modal-close" onclick="document.getElementById('createModal').classList.remove('open')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/categories/store">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Nom *</label>
        <input type="text" name="name" class="form-control" placeholder="Ex: Abonnements" required>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Type *</label>
          <select name="type" class="form-control" required>
            <option value="expense">Dépense</option>
            <option value="income">Revenu</option>
            <option value="both">Les deux</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Icône</label>
          <select name="icon" class="form-control">
            <?php foreach ($iconList as $icon): ?><option value="<?= $icon ?>"><?= $icon ?></option><?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Couleur</label>
        <div class="color-options">
          <?php foreach ($colorList as $i => $color): ?>
            <div class="color-opt <?= $i===0?'selected':'' ?>" style="background:<?= $color ?>"
                 onclick="selectColor('<?= $color ?>',this)"></div>
          <?php endforeach; ?>
        </div>
        <input type="hidden" name="color" id="colorInput" value="<?= $colorList[0] ?>">
      </div>
      <div style="display:flex;gap:.75rem;justify-content:flex-end;margin-top:.5rem">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('createModal').classList.remove('open')">Annuler</button>
        <button type="submit" class="btn btn-primary">Créer</button>
      </div>
    </form>
  </div>
</div>
<script>
function selectColor(c,el){
  document.getElementById('colorInput').value=c;
  document.querySelectorAll('.color-opt').forEach(o=>o.classList.remove('selected'));
  el.classList.add('selected');
}
</script>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
