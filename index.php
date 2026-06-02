<?php
// ============================================================
// Front Controller — Point d'entrée unique
// ============================================================

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/core/Session.php';
require_once __DIR__ . '/app/core/Router.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/helpers.php';

// Démarrage session
Session::start();

// Routeur
$router = new Router();

// ---- Routes publiques ----
$router->get('/',               'AuthController', 'redirectIfLoggedIn');
$router->get('/login',          'AuthController', 'showLogin');
$router->post('/login',         'AuthController', 'login');
$router->get('/register',       'AuthController', 'showRegister');
$router->post('/register',      'AuthController', 'register');
$router->get('/logout',         'AuthController', 'logout');

// ---- Routes protégées — Dashboard ----
$router->get('/dashboard',                  'DashboardController', 'index');
$router->get('/dashboard/chart-data',       'DashboardController', 'chartData');

// ---- Routes — Transactions ----
$router->get('/transactions',               'TransactionController', 'index');
$router->get('/transactions/create',        'TransactionController', 'create');
$router->post('/transactions/store',        'TransactionController', 'store');
$router->get('/transactions/edit/{id}',     'TransactionController', 'edit');
$router->post('/transactions/update/{id}',  'TransactionController', 'update');
$router->post('/transactions/delete/{id}',  'TransactionController', 'delete');

// ---- Routes — Budgets ----
$router->get('/budgets',                    'BudgetController', 'index');
$router->get('/budgets/create',             'BudgetController', 'create');
$router->post('/budgets/store',             'BudgetController', 'store');
$router->get('/budgets/{id}',               'BudgetController', 'show');
$router->get('/budgets/edit/{id}',          'BudgetController', 'edit');
$router->post('/budgets/update/{id}',       'BudgetController', 'update');
$router->post('/budgets/delete/{id}',       'BudgetController', 'delete');
$router->post('/budgets/{id}/invite',       'BudgetController', 'invite');
$router->post('/budgets/{id}/remove-member','BudgetController', 'removeMember');

// ---- Routes — Catégories ----
$router->get('/categories',                 'CategoryController', 'index');
$router->post('/categories/store',          'CategoryController', 'store');
$router->post('/categories/update/{id}',    'CategoryController', 'update');
$router->post('/categories/delete/{id}',    'CategoryController', 'delete');

// ---- Routes — Profil ----
$router->get('/profile',                    'UserController', 'profile');
$router->post('/profile/update',            'UserController', 'updateProfile');
$router->post('/profile/password',          'UserController', 'changePassword');
$router->post('/profile/request-deletion',  'UserController', 'requestDeletion');
$router->post('/profile/cancel-deletion',   'UserController', 'cancelDeletion');

// ---- Routes — Admin ----
$router->get('/admin',                      'AdminController', 'dashboard');
$router->get('/admin/users',                'AdminController', 'users');
$router->get('/admin/budgets',              'AdminController', 'budgets');
$router->post('/admin/users/toggle/{id}',   'AdminController', 'toggleUser');
$router->post('/admin/users/role/{id}',     'AdminController', 'changeRole');
$router->post('/admin/users/delete/{id}',   'AdminController', 'deleteUser');
$router->post('/admin/users/approve-deletion/{id}', 'AdminController', 'approveDeletion');
$router->post('/admin/users/reject-deletion/{id}',  'AdminController', 'rejectDeletion');

// ---- Transactions — Export CSV ----
$router->get('/transactions/export',         'TransactionController', 'exportCsv');
$router->get('/alerts/unread',              'AlertController', 'unread');
$router->post('/alerts/read/{id}',          'AlertController', 'markRead');
$router->post('/alerts/read-all',           'AlertController', 'markAllRead');

$router->dispatch();
