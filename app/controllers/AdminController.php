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
        $userStats       = $this->userModel->stats();
        $budgetStats     = $this->budgetModel->globalStats();
        $users           = $this->userModel->all();
        $recentUsers     = array_slice($users, 0, 5);
        $deletionRequests = $this->userModel->usersWithDeletionRequest();

        view('admin.dashboard', compact('userStats','budgetStats','recentUsers','deletionRequests'));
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
        
        $user = $this->userModel->findById((int)$id);
        if ($user) {
            $newStatus = !$user['is_active'];
            $this->userModel->toggleActive((int)$id);
            
            // Si l'administrateur active le compte, envoyer un email de validation (§5.2 CdC)
            if ($newStatus) {
                $subject = "Validation de votre compte Stouchi";
                $body    = "Bonjour {$user['name']},\n\nVotre compte Stouchi a été validé et activé par l'administrateur.\nVous pouvez maintenant vous connecter en toute sécurité.\n\nBonne gestion de votre budget !\n\nL'équipe Stouchi";
                $headers = 'From: noreply@stouchi.local' . "\r\n" . 'X-Mailer: PHP/' . phpversion();
                @mail($user['email'], $subject, $body, $headers);
            }
        }
        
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

    /** Liste de tous les budgets partagés (§5.2 CdC) */
    public function budgets(): void
    {
        $sharedBudgets = $this->budgetModel->allShared();
        view('admin.budgets', compact('sharedBudgets'));
    }

    /** Approuver une demande de suppression de compte (§5.2 CdC) */
    public function approveDeletion(string $id): void
    {
        verifyCsrf();
        if ((int)$id === Auth::user()['id']) {
            Session::flash('error', 'Vous ne pouvez pas supprimer votre propre compte.');
            redirect('/admin/users');
        }
        $user = $this->userModel->findById((int)$id);
        if ($user) {
            // Notifier l'utilisateur par alerte (avant suppression)
            require_once ROOT_PATH . '/app/models/Alert.php';
            $alertModel = new Alert();
            $alertModel->create($user['id'], null, 'danger',
                'Votre demande de suppression de compte a été approuvée. Votre compte va être supprimé.');

            // Notifier par email
            $subject = 'Votre compte Stouchi a été supprimé';
            $body    = "Bonjour {$user['name']},\n\nVotre demande de suppression de compte a été approuvée.\nVotre compte et toutes vos données ont été supprimés.\n\nL'équipe Stouchi";
            @mail($user['email'], $subject, $body, 'From: noreply@stouchi.local');
            $this->userModel->delete((int)$id);
        }
        Session::flash('success', 'Compte supprimé suite à la demande de l\'utilisateur.');
        redirect('/admin/users');
    }

    /** Rejeter une demande de suppression de compte */
    public function rejectDeletion(string $id): void
    {
        verifyCsrf();
        $user = $this->userModel->findById((int)$id);
        if ($user) {
            // Notifier l'utilisateur via le système d'alertes
            require_once ROOT_PATH . '/app/models/Alert.php';
            $alertModel = new Alert();
            $alertModel->create($user['id'], null, 'info',
                'Votre demande de suppression de compte a été refusée. Votre compte est conservé.');
        }
        $this->userModel->cancelDeletion((int)$id);
        Session::flash('success', 'Demande de suppression refusée. Le compte est conservé.');
        redirect('/admin/users');
    }
}

