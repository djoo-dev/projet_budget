<?php
/**
 * Modèle Budget.
 */
class Budget
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /** Budgets accessibles par l'utilisateur (propriétaire ou membre) */
    public function allForUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM budget_members WHERE budget_id=b.id) AS member_count
             FROM budgets b
             JOIN users u ON b.owner_id = u.id
             WHERE b.owner_id = :uid
                OR b.id IN (SELECT budget_id FROM budget_members WHERE user_id = :uid2)
             ORDER BY b.created_at DESC"
        );
        $stmt->execute([':uid' => $userId, ':uid2' => $userId]);
        return $stmt->fetchAll();
    }

    /** Trouver par ID */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT b.*, u.name AS owner_name FROM budgets b JOIN users u ON b.owner_id=u.id WHERE b.id=? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Créer un budget et ajouter le propriétaire comme membre */
    public function create(int $ownerId, array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO budgets (owner_id, name, description, period, start_date, end_date, total_limit, is_shared)
             VALUES (:oid, :name, :desc, :period, :sd, :ed, :limit, :shared)'
        );
        $stmt->execute([
            ':oid'    => $ownerId,
            ':name'   => $data['name'],
            ':desc'   => $data['description'] ?? null,
            ':period' => $data['period'],
            ':sd'     => $data['start_date'],
            ':ed'     => $data['end_date'] ?: null,
            ':limit'  => $data['total_limit'],
            ':shared' => $data['is_shared'] ? 1 : 0,
        ]);
        $budgetId = (int)$this->db->lastInsertId();

        // Ajouter le propriétaire comme membre
        $this->db->prepare(
            'INSERT INTO budget_members (budget_id, user_id, role) VALUES (?,?,?)'
        )->execute([$budgetId, $ownerId, 'owner']);

        return $budgetId;
    }

    /** Mettre à jour */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE budgets SET name=:name, description=:desc, period=:period,
             start_date=:sd, end_date=:ed, total_limit=:limit, is_shared=:shared
             WHERE id=:id'
        );
        return $stmt->execute([
            ':name'   => $data['name'],
            ':desc'   => $data['description'] ?? null,
            ':period' => $data['period'],
            ':sd'     => $data['start_date'],
            ':ed'     => $data['end_date'] ?: null,
            ':limit'  => $data['total_limit'],
            ':shared' => $data['is_shared'] ? 1 : 0,
            ':id'     => $id,
        ]);
    }

    /** Supprimer */
    public function delete(int $id, int $ownerId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM budgets WHERE id=? AND owner_id=?');
        return $stmt->execute([$id, $ownerId]);
    }

    /** Membres d'un budget */
    public function members(int $budgetId): array
    {
        $stmt = $this->db->prepare(
            'SELECT bm.*, u.name, u.email, u.avatar FROM budget_members bm
             JOIN users u ON bm.user_id=u.id WHERE bm.budget_id=? ORDER BY bm.role DESC, bm.joined_at ASC'
        );
        $stmt->execute([$budgetId]);
        return $stmt->fetchAll();
    }

    /** Ajouter un membre */
    public function addMember(int $budgetId, int $userId): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO budget_members (budget_id, user_id, role) VALUES (?,?,?)'
            );
            return $stmt->execute([$budgetId, $userId, 'member']);
        } catch (PDOException) {
            return false; // Doublon
        }
    }

    /** Supprimer un membre */
    public function removeMember(int $budgetId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM budget_members WHERE budget_id=? AND user_id=? AND role='member'"
        );
        return $stmt->execute([$budgetId, $userId]);
    }

    /** Vérifier si l'utilisateur est membre */
    public function isMember(int $budgetId, int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM budget_members WHERE budget_id=? AND user_id=? LIMIT 1');
        $stmt->execute([$budgetId, $userId]);
        return (bool)$stmt->fetch();
    }

    /** Plafonds par catégorie */
    public function categoryLimits(int $budgetId): array
    {
        $stmt = $this->db->prepare(
            'SELECT bcl.*, c.name, c.color, c.icon FROM budget_category_limits bcl
             JOIN categories c ON bcl.category_id=c.id WHERE bcl.budget_id=?'
        );
        $stmt->execute([$budgetId]);
        return $stmt->fetchAll();
    }

    /** Sauvegarder plafonds par catégorie */
    public function saveCategoryLimits(int $budgetId, array $limits): void
    {
        $this->db->prepare('DELETE FROM budget_category_limits WHERE budget_id=?')->execute([$budgetId]);
        $stmt = $this->db->prepare(
            'INSERT INTO budget_category_limits (budget_id, category_id, limit_amount) VALUES (?,?,?)'
        );
        foreach ($limits as $catId => $amount) {
            if ($amount > 0) {
                $stmt->execute([$budgetId, $catId, $amount]);
            }
        }
    }

    /** Statistiques globales (admin) */
    public function globalStats(): array
    {
        return $this->db->query(
            'SELECT COUNT(*) AS total, SUM(is_shared=1) AS shared, SUM(is_shared=0) AS personal FROM budgets'
        )->fetch();
    }

    /** Tous les budgets partagés du système (admin) */
    public function allShared(): array
    {
        return $this->db->query(
            "SELECT b.*, u.name AS owner_name,
                    (SELECT COUNT(*) FROM budget_members WHERE budget_id=b.id) AS member_count,
                    (SELECT COALESCE(SUM(t.amount),0) FROM transactions t WHERE t.budget_id=b.id AND t.type='expense') AS total_spent
             FROM budgets b
             JOIN users u ON b.owner_id=u.id
             WHERE b.is_shared=1
             ORDER BY b.created_at DESC"
        )->fetchAll();
    }
}

