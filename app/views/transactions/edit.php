<?php
$pageTitle = 'Modifier la Transaction';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left"><h1>Modifier la Transaction</h1></div>
  <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Retour
  </a>
</div>
<div style="max-width:680px">
  <div class="card">
    <form method="POST" action="<?= BASE_URL ?>/transactions/update/<?= $tx['id'] ?>">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Type</label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
          <label style="cursor:pointer">
            <input type="radio" name="type" value="expense" <?= $tx['type']==='expense'?'checked':'' ?> style="display:none" class="type-radio" id="t-expense">
            <div class="type-btn" id="btn-expense" style="display:flex;align-items:center;justify-content:center;gap:.6rem;padding:.9rem;border-radius:var(--radius-s);border:2px solid var(--border);transition:all .2s;font-weight:600;font-size:.9rem;color:var(--text-m)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
              Dépense
            </div>
          </label>
          <label style="cursor:pointer">
            <input type="radio" name="type" value="income" <?= $tx['type']==='income'?'checked':'' ?> style="display:none" class="type-radio" id="t-income">
            <div class="type-btn" id="btn-income" style="display:flex;align-items:center;justify-content:center;gap:.6rem;padding:.9rem;border-radius:var(--radius-s);border:2px solid var(--border);transition:all .2s;font-weight:600;font-size:.9rem;color:var(--text-m)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
              Revenu
            </div>
          </label>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Montant (MAD)</label>
          <div class="input-group">
            <span class="input-prefix">MAD</span>
            <input type="number" name="amount" step="0.01" min="0.01" class="form-control" value="<?= e($tx['amount']) ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Date</label>
          <input type="date" name="date" class="form-control" value="<?= e($tx['date']) ?>" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Catégorie</label>
          <select name="category_id" class="form-control">
            <option value="">— Aucune —</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $tx['category_id']==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Budget</label>
          <select name="budget_id" class="form-control">
            <option value="">— Aucun —</option>
            <?php foreach ($budgets as $b): ?>
              <option value="<?= $b['id'] ?>" <?= $tx['budget_id']==$b['id']?'selected':'' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control" value="<?= e($tx['description']) ?>">
      </div>
      <div style="display:flex;gap:.75rem;justify-content:flex-end">
        <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
      </div>
    </form>
  </div>
</div>
<script>
function updateTypeUI(){
  const expChecked=document.getElementById('t-expense').checked;
  document.getElementById('btn-expense').style.cssText+= expChecked ? ';border-color:var(--danger);background:rgba(255,107,107,.1);color:var(--danger)' : ';border-color:var(--border);background:;color:var(--text-m)';
  document.getElementById('btn-income').style.cssText += !expChecked ? ';border-color:var(--success);background:rgba(0,212,170,.1);color:var(--success)' : ';border-color:var(--border);background:;color:var(--text-m)';
}
document.querySelectorAll('.type-radio').forEach(r=>r.addEventListener('change',updateTypeUI));
updateTypeUI();
</script>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
