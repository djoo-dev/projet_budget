<?php
require_once ROOT_PATH . '/app/models/Transaction.php';
require_once ROOT_PATH . '/app/models/Budget.php';
require_once ROOT_PATH . '/app/models/Category.php';
require_once ROOT_PATH . '/app/models/Alert.php';

/**
 * Contrôleur du Tableau de Bord.
 */
class DashboardController
{
    private Transaction $txModel;
    private Budget      $budgetModel;
    private Category    $catModel;
    private Alert       $alertModel;

    public function __construct()
    {
        Auth::require();
        $this->txModel     = new Transaction();
        $this->budgetModel = new Budget();
        $this->catModel    = new Category();
        $this->alertModel  = new Alert();
    }

    public function index(): void
    {
        $user   = Auth::user();
        $userId = $user['id'];

        // Période en cours (mois courant)
        $dateFrom = date('Y-m-01');
        $dateTo   = date('Y-m-t');

        // Totaux
        $totals  = $this->txModel->totals($userId, $dateFrom, $dateTo);
        $balance = $totals['income'] - $totals['expense'];
        $savings = $totals['income'] > 0
            ? round((($totals['income'] - $totals['expense']) / $totals['income']) * 100, 1)
            : 0;

        // Dépenses par catégorie
        $byCategory = $this->txModel->expensesByCategory($userId, $dateFrom, $dateTo);

        // Tendance mensuelle 6 mois
        $trend = $this->txModel->monthlyTrend($userId, 6);

        // Dernières transactions
        $recentTx = $this->txModel->allForUser($userId, ['limit' => 8]);

        // Budgets avec avancement
        $budgets = $this->budgetModel->allForUser($userId);
        foreach ($budgets as &$b) {
            $spent = $this->txModel->totalForBudget($b['id']);
            $b['spent']   = $spent;
            $b['percent'] = $b['total_limit'] > 0 ? min(100, round(($spent / $b['total_limit']) * 100, 1)) : 0;
            $b['status']  = budgetStatusClass($b['percent']);
            $b['label']   = budgetStatusLabel($b['percent']);
        }
        unset($b);

        // Alertes non lues
        $alerts      = $this->alertModel->allForUser($userId, 5);
        $alertsCount = $this->alertModel->countUnread($userId);

        view('dashboard.index', compact(
            'user','totals','balance','savings','byCategory',
            'trend','recentTx','budgets','alerts','alertsCount'
        ));
    }

    /** Données JSON pour les graphiques (appelé en AJAX) */
    public function chartData(): void
    {
        Auth::require();
        $userId = Auth::user()['id'];
        $months = (int)($_GET['months'] ?? 6);

        header('Content-Type: application/json');
        echo json_encode([
            'trend'      => $this->txModel->monthlyTrend($userId, $months),
            'byCategory' => $this->txModel->expensesByCategory(
                $userId, date('Y-m-01'), date('Y-m-t')
            ),
        ]);
    }
}
