<?php
$pageTitle = 'Budgets Partagés';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Budgets Partagés</h1>
    <p><?= count($sharedBudgets) ?> budget(s) partagé(s) dans le système</p>
  </div>
  <a href="<?= BASE_URL ?>/admin" class="btn btn-ghost">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Retour Admin
  </a>
</div>

<?php if (empty($sharedBudgets)): ?>
<div class="card">
  <div class="empty-state">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    <h3>Aucun budget partagé</h3>
    <p>Les utilisateurs n'ont pas encore créé de budgets collaboratifs.</p>
  </div>
</div>
<?php else: ?>
<div class="card" style="padding:0">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Nom du budget</th>
          <th>Propriétaire</th>
          <th>Période</th>
          <th>Membres</th>
          <th>Plafond</th>
          <th>Dépensé</th>
          <th>Avancement</th>
          <th>Créé le</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($sharedBudgets as $b):
          $pct    = $b['total_limit'] > 0 ? min(100, round(($b['total_spent'] / $b['total_limit']) * 100, 1)) : 0;
          $barCls = $pct >= 100 ? 'danger' : ($pct >= 80 ? 'warning' : 'success');
          $periods = ['monthly' => 'Mensuel', 'weekly' => 'Hebdomadaire', 'custom' => 'Personnalisé'];
        ?>
        <tr>
          <td>
            <div style="font-weight:600"><?= e($b['name']) ?></div>
            <?php if ($b['description']): ?>
              <div style="font-size:.78rem;color:var(--text-s);margin-top:.2rem"><?= e(substr($b['description'],0,50)) ?>…</div>
            <?php endif; ?>
          </td>
          <td style="color:var(--text-m);font-size:.875rem"><?= e($b['owner_name']) ?></td>
          <td><span class="badge badge-info"><?= $periods[$b['period']] ?? $b['period'] ?></span></td>
          <td style="text-align:center;font-weight:600"><?= (int)$b['member_count'] ?></td>
          <td style="font-weight:600"><?= number_format($b['total_limit'], 2, ',', ' ') ?> MAD</td>
          <td style="font-weight:600;color:var(--danger)"><?= number_format($b['total_spent'], 2, ',', ' ') ?> MAD</td>
          <td style="min-width:130px">
            <div style="display:flex;align-items:center;gap:.5rem">
              <div class="progress-wrap" style="flex:1">
                <div class="progress-bar <?= $barCls ?>" style="width:<?= $pct ?>%"></div>
              </div>
              <span style="font-size:.75rem;font-weight:700;color:var(--<?= $barCls ?>);min-width:36px;text-align:right"><?= $pct ?>%</span>
            </div>
          </td>
          <td style="font-size:.82rem;color:var(--text-s)"><?= formatDate($b['created_at'], 'd/m/Y') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>

<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
