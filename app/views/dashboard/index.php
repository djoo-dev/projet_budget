<?php
$pageTitle = 'Tableau de Bord';
require_once ROOT_PATH . '/app/models/Alert.php';
require_once ROOT_PATH . '/app/views/templates/header.php';
?>

<div class="page-header">
  <div class="page-header-left">
    <h1>Tableau de Bord</h1>
    <p>Bienvenue, <?= e($user['name']) ?> — voici vos finances du mois</p>
  </div>
  <a href="<?= BASE_URL ?>/transactions/create" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
    Ajouter une transaction
  </a>
</div>

<!-- ── Stat Cards ── -->
<div class="stats-grid">
  <div class="stat-card income">
    <div class="stat-icon income">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
    </div>
    <div class="stat-label">Revenus du mois</div>
    <div class="stat-value" style="color:var(--success)"><?= formatMoney($totals['income']) ?></div>
    <div class="stat-sub">Ce mois-ci</div>
  </div>
  <div class="stat-card expense">
    <div class="stat-icon expense">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
    </div>
    <div class="stat-label">Dépenses du mois</div>
    <div class="stat-value" style="color:var(--danger)"><?= formatMoney($totals['expense']) ?></div>
    <div class="stat-sub">Ce mois-ci</div>
  </div>
  <div class="stat-card balance">
    <div class="stat-icon balance">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V7m0 9v1"/></svg>
    </div>
    <div class="stat-label">Solde disponible</div>
    <div class="stat-value" style="color:<?= $balance >= 0 ? 'var(--success)' : 'var(--danger)' ?>"><?= formatMoney($balance) ?></div>
    <div class="stat-sub">Revenus − Dépenses</div>
  </div>
  <div class="stat-card savings">
    <div class="stat-icon savings">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    </div>
    <div class="stat-label">Taux d'épargne</div>
    <div class="stat-value" style="color:var(--warning)"><?= $savings ?>%</div>
    <div class="stat-sub">Du revenu total</div>
  </div>
</div>

<!-- ── Charts Row ── -->
<div style="display:grid;grid-template-columns:1fr 1.6fr;gap:1.25rem;margin-bottom:1.5rem">
  <!-- Doughnut -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Dépenses par catégorie</span>
    </div>
    <?php if (empty($byCategory)): ?>
      <div class="empty-state" style="padding:2rem 1rem">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
        <p>Aucune dépense ce mois</p>
      </div>
    <?php else: ?>
      <div class="chart-container" style="max-height:220px;display:flex;justify-content:center">
        <canvas id="donutChart" style="max-height:220px"></canvas>
      </div>
      <div style="margin-top:1rem;display:flex;flex-wrap:wrap;gap:.5rem .75rem">
        <?php foreach ($byCategory as $c): ?>
          <div style="display:flex;align-items:center;gap:.4rem;font-size:.75rem;color:var(--text-m)">
            <span class="cat-dot" style="background:<?= e($c['color']) ?>"></span>
            <?= e($c['name']) ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Line Chart -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Évolution sur 6 mois</span>
    </div>
    <div class="chart-container" style="height:220px">
      <canvas id="lineChart"></canvas>
    </div>
  </div>
</div>

<!-- ── Budgets + Recent Transactions ── -->
<div style="display:grid;grid-template-columns:1fr 1.4fr;gap:1.25rem">
  <!-- Budgets -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Mes Budgets</span>
      <a href="<?= BASE_URL ?>/budgets" class="btn btn-ghost btn-sm">Voir tout</a>
    </div>
    <?php if (empty($budgets)): ?>
      <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        <h3>Aucun budget</h3>
        <p><a href="<?= BASE_URL ?>/budgets/create" style="color:var(--primary)">Créer un budget</a></p>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:1rem">
        <?php foreach (array_slice($budgets,0,4) as $b): ?>
          <div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.4rem">
              <a href="<?= BASE_URL ?>/budgets/<?= $b['id'] ?>" style="font-size:.875rem;font-weight:600;color:var(--text)"><?= e($b['name']) ?></a>
              <span class="budget-pct <?= $b['status'] ?>"><?= $b['percent'] ?>%</span>
            </div>
            <div class="progress-wrap">
              <div class="progress-bar <?= $b['status'] ?>" style="width:<?= $b['percent'] ?>%"></div>
            </div>
            <div style="display:flex;justify-content:space-between;margin-top:.3rem;font-size:.72rem;color:var(--text-s)">
              <span><?= formatMoney($b['spent']) ?> dépensés</span>
              <span>sur <?= formatMoney($b['total_limit']) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Recent Transactions -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">Transactions récentes</span>
      <a href="<?= BASE_URL ?>/transactions" class="btn btn-ghost btn-sm">Voir tout</a>
    </div>
    <?php if (empty($recentTx)): ?>
      <div class="empty-state">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        <h3>Aucune transaction</h3>
        <p><a href="<?= BASE_URL ?>/transactions/create" style="color:var(--primary)">Ajouter une transaction</a></p>
      </div>
    <?php else: ?>
      <div style="display:flex;flex-direction:column;gap:.1rem">
        <?php foreach ($recentTx as $tx): ?>
          <div style="display:flex;align-items:center;gap:.75rem;padding:.65rem 0;border-bottom:1px solid var(--border)">
            <div class="cat-icon-wrap" style="background:<?= e($tx['category_color'] ?? '#6C63FF') ?>22">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="<?= e($tx['category_color'] ?? '#6C63FF') ?>" stroke-width="2" style="width:15px;height:15px">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
              </svg>
            </div>
            <div style="flex:1;min-width:0">
              <div style="font-size:.85rem;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($tx['description'] ?: ($tx['category_name'] ?? 'Sans catégorie')) ?></div>
              <div style="font-size:.72rem;color:var(--text-s)"><?= formatDate($tx['date']) ?> · <?= e($tx['author_name'] ?? '') ?></div>
            </div>
            <div class="tx-amount <?= $tx['type'] ?>"><?= $tx['type']==='income' ? '+' : '-' ?><?= formatMoney($tx['amount']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
const trendData = <?= json_encode($trend) ?>;
const catData   = <?= json_encode($byCategory) ?>;
const months    = trendData.map(r => r.month);
const incomes   = trendData.map(r => parseFloat(r.income));
const expenses  = trendData.map(r => parseFloat(r.expense));

const isLightMode = document.body.classList.contains('light-mode');
const textColor = isLightMode ? '#3D4065' : '#7B7F96';
const gridColor = isLightMode ? 'rgba(0,0,0,0.06)' : 'rgba(255,255,255,0.05)';
const donutBorder = isLightMode ? '#FFFFFF' : '#1A1D27';

Chart.defaults.color = textColor;
Chart.defaults.font.family = 'Inter, sans-serif';

// Line Chart
const lineCtx = document.getElementById('lineChart');
if(lineCtx){
  new Chart(lineCtx, {
    type: 'line',
    data: {
      labels: months,
      datasets: [
        { label:'Revenus', data: incomes, borderColor:'#00D4AA', backgroundColor:'rgba(0,212,170,.08)',
          tension:.4, fill:true, pointBackgroundColor:'#00D4AA', pointRadius:4 },
        { label:'Dépenses', data: expenses, borderColor:'#FF6B6B', backgroundColor:'rgba(255,107,107,.08)',
          tension:.4, fill:true, pointBackgroundColor:'#FF6B6B', pointRadius:4 }
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins:{ legend:{ labels:{ boxWidth:10, padding:16 } } },
      scales:{
        x:{ grid:{ color: gridColor }, ticks:{ color: textColor } },
        y:{ grid:{ color: gridColor }, ticks:{ color: textColor, callback: v => v.toLocaleString()+' MAD' } }
      }
    }
  });
}

// Donut Chart
const donutCtx = document.getElementById('donutChart');
if(donutCtx && catData.length){
  new Chart(donutCtx, {
    type: 'doughnut',
    data: {
      labels: catData.map(c => c.name),
      datasets: [{ data: catData.map(c => parseFloat(c.total)),
        backgroundColor: catData.map(c => c.color),
        borderColor: donutBorder, borderWidth: 2, hoverOffset: 6 }]
    },
    options: {
      responsive: true, maintainAspectRatio: false, cutout: '70%',
      plugins:{ legend:{ display:false } }
    }
  });
}
</script>

<?php require_once ROOT_PATH . '/app/views/templates/footer.php'; ?>
