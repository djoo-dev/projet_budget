<?php
require_once ROOT_PATH . '/app/models/Transaction.php';
require_once ROOT_PATH . '/app/models/Category.php';
require_once ROOT_PATH . '/app/models/Budget.php';
require_once ROOT_PATH . '/app/models/Alert.php';

/**
 * Contrôleur des Transactions.
 */
class TransactionController
{
    private Transaction $txModel;
    private Category    $catModel;
    private Budget      $budgetModel;
    private Alert       $alertModel;

    public function __construct()
    {
        Auth::require();
        $this->txModel     = new Transaction();
        $this->catModel    = new Category();
        $this->budgetModel = new Budget();
        $this->alertModel  = new Alert();
    }

    public function index(): void
    {
        $userId = Auth::user()['id'];
        $filters = [
            'type'        => sanitize($_GET['type']        ?? ''),
            'category_id' => (int)($_GET['category_id']   ?? 0) ?: null,
            'budget_id'   => (int)($_GET['budget_id']     ?? 0) ?: null,
            'date_from'   => sanitize($_GET['date_from']   ?? ''),
            'date_to'     => sanitize($_GET['date_to']     ?? ''),
            'search'      => sanitize($_GET['search']      ?? ''),
        ];

        $transactions = $this->txModel->allForUser($userId, array_filter($filters));
        $categories   = $this->catModel->allForUser($userId);
        $budgets      = $this->budgetModel->allForUser($userId);
        $totals       = $this->txModel->totals($userId);

        view('transactions.index', compact('transactions','categories','budgets','filters','totals'));
    }

    public function create(): void
    {
        $userId     = Auth::user()['id'];
        $categories = $this->catModel->allForUser($userId);
        $budgets    = $this->budgetModel->allForUser($userId);
        view('transactions.create', compact('categories','budgets'));
    }

    public function store(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/transactions/create');
        }

        $this->txModel->create([
            'user_id'     => $userId,
            'budget_id'   => (int)($_POST['budget_id']   ?? 0) ?: null,
            'category_id' => (int)($_POST['category_id'] ?? 0) ?: null,
            'type'        => sanitize($_POST['type']),
            'amount'      => (float)$_POST['amount'],
            'date'        => sanitize($_POST['date']),
            'description' => sanitize($_POST['description'] ?? ''),
        ]);

        // Vérifier alertes budgétaires
        $this->alertModel->checkBudgetAlerts($userId, $this->budgetModel, $this->txModel);

        Session::flash('success', 'Transaction enregistrée avec succès !');
        redirect('/transactions');
    }

    public function edit(string $id): void
    {
        $userId = Auth::user()['id'];
        $tx     = $this->txModel->findById((int)$id);
        if (!$tx || $tx['user_id'] != $userId) {
            Session::flash('error', 'Transaction introuvable.');
            redirect('/transactions');
        }
        $categories = $this->catModel->allForUser($userId);
        $budgets    = $this->budgetModel->allForUser($userId);
        view('transactions.edit', compact('tx','categories','budgets'));
    }

    public function update(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $tx     = $this->txModel->findById((int)$id);
        if (!$tx || $tx['user_id'] != $userId) redirect('/transactions');

        $errors = $this->validate($_POST);
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/transactions/edit/' . $id);
        }

        $this->txModel->update((int)$id, [
            'budget_id'   => (int)($_POST['budget_id']   ?? 0) ?: null,
            'category_id' => (int)($_POST['category_id'] ?? 0) ?: null,
            'type'        => sanitize($_POST['type']),
            'amount'      => (float)$_POST['amount'],
            'date'        => sanitize($_POST['date']),
            'description' => sanitize($_POST['description'] ?? ''),
        ]);

        $this->alertModel->checkBudgetAlerts($userId, $this->budgetModel, $this->txModel);
        Session::flash('success', 'Transaction mise à jour.');
        redirect('/transactions');
    }

    public function delete(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $this->txModel->delete((int)$id, $userId);
        Session::flash('success', 'Transaction supprimée.');
        redirect('/transactions');
    }

    /** Export CSV des transactions (§13 bonus CdC) */
    public function exportCsv(): void
    {
        $userId = Auth::user()['id'];
        $filters = [
            'type'        => sanitize($_GET['type']        ?? ''),
            'category_id' => (int)($_GET['category_id']   ?? 0) ?: null,
            'date_from'   => sanitize($_GET['date_from']   ?? ''),
            'date_to'     => sanitize($_GET['date_to']     ?? ''),
        ];
        $transactions = $this->txModel->allForUser($userId, array_filter($filters));

        $filename = 'transactions_' . date('Y-m-d') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');
        // BOM UTF-8 pour Excel
        fputs($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Date', 'Type', 'Catégorie', 'Description', 'Montant (MAD)'], ';');

        foreach ($transactions as $tx) {
            fputcsv($out, [
                $tx['date'],
                $tx['type'] === 'income' ? 'Revenu' : 'Dépense',
                $tx['category_name'] ?? 'Sans catégorie',
                $tx['description'] ?? '',
                number_format((float)$tx['amount'], 2, ',', ' '),
            ], ';');
        }
        fclose($out);
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['type']) || !in_array($data['type'], ['income','expense'])) {
            $errors[] = 'Le type de transaction est invalide.';
        }
        if (empty($data['amount']) || (float)$data['amount'] <= 0) {
            $errors[] = 'Le montant doit être supérieur à 0.';
        }
        if (empty($data['date'])) {
            $errors[] = 'La date est requise.';
        }
        return $errors;
    }
}
