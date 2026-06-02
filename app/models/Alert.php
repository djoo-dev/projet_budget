<?php
/**
 * Modèle Alert — Gestion des alertes budgétaires.
 */
class Alert
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    /** Alertes non lues d'un utilisateur */
    public function unread(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, b.name AS budget_name FROM alerts a
             LEFT JOIN budgets b ON a.budget_id=b.id
             WHERE a.user_id=? AND a.is_read=0 ORDER BY a.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Toutes les alertes d'un utilisateur */
    public function allForUser(int $userId, int $limit = 20): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, b.name AS budget_name FROM alerts a
             LEFT JOIN budgets b ON a.budget_id=b.id
             WHERE a.user_id=:user_id ORDER BY a.created_at DESC LIMIT :limit'
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Compter non lues */
    public function countUnread(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM alerts WHERE user_id=? AND is_read=0');
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    /** Créer une alerte */
    public function create(int $userId, ?int $budgetId, string $type, string $message): void
    {
        // Éviter les doublons uniquement pour les alertes de budget (budgetId non nul) dans les 24h
        if ($budgetId !== null) {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM alerts WHERE user_id=? AND budget_id=? AND message=? AND created_at >= NOW() - INTERVAL 1 DAY LIMIT 1'
            );
            $stmt->execute([$userId, $budgetId, $message]);
            if ($stmt->fetch()) return;
        }

        $this->db->prepare(
            'INSERT INTO alerts (user_id, budget_id, type, message) VALUES (?,?,?,?)'
        )->execute([$userId, $budgetId, $type, $message]);
    }

    /** Marquer une alerte comme lue */
    public function markRead(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('UPDATE alerts SET is_read=1 WHERE id=? AND user_id=?');
        return $stmt->execute([$id, $userId]);
    }

    /** Marquer toutes comme lues */
    public function markAllRead(int $userId): bool
    {
        $stmt = $this->db->prepare('UPDATE alerts SET is_read=1 WHERE user_id=?');
        return $stmt->execute([$userId]);
    }

    /**
     * Vérifier et créer les alertes pour tous les budgets d'un utilisateur.
     * Appelé après chaque transaction.
     */
    public function checkBudgetAlerts(int $userId, Budget $budgetModel, Transaction $txModel): void
    {
        $budgets = $budgetModel->allForUser($userId);
        foreach ($budgets as $budget) {
            if ($budget['total_limit'] <= 0) continue;

            $spent = $txModel->totalForBudget($budget['id']);
            $pct   = ($spent / $budget['total_limit']) * 100;
            $pctRounded = round($pct, 1);

            if ($pct >= 80) {
                $type = $pct >= 100 ? 'danger' : 'warning';
                $label = $pct >= 100 ? 'dépassé !' : 'proche de la limite';
                $message = "Budget \"{$budget['name']}\" {$label} ({$pctRounded}% utilisé)";

                if ($budget['is_shared']) {
                    $members = $budgetModel->members($budget['id']);
                    foreach ($members as $member) {
                        $this->create($member['user_id'], $budget['id'], $type, $message);
                    }
                } else {
                    $this->create($userId, $budget['id'], $type, $message);
                }
            }
        }
    }
}
