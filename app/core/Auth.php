<?php
/**
 * Authentification — vérifie si un utilisateur est connecté.
 */
class Auth
{
    /** Retourne l'utilisateur connecté ou null */
    public static function user(): ?array
    {
        return Session::get('user');
    }

    /** Retourne true si l'utilisateur est connecté */
    public static function check(): bool
    {
        return Session::has('user');
    }

    /** Retourne true si l'utilisateur est admin */
    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user && $user['role'] === 'admin';
    }

    /** Redirige vers /login si non connecté */
    public static function require(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Vous devez être connecté pour accéder à cette page.');
            redirect('/login');
        }
    }

    /** Redirige vers /dashboard si non admin */
    public static function requireAdmin(): void
    {
        self::require();
        if (!self::isAdmin()) {
            Session::flash('error', 'Accès réservé aux administrateurs.');
            redirect('/dashboard');
        }
    }

    /** Connecte l'utilisateur (stocke en session) */
    public static function login(array $user): void
    {
        Session::set('user', [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'avatar' => $user['avatar'],
        ]);
    }

    /** Déconnecte l'utilisateur */
    public static function logout(): void
    {
        Session::destroy();
    }
}
