<?php
$pageTitle = 'Modifier le Budget';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left"><h1>Modifier le Budget</h1></div>
  <div style="display:flex;gap:.75rem">
    <form method="POST" action="<?= BASE_URL ?>/budgets/delete/<?= $budget['id'] ?>" onsubmit="return confirm('Supprimer ce budget ? Toutes les données associées seront perdues.')">
      <?= csrfField() ?>
      <button type="submit" class="btn btn-danger btn-sm">Supprimer le budget</button>
    </form>
    <a href="<?= BASE_URL ?>/budgets/<?= $budget['id'] ?>" class="btn btn-ghost">Retour</a>
  </div>
</div>
<div style="max-width:720px">
  <form method="POST" action="<?= BASE_URL ?>/budgets/update/<?= $budget['id'] ?>">
    <?= csrfField() ?>
    <div class="card" style="margin-bottom:1.25rem">
      <div class="card-header"><span class="card-title">Informations</span></div>
      <div class="form-group">
        <label class="form-label">Nom *</label>
        <input type="text" name="name" class="form-control" value="<?= e($budget['name']) ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" value="<?= e($budget['description'] ?? '') ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Période *</label>
          <select name="period" class="form-control" required>
            <option value="monthly" <?= $budget['period']==='monthly'?'selected':'' ?>>Mensuel</option>
            <option value="weekly"  <?= $budget['period']==='weekly' ?'selected':'' ?>>Hebdomadaire</option>
            <option value="custom"  <?= $budget['period']==='custom' ?'selected':'' ?>>Personnalisé</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Plafond total (TND) *</label>
          <div class="input-group">
            <span class="input-prefix">TND</span>
            <input type="number" name="total_limit" step="0.01" min="1" class="form-control" value="<?= e($budget['total_limit']) ?>" required>
          </div>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Date de début *</label>
          <input type="date" name="start_date" class="form-control" value="<?= e($budget['start_date']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Date de fin</label>
          <input type="date" name="end_date" class="form-control" value="<?= e($budget['end_date'] ?? '') ?>">
        </div>
      </div>
      <label class="form-check">
        <input type="checkbox" name="is_shared" value="1" <?= $budget['is_shared']?'checked':'' ?>>
        <span style="font-size:.875rem;color:var(--text-m)">Budget partagé</span>
      </label>
    </div>
    <div class="card" style="margin-bottom:1.25rem">
      <div class="card-header"><span class="card-title">Plafonds par catégorie</span></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
        <?php
        $expCats = array_filter($categories, fn($c) => in_array($c['type'],['expense','both']));
        foreach ($expCats as $c): ?>
        <div style="display:flex;align-items:center;gap:.75rem;padding:.6rem;background:var(--surface2);border-radius:var(--radius-s)">
          <span class="cat-dot" style="background:<?= e($c['color']) ?>"></span>
          <span style="flex:1;font-size:.85rem"><?= e($c['name']) ?></span>
          <input type="number" name="cat_limits[<?= $c['id'] ?>]" step="0.01" min="0"
                 class="form-control" style="width:110px;padding:.4rem .6rem;font-size:.82rem"
                 placeholder="TND" value="<?= e($limitsMap[$c['id']] ?? '') ?>">
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div style="display:flex;gap:.75rem;justify-content:flex-end">
      <a href="<?= BASE_URL ?>/budgets/<?= $budget['id'] ?>" class="btn btn-ghost">Annuler</a>
      <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </div>
  </form>
</div>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
