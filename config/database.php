<?php
// ============================================================
// Connexion à la Base de Données MySQL (PDO)
// ============================================================

define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'budget_app');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Retourne une instance PDO singleton.
 */
function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            // Auto-migration pour le workflow de suppression (§5.2 CdC)
            try {
                $q = $pdo->query("SHOW COLUMNS FROM users LIKE 'deletion_requested'");
                if (!$q->fetch()) {
                    $pdo->exec("ALTER TABLE users ADD COLUMN deletion_requested TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Workflow §5.2 CdC'");
                }
            } catch (PDOException $e) {
                // Silencieusement ignoré si la table users n'existe pas encore lors de l'initialisation
            }
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Connexion à la base de données impossible: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}
