<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Post {
    private $conn;
    private $table = 'posts';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getByTopicId($topicId) {
        $query = "SELECT p.*, u.username, u.role, 
                  (SELECT COUNT(*) FROM votes v WHERE v.post_id = p.id AND v.vote_type = 'UPVOTE') - 
                  (SELECT COUNT(*) FROM votes v WHERE v.post_id = p.id AND v.vote_type = 'DOWNVOTE') as vote_score
                  FROM " . $this->table . " p
                  JOIN users u ON p.user_id = u.id
                  WHERE p.topic_id = :topic_id
                  ORDER BY p.created_at ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (topic_id, user_id, content) VALUES (:topic_id, :user_id, :content)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':topic_id', $data['topic_id']);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':content', $data['content']);

        if ($stmt->execute()) {
            // Update topic reply count and updated_at
            $updateQuery = "UPDATE topics SET reply_count = reply_count + 1, updated_at = NOW() WHERE id = :topic_id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->bindParam(':topic_id', $data['topic_id']);
            $updateStmt->execute();
            
            return $this->conn->lastInsertId();
        }
        return false;
    }
    
    public function getById($id) {
        $query = "SELECT p.*, u.username FROM " . $this->table . " p JOIN users u ON p.user_id = u.id WHERE p.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($userId) {
        $query = "SELECT p.*, t.title as topic_title 
                  FROM " . $this->table . " p 
                  JOIN topics t ON p.topic_id = t.id 
                  WHERE p.user_id = :user_id 
                  ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $content, $userId) {
        $query = "UPDATE " . $this->table . " SET content = :content, updated_at = NOW() WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }

    public function delete($id, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }

    public function deleteByAdmin($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
