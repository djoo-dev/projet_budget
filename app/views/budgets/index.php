<?php
$pageTitle = 'Mes Budgets';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>
<div class="page-header">
  <div class="page-header-left">
    <h1>Mes Budgets</h1>
    <p>Gérez vos budgets personnels et partagés</p>
  </div>
  <a href="<?= BASE_URL ?>/budgets/create" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    Nouveau budget
  </a>
</div>

<?php if (empty($budgets)): ?>
  <div class="card">
    <div class="empty-state">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
      <h3>Aucun budget pour le moment</h3>
      <p>Créez votre premier budget pour commencer à suivre vos finances</p>
      <a href="<?= BASE_URL ?>/budgets/create" class="btn btn-primary" style="margin-top:1rem">Créer un budget</a>
    </div>
  </div>
<?php else: ?>
  <div class="budgets-grid">
    <?php foreach ($budgets as $b): ?>
    <div class="budget-card">
      <div class="budget-card-header">
        <div>
          <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.3rem">
            <div class="budget-name"><?= e($b['name']) ?></div>
            <?php if ($b['is_shared']): ?>
              <span class="shared-badge">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:11px"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Partagé
              </span>
            <?php endif; ?>
          </div>
          <div class="budget-period">
            <?php
            $periods = ['monthly'=>'Mensuel','weekly'=>'Hebdomadaire','custom'=>'Personnalisé'];
            echo $periods[$b['period']] ?? $b['period'];
            ?> · <?= formatDate($b['start_date']) ?>
            <?php if ($b['end_date']): ?> – <?= formatDate($b['end_date']) ?><?php endif; ?>
          </div>
        </div>
        <div style="display:flex;gap:.4rem">
          <a href="<?= BASE_URL ?>/budgets/edit/<?= $b['id'] ?>" class="btn btn-ghost btn-icon btn-sm" title="Modifier">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
          </a>
        </div>
      </div>

      <!-- Progress -->
      <div class="budget-amounts">
        <span class="budget-spent"><?= formatMoney($b['spent']) ?></span>
        <span class="budget-pct <?= $b['status'] ?>"><?= $b['percent'] ?>%</span>
      </div>
      <div class="progress-wrap">
        <div class="progress-bar <?= $b['status'] ?>" style="width:<?= $b['percent'] ?>%"></div>
      </div>
      <div style="display:flex;justify-content:space-between;margin-top:.4rem">
        <span style="font-size:.75rem;color:var(--text-s)">
          <span class="badge badge-<?= $b['status'] === 'danger' ? 'danger' : ($b['status'] === 'warning' ? 'warning' : 'success') ?>"><?= $b['label'] ?></span>
        </span>
        <span style="font-size:.75rem;color:var(--text-s)">sur <?= formatMoney($b['total_limit']) ?></span>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;margin-top:1rem;padding-top:.75rem;border-top:1px solid var(--border)">
        <div style="font-size:.75rem;color:var(--text-s)"><?= $b['member_count'] ?> membre(s)</div>
        <a href="<?= BASE_URL ?>/budgets/<?= $b['id'] ?>" class="btn btn-ghost btn-sm">
          Voir le détail
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="width:14px"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
