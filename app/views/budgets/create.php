<?php
$pageTitle = 'Nouveau Budget';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
$old = Session::flash('old') ?? [];
?>
<div class="page-header">
  <div class="page-header-left"><h1>Nouveau Budget</h1><p>Définissez vos plafonds budgétaires</p></div>
  <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Retour
  </a>
</div>
<div style="max-width:720px">
  <form method="POST" action="<?= BASE_URL ?>/budgets/store">
    <?= csrfField() ?>
    <div class="card" style="margin-bottom:1.25rem">
      <div class="card-header"><span class="card-title">Informations générales</span></div>
      <div class="form-group">
        <label class="form-label">Nom du budget *</label>
        <input type="text" name="name" class="form-control" placeholder="Ex: Budget Famille Juin 2025" value="<?= e($old['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" placeholder="Description optionnelle..." value="<?= e($old['description'] ?? '') ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Période *</label>
          <select name="period" class="form-control" required id="periodSelect" onchange="toggleEndDate()">
            <option value="monthly" <?= ($old['period']??'')==='monthly'?'selected':'' ?>>Mensuel</option>
            <option value="weekly"  <?= ($old['period']??'')==='weekly' ?'selected':'' ?>>Hebdomadaire</option>
            <option value="custom"  <?= ($old['period']??'')==='custom' ?'selected':'' ?>>Personnalisé</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Plafond total (MAD) *</label>
          <div class="input-group">
            <span class="input-prefix">MAD</span>
            <input type="number" name="total_limit" step="0.01" min="1" class="form-control" placeholder="0,00" value="<?= e($old['total_limit'] ?? '') ?>" required>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Date de début *</label>
          <input type="date" name="start_date" class="form-control" value="<?= e($old['start_date'] ?? date('Y-m-01')) ?>" required>
        </div>
        <div class="form-group" id="endDateGroup">
          <label class="form-label">Date de fin</label>
          <input type="date" name="end_date" class="form-control" value="<?= e($old['end_date'] ?? '') ?>">
        </div>
      </div>
      <label class="form-check">
        <input type="checkbox" name="is_shared" value="1" <?= isset($old['is_shared'])? 'checked':'' ?>>
        <span style="font-size:.875rem;color:var(--text-m)">Budget partagé (vous pourrez inviter des membres après création)</span>
      </label>
    </div>

    <!-- Category limits -->
    <div class="card" style="margin-bottom:1.25rem">
      <div class="card-header">
        <span class="card-title">Plafonds par catégorie</span>
        <span style="font-size:.78rem;color:var(--text-s)">Optionnel</span>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
        <?php
        $expCats = array_filter($categories, fn($c) => in_array($c['type'],['expense','both']));
        foreach ($expCats as $c): ?>
        <div style="display:flex;align-items:center;gap:.75rem;padding:.6rem;background:var(--surface2);border-radius:var(--radius-s)">
          <span class="cat-dot" style="background:<?= e($c['color']) ?>"></span>
          <span style="flex:1;font-size:.85rem"><?= e($c['name']) ?></span>
          <input type="number" name="cat_limits[<?= $c['id'] ?>]" step="0.01" min="0"
                 class="form-control" style="width:110px;padding:.4rem .6rem;font-size:.82rem"
                 placeholder="MAD" value="<?= e($old['cat_limits'][$c['id']] ?? '') ?>">
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div style="display:flex;gap:.75rem;justify-content:flex-end">
      <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost">Annuler</a>
      <button type="submit" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
        Créer le budget
      </button>
    </div>
  </form>
</div>
<script>
function toggleEndDate(){
  const v=document.getElementById('periodSelect').value;
  document.getElementById('endDateGroup').style.opacity=v==='custom'?'1':'0.5';
}
toggleEndDate();
</script>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
