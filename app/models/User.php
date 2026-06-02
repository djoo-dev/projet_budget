<?php
/**
 * Modèle Utilisateur.
 */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /** Trouver un utilisateur par email */
    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    /** Trouver un utilisateur par ID */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Créer un nouvel utilisateur */
    public function create(string $name, string $email, string $password): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_BCRYPT, ['cost' => 12])]);
        return (int)$this->db->lastInsertId();
    }

    /** Mettre à jour le profil */
    public function updateProfile(int $id, string $name, string $email, ?string $avatar = null): bool
    {
        if ($avatar) {
            $stmt = $this->db->prepare('UPDATE users SET name=?, email=?, avatar=? WHERE id=?');
            return $stmt->execute([$name, $email, $avatar, $id]);
        }
        $stmt = $this->db->prepare('UPDATE users SET name=?, email=? WHERE id=?');
        return $stmt->execute([$name, $email, $id]);
    }

    /** Changer le mot de passe */
    public function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $this->db->prepare('UPDATE users SET password=? WHERE id=?');
        return $stmt->execute([$hash, $id]);
    }

    /** Lister tous les utilisateurs (admin) */
    public function all(): array
    {
        return $this->db->query(
            'SELECT id, name, email, role, is_active, avatar, created_at FROM users ORDER BY created_at DESC'
        )->fetchAll();
    }

    /** Basculer l'état actif/inactif */
    public function toggleActive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET is_active = NOT is_active WHERE id=?');
        return $stmt->execute([$id]);
    }

    /** Changer le rôle */
    public function changeRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare("UPDATE users SET role=? WHERE id=?");
        return $stmt->execute([$role, $id]);
    }

    /** Supprimer */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id=?');
        return $stmt->execute([$id]);
    }

    /** Demander la suppression du compte (workflow CdC §5.2) */
    public function requestDeletion(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET deletion_requested=1 WHERE id=?');
        return $stmt->execute([$id]);
    }

    /** Annuler la demande de suppression */
    public function cancelDeletion(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET deletion_requested=0 WHERE id=?');
        return $stmt->execute([$id]);
    }

    /** Utilisateurs ayant demandé la suppression (admin) */
    public function usersWithDeletionRequest(): array
    {
        return $this->db->query(
            'SELECT id, name, email, role, created_at FROM users WHERE deletion_requested=1 ORDER BY name ASC'
        )->fetchAll();
    }

    /** Tous les administrateurs du système */
    public function allAdmins(): array
    {
        return $this->db->query(
            "SELECT id, name, email FROM users WHERE role='admin' AND is_active=1"
        )->fetchAll();
    }

    /** Statistiques globales pour admin */
    public function stats(): array
    {
        $row = $this->db->query('SELECT COUNT(*) AS total, SUM(role="admin") AS admins, SUM(is_active=1) AS actifs FROM users')->fetch();
        return $row;
    }

    /** Vérifier si l'email est déjà pris */
    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email=? AND id != ? LIMIT 1');
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT 1 FROM users WHERE email=? LIMIT 1');
            $stmt->execute([$email]);
        }
        return (bool)$stmt->fetch();
    }
}
