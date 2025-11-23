<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Notification {
    private $conn;
    private $table = 'notifications';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($userId, $actorId, $type, $referenceId, $message) {
        if ($userId == $actorId) return false; // Don't notify self

        $query = "INSERT INTO " . $this->table . " (user_id, actor_id, type, reference_id, message) VALUES (:user_id, :actor_id, :type, :reference_id, :message)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':actor_id', $actorId);
        $stmt->bindParam(':type', $type);
        $stmt->bindParam(':reference_id', $referenceId);
        $stmt->bindParam(':message', $message);
        return $stmt->execute();
    }

    public function getByUser($userId) {
        $query = "SELECT n.*, u.username as actor_name, u.avatar as actor_avatar 
                  FROM " . $this->table . " n
                  JOIN users u ON n.actor_id = u.id
                  WHERE n.user_id = :user_id
                  ORDER BY n.created_at DESC LIMIT 50";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUnreadCount($userId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE user_id = :user_id AND is_read = FALSE";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function markAsRead($userId) {
        $query = "UPDATE " . $this->table . " SET is_read = TRUE WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }
}
