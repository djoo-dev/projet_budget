<?php
require_once ROOT_PATH . '/app/models/User.php';
require_once ROOT_PATH . '/app/models/Budget.php';
require_once ROOT_PATH . '/app/models/Transaction.php';

/**
 * Contrôleur d'Administration.
 */
class AdminController
{
    private User        $userModel;
    private Budget      $budgetModel;
    private Transaction $txModel;

    public function __construct()
    {
        Auth::requireAdmin();
        $this->userModel   = new User();
        $this->budgetModel = new Budget();
        $this->txModel     = new Transaction();
    }

    public function dashboard(): void
    {
        $userStats   = $this->userModel->stats();
        $budgetStats = $this->budgetModel->globalStats();
        $users       = $this->userModel->all();
        $recentUsers = array_slice($users, 0, 5);

        view('admin.dashboard', compact('userStats','budgetStats','recentUsers'));
    }

    public function users(): void
    {
        $users = $this->userModel->all();
        view('admin.users', compact('users'));
    }

    public function toggleUser(string $id): void
    {
        verifyCsrf();
        if ((int)$id === Auth::user()['id']) {
            Session::flash('error', 'Vous ne pouvez pas désactiver votre propre compte.');
            redirect('/admin/users');
        }
        $this->userModel->toggleActive((int)$id);
        Session::flash('success', 'Statut de l\'utilisateur mis à jour.');
        redirect('/admin/users');
    }

    public function changeRole(string $id): void
    {
        verifyCsrf();
        if ((int)$id === Auth::user()['id']) {
            Session::flash('error', 'Vous ne pouvez pas modifier votre propre rôle.');
            redirect('/admin/users');
        }
        $role = in_array($_POST['role'] ?? '', ['admin','user']) ? $_POST['role'] : 'user';
        $this->userModel->changeRole((int)$id, $role);
        Session::flash('success', 'Rôle mis à jour.');
        redirect('/admin/users');
    }

    public function deleteUser(string $id): void
    {
        verifyCsrf();
        if ((int)$id === Auth::user()['id']) {
            Session::flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            redirect('/admin/users');
        }
        $this->userModel->delete((int)$id);
        Session::flash('success', 'Utilisateur supprimé.');
        redirect('/admin/users');
    }
}
