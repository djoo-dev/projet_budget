<?php
// ============================================================
// Configuration Générale de l'Application
// ============================================================

define('APP_NAME',    'BudgetWise');
define('APP_VERSION', '1.0.0');
define('BASE_URL',    'http://localhost/projet_sem2');
define('ROOT_PATH',   dirname(__DIR__));

// Durée de session (en secondes) — 2 heures
define('SESSION_LIFETIME', 7200);

// Timezone
date_default_timezone_set('Africa/Casablanca');

// Affichage des erreurs (mettre à false en production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
