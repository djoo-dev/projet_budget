<?php
require_once ROOT_PATH . '/app/models/User.php';

/**
 * Contrôleur du Profil Utilisateur.
 */
class UserController
{
    private User $userModel;

    public function __construct()
    {
        Auth::require();
        $this->userModel = new User();
    }

    public function profile(): void
    {
        $user = $this->userModel->findById(Auth::user()['id']);
        view('profile.index', compact('user'));
    }

    public function updateProfile(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $name   = sanitize($_POST['name']  ?? '');
        $email  = sanitize($_POST['email'] ?? '');
        $errors = [];

        if (empty($name))  $errors[] = 'Le nom est requis.';
        if (empty($email)) $errors[] = 'L\'email est requis.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if ($this->userModel->emailExists($email, $userId)) $errors[] = 'Cet email est déjà utilisé.';

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/profile');
        }

        // Gestion de l'avatar
        $avatar = null;
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $avatar = $this->uploadAvatar($_FILES['avatar']);
            if (!$avatar) {
                Session::flash('error', 'Format d\'avatar invalide. Utilisez JPG, PNG ou GIF.');
                redirect('/profile');
            }
        }

        $this->userModel->updateProfile($userId, $name, $email, $avatar);

        // Mettre à jour la session
        $updated = $this->userModel->findById($userId);
        Auth::login($updated);

        Session::flash('success', 'Profil mis à jour avec succès.');
        redirect('/profile');
    }

    public function changePassword(): void
    {
        verifyCsrf();
        $userId  = Auth::user()['id'];
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $errors  = [];

        $user = $this->userModel->findById($userId);
        if (!password_verify($current, $user['password'])) {
            $errors[] = 'Le mot de passe actuel est incorrect.';
        }
        if (strlen($new) < 8) $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        if ($new !== $confirm) $errors[] = 'Les mots de passe ne correspondent pas.';

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            redirect('/profile');
        }

        $this->userModel->updatePassword($userId, $new);
        Session::flash('success', 'Mot de passe modifié avec succès.');
        redirect('/profile');
    }

    /** Demander la suppression du compte (§5.2 CdC) */
    public function requestDeletion(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $this->userModel->requestDeletion($userId);

        // Notifier TOUS les admins via le système d'alertes
        require_once ROOT_PATH . '/app/models/Alert.php';
        $alertModel = new Alert();
        $userName   = Auth::user()['name'];
        $admins     = $this->userModel->allAdmins();
        foreach ($admins as $admin) {
            $alertModel->create(
                $admin['id'], null, 'warning',
                "Demande de suppression de compte reçue de : $userName"
            );
        }

        Session::flash('success', 'Votre demande de suppression de compte a été envoyée. Un administrateur traitera votre demande.');
        redirect('/profile');
    }

    /** Annuler la demande de suppression */
    public function cancelDeletion(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $this->userModel->cancelDeletion($userId);

        // Informer les admins de l'annulation
        require_once ROOT_PATH . '/app/models/Alert.php';
        $alertModel = new Alert();
        $userName   = Auth::user()['name'];
        $admins     = $this->userModel->allAdmins();
        foreach ($admins as $admin) {
            $alertModel->create(
                $admin['id'], null, 'info',
                "$userName a annulé sa demande de suppression de compte."
            );
        }

        Session::flash('success', 'Votre demande de suppression a été annulée.');
        redirect('/profile');
    }

    private function uploadAvatar(array $file): ?string
    {
        $allowed   = ['image/jpeg','image/png','image/gif','image/webp'];
        $maxSize   = 2 * 1024 * 1024; // 2 Mo
        $uploadDir = ROOT_PATH . '/public/images/avatars/';

        if (!in_array($file['type'], $allowed)) return null;
        if ($file['size'] > $maxSize)           return null;

        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('avatar_', true) . '.' . $ext;
        $dest     = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) return null;
        return 'images/avatars/' . $filename;
    }
}
