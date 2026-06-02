<?php
require_once ROOT_PATH . '/app/models/Budget.php';
require_once ROOT_PATH . '/app/models/Transaction.php';
require_once ROOT_PATH . '/app/models/Category.php';
require_once ROOT_PATH . '/app/models/User.php';

/**
 * Contrôleur des Budgets.
 */
class BudgetController
{
    private Budget      $budgetModel;
    private Transaction $txModel;
    private Category    $catModel;
    private User        $userModel;

    public function __construct()
    {
        Auth::require();
        $this->budgetModel = new Budget();
        $this->txModel     = new Transaction();
        $this->catModel    = new Category();
        $this->userModel   = new User();
    }

    public function index(): void
    {
        $userId  = Auth::user()['id'];
        $budgets = $this->budgetModel->allForUser($userId);

        foreach ($budgets as &$b) {
            $spent       = $this->txModel->totalForBudget($b['id']);
            $b['spent']  = $spent;
            $b['percent']= $b['total_limit'] > 0 ? min(100, round(($spent / $b['total_limit']) * 100, 1)) : 0;
            $b['status'] = budgetStatusClass($b['percent']);
            $b['label']  = budgetStatusLabel($b['percent']);
        }
        unset($b);

        view('budgets.index', compact('budgets'));
    }

    public function create(): void
    {
        $categories = $this->catModel->allForUser(Auth::user()['id']);
        view('budgets.create', compact('categories'));
    }

    public function store(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $errors = $this->validate($_POST);

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', $_POST);
            redirect('/budgets/create');
        }

        $budgetId = $this->budgetModel->create($userId, [
            'name'        => sanitize($_POST['name']),
            'description' => sanitize($_POST['description'] ?? ''),
            'period'      => sanitize($_POST['period']),
            'start_date'  => sanitize($_POST['start_date']),
            'end_date'    => sanitize($_POST['end_date']   ?? ''),
            'total_limit' => (float)($_POST['total_limit'] ?? 0),
            'is_shared'   => isset($_POST['is_shared']),
        ]);

        // Sauvegarder les plafonds par catégorie
        if (!empty($_POST['cat_limits']) && is_array($_POST['cat_limits'])) {
            $limits = array_map('floatval', $_POST['cat_limits']);
            $this->budgetModel->saveCategoryLimits($budgetId, $limits);
        }

        Session::flash('success', 'Budget créé avec succès !');
        redirect('/budgets/' . $budgetId);
    }

    public function show(string $id): void
    {
        $userId = Auth::user()['id'];
        $budget = $this->budgetModel->findById((int)$id);

        if (!$budget || !$this->budgetModel->isMember((int)$id, $userId)) {
            Session::flash('error', 'Budget introuvable ou accès refusé.');
            redirect('/budgets');
        }

        $members      = $this->budgetModel->members((int)$id);
        $catLimits    = $this->budgetModel->categoryLimits((int)$id);
        $transactions = $this->txModel->allForUser($userId, ['budget_id' => (int)$id]);
        $catSpending  = $this->txModel->totalByCategory((int)$id);

        $spent   = $this->txModel->totalForBudget((int)$id);
        $percent = $budget['total_limit'] > 0 ? min(100, round(($spent / $budget['total_limit']) * 100, 1)) : 0;

        // Indexer les dépenses par catégorie
        $spentByCat = [];
        foreach ($catSpending as $row) {
            $spentByCat[$row['category_id']] = (float)$row['total'];
        }

        view('budgets.show', compact(
            'budget','members','catLimits','transactions','spent','percent','spentByCat'
        ));
    }

    public function edit(string $id): void
    {
        $userId = Auth::user()['id'];
        $budget = $this->budgetModel->findById((int)$id);

        if (!$budget || $budget['owner_id'] != $userId) {
            Session::flash('error', 'Accès refusé.');
            redirect('/budgets');
        }

        $categories = $this->catModel->allForUser($userId);
        $catLimits  = $this->budgetModel->categoryLimits((int)$id);
        $limitsMap  = array_column($catLimits, 'limit_amount', 'category_id');

        view('budgets.edit', compact('budget','categories','limitsMap'));
    }

    public function update(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $budget = $this->budgetModel->findById((int)$id);

        if (!$budget || $budget['owner_id'] != $userId) redirect('/budgets');

        $errors = $this->validate($_POST);
        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/budgets/edit/' . $id);
        }

        $this->budgetModel->update((int)$id, [
            'name'        => sanitize($_POST['name']),
            'description' => sanitize($_POST['description'] ?? ''),
            'period'      => sanitize($_POST['period']),
            'start_date'  => sanitize($_POST['start_date']),
            'end_date'    => sanitize($_POST['end_date']   ?? ''),
            'total_limit' => (float)($_POST['total_limit'] ?? 0),
            'is_shared'   => isset($_POST['is_shared']),
        ]);

        if (!empty($_POST['cat_limits']) && is_array($_POST['cat_limits'])) {
            $limits = array_map('floatval', $_POST['cat_limits']);
            $this->budgetModel->saveCategoryLimits((int)$id, $limits);
        }

        Session::flash('success', 'Budget mis à jour.');
        redirect('/budgets/' . $id);
    }

    public function delete(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $this->budgetModel->delete((int)$id, $userId);
        Session::flash('success', 'Budget supprimé.');
        redirect('/budgets');
    }

    public function invite(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $budget = $this->budgetModel->findById((int)$id);

        if (!$budget || $budget['owner_id'] != $userId) redirect('/budgets');

        $email   = sanitize($_POST['email'] ?? '');
        $invitee = $this->userModel->findByEmail($email);

        if (!$invitee) {
            Session::flash('error', "Aucun utilisateur trouvé avec l'email : $email");
        } elseif ($invitee['id'] == $userId) {
            Session::flash('error', 'Vous êtes déjà propriétaire de ce budget.');
        } else {
            $this->budgetModel->addMember((int)$id, $invitee['id']);
            
            // Créer une notification pour l'utilisateur invité
            require_once ROOT_PATH . '/app/models/Alert.php';
            $alertModel = new Alert();
            $alertModel->create(
                $invitee['id'],
                (int)$id,
                'info',
                "Vous avez été ajouté au budget partagé \"{$budget['name']}\" par " . Auth::user()['name'] . "."
            );

            Session::flash('success', $invitee['name'] . ' a été ajouté au budget.');
        }

        redirect('/budgets/' . $id);
    }

    public function removeMember(string $id): void
    {
        verifyCsrf();
        $userId   = Auth::user()['id'];
        $budget   = $this->budgetModel->findById((int)$id);
        $memberId = (int)($_POST['member_id'] ?? 0);

        if (!$budget || $budget['owner_id'] != $userId) redirect('/budgets');

        $this->budgetModel->removeMember((int)$id, $memberId);
        Session::flash('success', 'Membre retiré du budget.');
        redirect('/budgets/' . $id);
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['name']))       $errors[] = 'Le nom du budget est requis.';
        if (empty($data['period']))     $errors[] = 'La période est requise.';
        if (empty($data['start_date'])) $errors[] = 'La date de début est requise.';
        if (empty($data['total_limit']) || (float)$data['total_limit'] <= 0)
            $errors[] = 'Le plafond budgétaire doit être supérieur à 0.';
        return $errors;
    }
}
