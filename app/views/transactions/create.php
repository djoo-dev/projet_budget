<?php
$pageTitle = 'Nouvelle Transaction';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
$old = Session::flash('old') ?? [];
?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Nouvelle Transaction</h1>
    <p>Enregistrez un revenu ou une dépense</p>
  </div>
  <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Retour
  </a>
</div>
<div style="max-width:680px">
  <div class="card">
    <form method="POST" action="<?= BASE_URL ?>/transactions/store">
      <?= csrfField() ?>
      <!-- Type selector -->
      <div class="form-group">
        <label class="form-label">Type de transaction</label>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem">
          <label style="cursor:pointer">
            <input type="radio" name="type" value="expense" <?= ($old['type']??'expense')==='expense'?'checked':'' ?> style="display:none" class="type-radio" id="t-expense">
            <div class="type-btn" id="btn-expense" style="display:flex;align-items:center;justify-content:center;gap:.6rem;padding:.9rem;border-radius:var(--radius-s);border:2px solid var(--border);transition:all .2s;font-weight:600;font-size:.9rem;color:var(--text-m)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
              Dépense
            </div>
          </label>
          <label style="cursor:pointer">
            <input type="radio" name="type" value="income" <?= ($old['type']??'')==='income'?'checked':'' ?> style="display:none" class="type-radio" id="t-income">
            <div class="type-btn" id="btn-income" style="display:flex;align-items:center;justify-content:center;gap:.6rem;padding:.9rem;border-radius:var(--radius-s);border:2px solid var(--border);transition:all .2s;font-weight:600;font-size:.9rem;color:var(--text-m)">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:18px"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
              Revenu
            </div>
          </label>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="amount">Montant (MAD)</label>
          <div class="input-group">
            <span class="input-prefix">MAD</span>
            <input id="amount" type="number" name="amount" step="0.01" min="0.01" class="form-control"
                   placeholder="0,00" value="<?= e($old['amount'] ?? '') ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" for="date">Date</label>
          <input id="date" type="date" name="date" class="form-control"
                 value="<?= e($old['date'] ?? date('Y-m-d')) ?>" required>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label" for="category_id">Catégorie</label>
          <select id="category_id" name="category_id" class="form-control">
            <option value="">— Sélectionner —</option>
            <?php
            $grouped = ['expense'=>[], 'income'=>[], 'both'=>[]];
            foreach ($categories as $c) $grouped[$c['type']][] = $c;
            foreach ([['expense','Dépenses'],['income','Revenus'],['both','Les deux']] as [$t,$lbl]):
              if (!empty($grouped[$t])): ?>
                <optgroup label="<?= $lbl ?>">
                  <?php foreach ($grouped[$t] as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($old['category_id']??'')==$c['id']?'selected':'' ?>><?= e($c['name']) ?></option>
                  <?php endforeach; ?>
                </optgroup>
            <?php endif; endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="budget_id">Budget (optionnel)</label>
          <select id="budget_id" name="budget_id" class="form-control">
            <option value="">— Aucun —</option>
            <?php foreach ($budgets as $b): ?>
              <option value="<?= $b['id'] ?>" <?= ($old['budget_id']??'')==$b['id']?'selected':'' ?>><?= e($b['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label" for="description">Description</label>
        <input id="description" type="text" name="description" class="form-control"
               placeholder="Ex: Courses au supermarché..." value="<?= e($old['description'] ?? '') ?>">
      </div>
      <div style="display:flex;gap:.75rem;justify-content:flex-end;margin-top:.5rem">
        <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost">Annuler</a>
        <button type="submit" class="btn btn-primary">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
          Enregistrer
        </button>
      </div>
    </form>
  </div>
</div>
<script>
function updateTypeUI(){
  const expChecked = document.getElementById('t-expense').checked;
  const btnExp = document.getElementById('btn-expense');
  const btnInc = document.getElementById('btn-income');
  btnExp.style.borderColor = expChecked ? 'var(--danger)'   : 'var(--border)';
  btnExp.style.background  = expChecked ? 'rgba(255,107,107,.1)' : '';
  btnExp.style.color       = expChecked ? 'var(--danger)'   : 'var(--text-m)';
  btnInc.style.borderColor = !expChecked ? 'var(--success)'  : 'var(--border)';
  btnInc.style.background  = !expChecked ? 'rgba(0,212,170,.1)' : '';
  btnInc.style.color       = !expChecked ? 'var(--success)'  : 'var(--text-m)';
}
document.querySelectorAll('.type-radio').forEach(r => r.addEventListener('change', updateTypeUI));
updateTypeUI();
</script>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
