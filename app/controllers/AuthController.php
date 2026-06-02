<?php
require_once ROOT_PATH . '/app/models/User.php';

/**
 * Contrôleur d'authentification.
 */
class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /** Redirige vers dashboard si déjà connecté, sinon login */
    public function redirectIfLoggedIn(): void
    {
        if (Auth::check()) {
            redirect('/dashboard');
        }
        redirect('/login');
    }

    /** Affiche la page de connexion */
    public function showLogin(): void
    {
        if (Auth::check()) redirect('/dashboard');
        view('auth.login');
    }

    /** Traite le formulaire de connexion */
    public function login(): void
    {
        verifyCsrf();
        $email    = sanitize($_POST['email']    ?? '');
        $password = sanitize($_POST['password'] ?? '');
        $errors   = [];

        if (empty($email))    $errors[] = 'L\'adresse email est requise.';
        if (empty($password)) $errors[] = 'Le mot de passe est requis.';

        if (empty($errors)) {
            $user = $this->userModel->findByEmail($email);
            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Email ou mot de passe incorrect.';
            } elseif (!$user['is_active']) {
                $errors[] = 'Votre compte a été désactivé. Contactez l\'administrateur.';
            }
        }

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', ['email' => $email]);
            redirect('/login');
        }

        Auth::login($user);
        Session::flash('success', 'Bienvenue, ' . $user['name'] . ' !');
        redirect('/dashboard');
    }

    /** Affiche le formulaire d'inscription */
    public function showRegister(): void
    {
        if (Auth::check()) redirect('/dashboard');
        view('auth.register');
    }

    /** Traite le formulaire d'inscription */
    public function register(): void
    {
        verifyCsrf();
        $name     = sanitize($_POST['name']             ?? '');
        $email    = sanitize($_POST['email']            ?? '');
        $password = $_POST['password']                  ?? '';
        $confirm  = $_POST['password_confirmation']     ?? '';
        $errors   = [];

        if (empty($name))             $errors[] = 'Le nom est requis.';
        if (empty($email))            $errors[] = 'L\'email est requis.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
        if (strlen($password) < 8)    $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        if ($password !== $confirm)   $errors[] = 'Les mots de passe ne correspondent pas.';

        if (empty($errors) && $this->userModel->emailExists($email)) {
            $errors[] = 'Cet email est déjà utilisé.';
        }

        if (!empty($errors)) {
            Session::flash('errors', $errors);
            Session::flash('old', ['name' => $name, 'email' => $email]);
            redirect('/register');
        }

        $id   = $this->userModel->create($name, $email, $password);
        $user = $this->userModel->findById($id);

        // Envoi d'un email de bienvenue (§5.2 CdC)
        $subject = 'Bienvenue sur Stouchi !';
        $body    = "Bonjour $name,\n\nVotre compte Stouchi a été créé avec succès.\nEmail : $email\n\nBonne gestion de votre budget !\n\nL'équipe Stouchi";
        $headers = 'From: noreply@stouchi.local' . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        @mail($email, $subject, $body, $headers); // @ : silencieux en développement local

        Auth::login($user);
        Session::flash('success', 'Compte créé avec succès ! Bienvenue, ' . $name . ' !');
        redirect('/dashboard');
    }

    /** Déconnexion */
    public function logout(): void
    {
        Auth::logout();
        redirect('/login');
    }
}
