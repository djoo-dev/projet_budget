<?php
/**
 * Modèle Transaction.
 */
class Transaction
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /**
     * Toutes les transactions visibles par l'utilisateur (les siennes + celles des budgets partagés).
     */
    public function allForUser(int $userId, array $filters = []): array
    {
        $sql = "SELECT t.*, c.name AS category_name, c.color AS category_color, c.icon AS category_icon,
                       b.name AS budget_name, u.name AS author_name
                FROM transactions t
                LEFT JOIN categories c ON t.category_id = c.id
                LEFT JOIN budgets    b ON t.budget_id   = b.id
                LEFT JOIN users      u ON t.user_id     = u.id
                WHERE (t.user_id = :uid
                       OR t.budget_id IN (SELECT budget_id FROM budget_members WHERE user_id = :uid2))";

        $params = [':uid' => $userId, ':uid2' => $userId];

        if (!empty($filters['type'])) {
            $sql .= ' AND t.type = :type';
            $params[':type'] = $filters['type'];
        }
        if (!empty($filters['category_id'])) {
            $sql .= ' AND t.category_id = :cat';
            $params[':cat'] = $filters['category_id'];
        }
        if (!empty($filters['budget_id'])) {
            $sql .= ' AND t.budget_id = :bid';
            $params[':bid'] = $filters['budget_id'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= ' AND t.date >= :dfrom';
            $params[':dfrom'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= ' AND t.date <= :dto';
            $params[':dto'] = $filters['date_to'];
        }
        if (!empty($filters['search'])) {
            $sql .= ' AND t.description LIKE :search';
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        $sql .= ' ORDER BY t.date DESC, t.created_at DESC';

        if (!empty($filters['limit'])) {
            $sql .= ' LIMIT ' . (int)$filters['limit'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Trouver par ID */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT t.*, c.name AS category_name, b.name AS budget_name
             FROM transactions t
             LEFT JOIN categories c ON t.category_id=c.id
             LEFT JOIN budgets    b ON t.budget_id=b.id
             WHERE t.id=? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Créer une transaction */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO transactions (user_id, budget_id, category_id, type, amount, date, description)
             VALUES (:uid, :bid, :cid, :type, :amount, :date, :desc)'
        );
        $stmt->execute([
            ':uid'    => $data['user_id'],
            ':bid'    => $data['budget_id']    ?: null,
            ':cid'    => $data['category_id']  ?: null,
            ':type'   => $data['type'],
            ':amount' => $data['amount'],
            ':date'   => $data['date'],
            ':desc'   => $data['description'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    /** Mettre à jour */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE transactions SET budget_id=:bid, category_id=:cid, type=:type,
             amount=:amount, date=:date, description=:desc WHERE id=:id'
        );
        return $stmt->execute([
            ':bid'    => $data['budget_id']   ?: null,
            ':cid'    => $data['category_id'] ?: null,
            ':type'   => $data['type'],
            ':amount' => $data['amount'],
            ':date'   => $data['date'],
            ':desc'   => $data['description'] ?? null,
            ':id'     => $id,
        ]);
    }

    /** Supprimer */
    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM transactions WHERE id=? AND user_id=?');
        return $stmt->execute([$id, $userId]);
    }

    /** Totaux revenus/dépenses pour un utilisateur sur une période */
    public function totals(int $userId, string $dateFrom = '', string $dateTo = ''): array
    {
        $sql = "SELECT
                    SUM(CASE WHEN type='income'  THEN amount ELSE 0 END) AS total_income,
                    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense
                FROM transactions
                WHERE (user_id = :uid
                       OR budget_id IN (SELECT budget_id FROM budget_members WHERE user_id = :uid2))";
        $params = [':uid' => $userId, ':uid2' => $userId];
        if ($dateFrom) { $sql .= ' AND date >= :df'; $params[':df'] = $dateFrom; }
        if ($dateTo)   { $sql .= ' AND date <= :dt'; $params[':dt'] = $dateTo;   }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return [
            'income'  => (float)($row['total_income']  ?? 0),
            'expense' => (float)($row['total_expense'] ?? 0),
        ];
    }

    /** Dépenses par catégorie (pour camembert) */
    public function expensesByCategory(int $userId, string $dateFrom = '', string $dateTo = ''): array
    {
        $sql = "SELECT c.name, c.color, SUM(t.amount) AS total
                FROM transactions t
                JOIN categories c ON t.category_id=c.id
                WHERE t.type='expense'
                AND (t.user_id = :uid
                     OR t.budget_id IN (SELECT budget_id FROM budget_members WHERE user_id = :uid2))";
        $params = [':uid' => $userId, ':uid2' => $userId];
        if ($dateFrom) { $sql .= ' AND t.date >= :df'; $params[':df'] = $dateFrom; }
        if ($dateTo)   { $sql .= ' AND t.date <= :dt'; $params[':dt'] = $dateTo;   }
        $sql .= ' GROUP BY c.id ORDER BY total DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Évolution mensuelle sur les 6 derniers mois */
    public function monthlyTrend(int $userId, int $months = 6): array
    {
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(date, '%Y-%m') AS month,
                    SUM(CASE WHEN type='income'  THEN amount ELSE 0 END) AS income,
                    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expense
             FROM transactions
             WHERE (user_id = ? OR budget_id IN (SELECT budget_id FROM budget_members WHERE user_id = ?))
             AND date >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY month
             ORDER BY month ASC"
        );
        $stmt->execute([$userId, $userId, $months]);
        return $stmt->fetchAll();
    }

    /** Total dépensé dans un budget */
    public function totalForBudget(int $budgetId): float
    {
        $stmt = $this->db->prepare(
            "SELECT SUM(amount) AS total FROM transactions WHERE budget_id=? AND type='expense'"
        );
        $stmt->execute([$budgetId]);
        return (float)($stmt->fetchColumn() ?? 0);
    }

    /** Total dépensé par catégorie dans un budget */
    public function totalByCategory(int $budgetId): array
    {
        $stmt = $this->db->prepare(
            "SELECT category_id, SUM(amount) AS total FROM transactions
             WHERE budget_id=? AND type='expense' GROUP BY category_id"
        );
        $stmt->execute([$budgetId]);
        return $stmt->fetchAll();
    }
}
