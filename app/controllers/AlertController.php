<?php
require_once ROOT_PATH . '/app/models/Alert.php';

/**
 * Contrôleur des Alertes (API JSON).
 */
class AlertController
{
    private Alert $alertModel;

    public function __construct()
    {
        Auth::require();
        $this->alertModel = new Alert();
        header('Content-Type: application/json');
    }

    public function unread(): void
    {
        $userId  = Auth::user()['id'];
        $alerts  = $this->alertModel->unread($userId);
        $count   = $this->alertModel->countUnread($userId);
        echo json_encode(['alerts' => $alerts, 'count' => $count]);
    }

    public function markRead(string $id): void
    {
        $userId = Auth::user()['id'];
        $ok     = $this->alertModel->markRead((int)$id, $userId);
        $count  = $this->alertModel->countUnread($userId);
        echo json_encode(['success' => $ok, 'count' => $count]);
    }

    public function markAllRead(): void
    {
        $userId = Auth::user()['id'];
        $ok     = $this->alertModel->markAllRead($userId);
        echo json_encode(['success' => $ok, 'count' => 0]);
    }
}
