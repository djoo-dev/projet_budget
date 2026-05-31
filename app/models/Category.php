<?php
/**
 * Modèle Catégorie.
 */
class Category
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /** Toutes les catégories accessibles par l'utilisateur (défaut + perso) */
    public function allForUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM categories WHERE user_id IS NULL OR user_id = ? ORDER BY type, name'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Catégories par type */
    public function byTypeForUser(int $userId, string $type): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories
             WHERE (user_id IS NULL OR user_id = ?)
             AND (type = ? OR type = 'both')
             ORDER BY name"
        );
        $stmt->execute([$userId, $type]);
        return $stmt->fetchAll();
    }

    /** Trouver par ID */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id=? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Créer une catégorie personnalisée */
    public function create(int $userId, string $name, string $icon, string $color, string $type): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (user_id, name, icon, color, type) VALUES (?,?,?,?,?)'
        );
        $stmt->execute([$userId, $name, $icon, $color, $type]);
        return (int)$this->db->lastInsertId();
    }

    /** Mettre à jour */
    public function update(int $id, string $name, string $icon, string $color, string $type): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE categories SET name=?, icon=?, color=?, type=? WHERE id=? AND user_id IS NOT NULL'
        );
        return $stmt->execute([$name, $icon, $color, $type, $id]);
    }

    /** Supprimer (seulement les persos) */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id=? AND user_id=?');
        return $stmt->execute([$id, $userId]);
    }
}
