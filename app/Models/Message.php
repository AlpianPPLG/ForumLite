<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Message {
    private $conn;
    private $table = 'messages';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function send($senderId, $receiverId, $content) {
        $query = "INSERT INTO " . $this->table . " (sender_id, receiver_id, content) VALUES (:sender_id, :receiver_id, :content)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sender_id', $senderId);
        $stmt->bindParam(':receiver_id', $receiverId);
        $stmt->bindParam(':content', $content);
        return $stmt->execute();
    }

    public function getConversations($userId) {
        // Get latest message for each unique contact
        // This is a bit complex in SQL, simplified version:
        // We get all messages involving user, then group by the other party
        
        $query = "SELECT 
                    CASE 
                        WHEN sender_id = :user_id THEN receiver_id 
                        ELSE sender_id 
                    END as contact_id,
                    MAX(created_at) as last_msg_time
                  FROM " . $this->table . "
                  WHERE sender_id = :user_id OR receiver_id = :user_id
                  GROUP BY contact_id
                  ORDER BY last_msg_time DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hydrate with user info and last message content
        $results = [];
        foreach ($conversations as $conv) {
            $contactId = $conv['contact_id'];
            
            // Get User Info
            $userQuery = "SELECT username, avatar FROM users WHERE id = :id";
            $userStmt = $this->conn->prepare($userQuery);
            $userStmt->bindParam(':id', $contactId);
            $userStmt->execute();
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);

            // Get Last Message Content
            $msgQuery = "SELECT content, is_read, sender_id FROM " . $this->table . " 
                         WHERE (sender_id = :u1 AND receiver_id = :u2) OR (sender_id = :u2 AND receiver_id = :u1) 
                         ORDER BY created_at DESC LIMIT 1";
            $msgStmt = $this->conn->prepare($msgQuery);
            $msgStmt->bindParam(':u1', $userId);
            $msgStmt->bindParam(':u2', $contactId);
            $msgStmt->execute();
            $lastMsg = $msgStmt->fetch(PDO::FETCH_ASSOC);

            $results[] = [
                'contact_id' => $contactId,
                'username' => $user['username'],
                'avatar' => $user['avatar'],
                'last_message' => $lastMsg['content'],
                'is_read' => $lastMsg['is_read'],
                'last_sender_id' => $lastMsg['sender_id'],
                'time' => $conv['last_msg_time']
            ];
        }

        return $results;
    }

    public function getMessages($userId, $contactId) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE (sender_id = :u1 AND receiver_id = :u2) OR (sender_id = :u2 AND receiver_id = :u1) 
                  ORDER BY created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':u1', $userId);
        $stmt->bindParam(':u2', $contactId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($userId, $contactId) {
        $query = "UPDATE " . $this->table . " SET is_read = TRUE WHERE receiver_id = :user_id AND sender_id = :contact_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':contact_id', $contactId);
        return $stmt->execute();
    }
}
