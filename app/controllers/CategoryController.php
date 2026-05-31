<?php
require_once ROOT_PATH . '/app/models/Category.php';

/**
 * Contrôleur des Catégories.
 */
class CategoryController
{
    private Category $catModel;

    public function __construct()
    {
        Auth::require();
        $this->catModel = new Category();
    }

    public function index(): void
    {
        $userId     = Auth::user()['id'];
        $categories = $this->catModel->allForUser($userId);
        view('categories.index', compact('categories'));
    }

    public function store(): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $name   = sanitize($_POST['name']  ?? '');
        $icon   = sanitize($_POST['icon']  ?? 'tag');
        $color  = sanitize($_POST['color'] ?? '#6C63FF');
        $type   = sanitize($_POST['type']  ?? 'expense');

        if (empty($name)) {
            Session::flash('error', 'Le nom de la catégorie est requis.');
            redirect('/categories');
        }

        $this->catModel->create($userId, $name, $icon, $color, $type);
        Session::flash('success', 'Catégorie créée avec succès.');
        redirect('/categories');
    }

    public function update(string $id): void
    {
        verifyCsrf();
        $name  = sanitize($_POST['name']  ?? '');
        $icon  = sanitize($_POST['icon']  ?? 'tag');
        $color = sanitize($_POST['color'] ?? '#6C63FF');
        $type  = sanitize($_POST['type']  ?? 'expense');

        if (empty($name)) {
            Session::flash('error', 'Le nom est requis.');
            redirect('/categories');
        }

        $this->catModel->update((int)$id, $name, $icon, $color, $type);
        Session::flash('success', 'Catégorie mise à jour.');
        redirect('/categories');
    }

    public function delete(string $id): void
    {
        verifyCsrf();
        $userId = Auth::user()['id'];
        $cat    = $this->catModel->findById((int)$id);

        if (!$cat || $cat['user_id'] === null) {
            Session::flash('error', 'Impossible de supprimer une catégorie par défaut.');
            redirect('/categories');
        }

        $this->catModel->delete((int)$id, $userId);
        Session::flash('success', 'Catégorie supprimée.');
        redirect('/categories');
    }
}
