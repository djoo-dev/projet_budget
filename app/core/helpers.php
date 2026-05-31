<?php
// ============================================================
// Fonctions utilitaires globales
// ============================================================

/**
 * Redirige vers une URL relative à BASE_URL.
 */
function redirect(string $path): never
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

/**
 * Échappe une chaîne pour l'affichage HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Génère un champ CSRF caché.
 */
function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(Session::csrfToken()) . '">';
}

/**
 * Vérifie le token CSRF — die si invalide.
 */
function verifyCsrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!Session::verifyCsrf($token)) {
        http_response_code(403);
        die('Token CSRF invalide.');
    }
}

/**
 * Formate un montant en devise locale.
 */
function formatMoney(float $amount, string $currency = 'MAD'): string
{
    return number_format($amount, 2, ',', ' ') . ' ' . $currency;
}

/**
 * Formate une date en français.
 */
function formatDate(string $date, string $format = 'd/m/Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Retourne une classe CSS selon le pourcentage de consommation budgétaire.
 */
function budgetStatusClass(float $pct): string
{
    if ($pct >= 100) return 'danger';
    if ($pct >= 80)  return 'warning';
    return 'success';
}

/**
 * Retourne le label de statut budgétaire.
 */
function budgetStatusLabel(float $pct): string
{
    if ($pct >= 100) return 'Dépassé';
    if ($pct >= 80)  return 'Proche de la limite';
    return 'Maîtrisé';
}

/**
 * Génère une couleur aléatoire parmi la palette.
 */
function randomColor(): string
{
    $colors = ['#6C63FF','#00D4AA','#FF6B6B','#FFB347','#3FC6F1','#A78BFA','#F472B6','#34D399'];
    return $colors[array_rand($colors)];
}

/**
 * Charge et affiche une vue.
 */
function view(string $viewPath, array $data = []): void
{
    extract($data);
    $file = ROOT_PATH . '/app/views/' . str_replace('.', '/', $viewPath) . '.php';
    if (!file_exists($file)) {
        die("Vue introuvable: $file");
    }
    require $file;
}

/**
 * Retourne l'initiale(s) d'un nom pour l'avatar.
 */
function initials(string $name): string
{
    $parts = explode(' ', trim($name));
    $init  = strtoupper($parts[0][0] ?? '?');
    if (count($parts) > 1) {
        $init .= strtoupper($parts[count($parts) - 1][0]);
    }
    return $init;
}

/**
 * Sanitise une entrée utilisateur.
 */
function sanitize(mixed $value): string
{
    return trim(strip_tags((string)($value ?? '')));
}
