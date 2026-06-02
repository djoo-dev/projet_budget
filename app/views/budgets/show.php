<?php
$pageTitle = 'Détail du Budget';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
$currentUser = Auth::user();
?>
<div class="page-header">
  <div class="page-header-left">
    <h1><?= e($budget['name']) ?></h1>
    <p>Par <?= e($budget['owner_name']) ?> · <?php
      $periods = ['monthly'=>'Mensuel','weekly'=>'Hebdomadaire','custom'=>'Personnalisé'];
      echo $periods[$budget['period']] ?? $budget['period'];
    ?></p>
  </div>
  <div style="display:flex;gap:.75rem">
    <a href="<?= BASE_URL ?>/budgets/edit/<?= $budget['id'] ?>" class="btn btn-ghost">Modifier</a>
    <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
      Retour
    </a>
  </div>
</div>

<!-- Progress Overview -->
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.25rem;margin-bottom:1.5rem">
  <div class="card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center">
    <div style="position:relative;width:150px;height:150px;margin-bottom:1rem">
      <canvas id="gaugeChart" width="150" height="150"></canvas>
      <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center">
        <span style="font-size:1.8rem;font-weight:800;color:var(--<?= budgetStatusClass($percent) === 'success' ? 'success' : (budgetStatusClass($percent) === 'warning' ? 'warning' : 'danger') ?>)"><?= $percent ?>%</span>
        <span style="font-size:.72rem;color:var(--text-s)">utilisé</span>
      </div>
    </div>
    <span class="badge badge-<?= budgetStatusClass($percent) === 'danger' ? 'danger' : (budgetStatusClass($percent) === 'warning' ? 'warning' : 'success') ?>" style="font-size:.8rem;padding:.3rem .9rem"><?= budgetStatusLabel($percent) ?></span>
    <div style="margin-top:.75rem;font-size:.85rem;color:var(--text-s)">
      <strong style="color:var(--text)"><?= formatMoney($spent) ?></strong> sur <?= formatMoney($budget['total_limit']) ?>
    </div>
  </div>

  <!-- Category limits -->
  <div class="card">
    <div class="card-header"><span class="card-title">Plafonds par catégorie</span></div>
    <?php if (empty($catLimits)): ?>
      <p style="color:var(--text-s);font-size:.875rem">Aucun plafond défini par catégorie.</p>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:.85rem">
        <?php foreach ($catLimits as $cl):
          $catSpent = $spentByCat[$cl['category_id']] ?? 0;
          $catPct   = $cl['limit_amount'] > 0 ? min(100, round($catSpent / $cl['limit_amount'] * 100, 1)) : 0;
          $catSt    = budgetStatusClass($catPct);
        ?>
        <div>
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.3rem">
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.875rem">
              <span class="cat-dot" style="background:<?= e($cl['color']) ?>"></span>
              <?= e($cl['name']) ?>
            </div>
            <div style="font-size:.78rem;color:var(--text-s)"><?= formatMoney($catSpent) ?> / <?= formatMoney($cl['limit_amount']) ?> <span class="budget-pct <?= $catSt ?>">(<?= $catPct ?>%)</span></div>
          </div>
          <div class="progress-wrap">
            <div class="progress-bar <?= $catSt ?>" style="width:<?= $catPct ?>%"></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- Members + Invite -->
<?php if ($budget['is_shared']): ?>
<div class="card" style="margin-bottom:1.5rem">
  <div class="card-header">
    <span class="card-title">Membres (<?= count($members) ?>)</span>
    <?php if ($budget['owner_id'] == $currentUser['id']): ?>
      <button class="btn btn-primary btn-sm" onclick="document.getElementById('inviteModal').classList.add('open')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
        Inviter
      </button>
    <?php endif; ?>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:1rem">
    <?php foreach ($members as $m): ?>
    <div style="display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;background:var(--surface2);border-radius:var(--radius-s);min-width:200px">
      <div class="user-avatar" style="width:38px;height:38px">
        <?php if ($m['avatar']): ?>
          <img src="<?= BASE_URL ?>/public/<?= e($m['avatar']) ?>" alt="">
        <?php else: ?>
          <?= initials($m['name']) ?>
        <?php endif; ?>
      </div>
      <div style="flex:1">
        <div style="font-size:.875rem;font-weight:600"><?= e($m['name']) ?></div>
        <div style="font-size:.72rem;color:var(--text-s)"><?= e($m['email']) ?></div>
      </div>
      <span class="badge <?= $m['role']==='owner'?'badge-admin':'badge-info' ?>"><?= $m['role']==='owner'?'Propriétaire':'Membre' ?></span>
      <?php if ($budget['owner_id'] == $currentUser['id'] && $m['role'] !== 'owner'): ?>
        <form method="POST" action="<?= BASE_URL ?>/budgets/<?= $budget['id'] ?>/remove-member" onsubmit="return confirm('Retirer ce membre ?')">
          <?= csrfField() ?>
          <input type="hidden" name="member_id" value="<?= $m['user_id'] ?>">
          <button type="submit" class="btn btn-ghost btn-icon btn-sm" title="Retirer">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </form>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<!-- Invite Modal -->
<div class="modal-overlay" id="inviteModal">
  <div class="modal">
    <div class="modal-header">
      <h2 class="modal-title">Inviter un membre</h2>
      <button class="modal-close" onclick="document.getElementById('inviteModal').classList.remove('open')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <form method="POST" action="<?= BASE_URL ?>/budgets/<?= $budget['id'] ?>/invite">
      <?= csrfField() ?>
      <div class="form-group">
        <label class="form-label">Email de l'utilisateur</label>
        <input type="email" name="email" class="form-control" placeholder="utilisateur@exemple.com" required>
        <p class="form-hint">L'utilisateur doit avoir un compte Stouchi.</p>
      </div>
      <div style="display:flex;gap:.75rem;justify-content:flex-end">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('inviteModal').classList.remove('open')">Annuler</button>
        <button type="submit" class="btn btn-primary">Envoyer l'invitation</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<!-- Transactions -->
<div class="card">
  <div class="card-header">
    <span class="card-title">Transactions de ce budget</span>
    <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary btn-sm">+ Ajouter</a>
  </div>
  <?php if (empty($transactions)): ?>
    <div class="empty-state"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg><h3>Aucune transaction</h3></div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Date</th><th>Description</th><th>Catégorie</th><th>Auteur</th><th style="text-align:right">Montant</th></tr></thead>
        <tbody>
          <?php foreach ($transactions as $tx): ?>
          <tr>
            <td style="font-size:.82rem;color:var(--text-s)"><?= formatDate($tx['date']) ?></td>
            <td style="font-size:.875rem"><?= e($tx['description'] ?: '—') ?></td>
            <td>
              <?php if ($tx['category_name']): ?>
                <div style="display:flex;align-items:center;gap:.4rem"><span class="cat-dot" style="background:<?= e($tx['category_color']) ?>"></span><?= e($tx['category_name']) ?></div>
              <?php else: ?>—<?php endif; ?>
            </td>
            <td style="font-size:.82rem;color:var(--text-s)"><?= e($tx['author_name'] ?? '—') ?></td>
            <td style="text-align:right"><span class="tx-amount <?= $tx['type'] ?>"><?= $tx['type']==='income'?'+':'-' ?><?= formatMoney($tx['amount']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
const gaugeCtx = document.getElementById('gaugeChart');
const pct = <?= $percent ?>;
const colors = { success:'#00D4AA', warning:'#FFB347', danger:'#FF6B6B' };
const status = pct >= 100 ? 'danger' : (pct >= 80 ? 'warning' : 'success');
const isLightMode = document.body.classList.contains('light-mode');
const emptyBg = isLightMode ? 'rgba(0,0,0,0.05)' : 'rgba(255,255,255,0.05)';

new Chart(gaugeCtx, {
  type: 'doughnut',
  data: {
    datasets: [{ data:[pct, 100-pct], backgroundColor:[colors[status], emptyBg],
      borderColor:'transparent', borderWidth:0 }]
  },
  options: { cutout:'80%', responsive:false, plugins:{ legend:{display:false}, tooltip:{enabled:false} } }
});
</script>
<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
