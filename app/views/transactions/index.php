<?php
$pageTitle = 'Transactions';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>

<div class="page-header">
  <div class="page-header-left">
    <h1>Transactions</h1>
    <p>Gérez et suivez tous vos mouvements financiers</p>
  </div>
  <div style="display:flex;gap:.75rem;flex-wrap:wrap">
    <?php
      $exportParams = http_build_query(array_filter([
        'type'        => $filters['type']        ?? '',
        'category_id' => $filters['category_id'] ?? '',
        'date_from'   => $filters['date_from']   ?? '',
        'date_to'     => $filters['date_to']     ?? '',
      ]));
    ?>
    <a href="<?= BASE_URL ?>/transactions/export<?= $exportParams ? '?'.$exportParams : '' ?>" class="btn btn-ghost" title="Exporter en CSV (compatible Excel)">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
      Exporter CSV
    </a>
    <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
      Nouvelle transaction
    </a>
  </div>
</div>

<!-- Summary -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:1.25rem">
  <div class="stat-card income" style="padding:1.1rem">
    <div class="stat-label">Total Revenus</div>
    <div class="stat-value" style="font-size:1.3rem;color:var(--success)"><?= formatMoney($totals['income']) ?></div>
  </div>
  <div class="stat-card expense" style="padding:1.1rem">
    <div class="stat-label">Total Dépenses</div>
    <div class="stat-value" style="font-size:1.3rem;color:var(--danger)"><?= formatMoney($totals['expense']) ?></div>
  </div>
  <div class="stat-card balance" style="padding:1.1rem">
    <div class="stat-label">Solde net</div>
    <div class="stat-value" style="font-size:1.3rem;color:var(--primary)"><?= formatMoney($totals['income'] - $totals['expense']) ?></div>
  </div>
</div>

<!-- Filters -->
<form method="GET" action="<?= BASE_URL ?>/transactions" class="filter-bar">
  <div class="form-group">
    <label class="form-label">Rechercher</label>
    <input type="text" name="search" class="form-control" placeholder="Description..." value="<?= e($filters['search'] ?? '') ?>">
  </div>
  <div class="form-group">
    <label class="form-label">Type</label>
    <select name="type" class="form-control">
      <option value="">Tous</option>
      <option value="income"  <?= ($filters['type']??'')==='income'  ? 'selected' : '' ?>>Revenus</option>
      <option value="expense" <?= ($filters['type']??'')==='expense' ? 'selected' : '' ?>>Dépenses</option>
    </select>
  </div>
  <div class="form-group">
    <label class="form-label">Catégorie</label>
    <select name="category_id" class="form-control">
      <option value="">Toutes</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= $c['id'] ?>" <?= ($filters['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <label class="form-label">Budget</label>
    <select name="budget_id" class="form-control">
      <option value="">Tous</option>
      <?php foreach ($budgets as $b): ?>
        <option value="<?= $b['id'] ?>" <?= ($filters['budget_id'] ?? '') == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <label class="form-label">Du</label>
    <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from'] ?? '') ?>">
  </div>
  <div class="form-group">
    <label class="form-label">Au</label>
    <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to'] ?? '') ?>">
  </div>
  <div style="display:flex;gap:.5rem;align-self:flex-end">
    <button type="submit" class="btn btn-primary btn-sm">Filtrer</button>
    <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost btn-sm">Réinitialiser</a>
  </div>
</form>

<!-- Table -->
<div class="card" style="padding:0">
  <?php if (empty($transactions)): ?>
    <div class="empty-state" style="padding:3rem">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
      <h3>Aucune transaction trouvée</h3>
      <p>Modifiez vos filtres ou <a href="<?= BASE_URL ?>/transactions/create" style="color:var(--primary)">ajoutez une transaction</a></p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Date</th><th>Description</th><th>Catégorie</th><th>Budget</th><th>Auteur</th><th>Type</th><th style="text-align:right">Montant</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($transactions as $tx): ?>
        <tr>
          <td style="white-space:nowrap;color:var(--text-s);font-size:.82rem"><?= formatDate($tx['date']) ?></td>
          <td>
            <span style="font-weight:500"><?= e($tx['description'] ?: '—') ?></span>
          </td>
          <td>
            <?php if ($tx['category_name']): ?>
              <div style="display:flex;align-items:center;gap:.5rem">
                <span class="cat-dot" style="background:<?= e($tx['category_color']) ?>"></span>
                <span style="font-size:.85rem"><?= e($tx['category_name']) ?></span>
              </div>
            <?php else: ?>
              <span style="color:var(--text-s)">—</span>
            <?php endif; ?>
          </td>
          <td style="font-size:.82rem;color:var(--text-s)"><?= e($tx['budget_name'] ?? '—') ?></td>
          <td style="font-size:.82rem;color:var(--text-s)"><?= e($tx['author_name'] ?? '—') ?></td>
          <td><span class="badge badge-<?= $tx['type'] ?>"><?= $tx['type']==='income' ? 'Revenu' : 'Dépense' ?></span></td>
          <td style="text-align:right">
            <span class="tx-amount <?= $tx['type'] ?>"><?= $tx['type']==='income' ? '+' : '-' ?><?= formatMoney($tx['amount']) ?></span>
          </td>
          <td>
            <div style="display:flex;gap:.4rem">
              <a href="<?= BASE_URL ?>/transactions/edit/<?= $tx['id'] ?>" class="btn btn-ghost btn-icon btn-sm" title="Modifier">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
              </a>
              <form method="POST" action="<?= BASE_URL ?>/transactions/delete/<?= $tx['id'] ?>" onsubmit="return confirm('Supprimer cette transaction ?')">
                <?= csrfField() ?>
                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Supprimer">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
              </form>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
