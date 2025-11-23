<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Topic {
    private $conn;
    private $table = 'topics';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getRecentTopics($limit = 5) {
        $query = "SELECT t.*, u.username, c.name as category_name 
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  JOIN categories c ON t.category_id = c.id
                  ORDER BY t.created_at DESC LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFeed($filters = []) {
        $query = "SELECT t.*, u.username, c.name as category_name,
                  (SELECT COUNT(*) FROM posts p WHERE p.topic_id = t.id) as reply_count_real
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  JOIN categories c ON t.category_id = c.id
                  WHERE 1=1";
        
        $params = [];

        // Search
        if (!empty($filters['search'])) {
            $query .= " AND (t.title LIKE :search OR t.content LIKE :search)";
            $params[':search'] = '%' . $filters['search'] . '%';
        }

        // Category Filter
        if (!empty($filters['category_id'])) {
            $query .= " AND t.category_id = :category_id";
            $params[':category_id'] = $filters['category_id'];
        }

        // User Filter (My Tweets)
        if (!empty($filters['user_id'])) {
            $query .= " AND t.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }

        // Following Filter
        if (!empty($filters['following_only']) && !empty($filters['current_user_id'])) {
            $query .= " AND t.user_id IN (SELECT following_id FROM follows WHERE follower_id = :current_user_id)";
            $params[':current_user_id'] = $filters['current_user_id'];
        }

        // Community Filter
        if (!empty($filters['community_id'])) {
            $query .= " AND t.community_id = :community_id";
            $params[':community_id'] = $filters['community_id'];
        }

        // Sorting
        $sort = $filters['sort'] ?? 'newest';
        switch ($sort) {
            case 'oldest':
                $query .= " ORDER BY t.created_at ASC";
                break;
            case 'popular':
                $query .= " ORDER BY t.views_count DESC, reply_count_real DESC";
                break;
            case 'newest':
            default:
                $query .= " ORDER BY t.created_at DESC";
                break;
        }

        $stmt = $this->conn->prepare($query);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table . " SET title = :title, content = :content, category_id = :category_id WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':user_id', $data['user_id']);

        return $stmt->execute();
    }

    public function delete($id, $userId) {
        // Verify ownership or admin (logic handled in controller usually, but query enforces ownership here for safety)
        // If Admin, we might bypass user_id check, but let's keep it strict for now or handle logic in Controller.
        // Let's allow deletion if user_id matches.
        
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

    public function getById($id) {
        $query = "SELECT t.*, u.username, c.name as category_name,
                  (SELECT COUNT(*) FROM topic_likes WHERE topic_id = t.id) as like_count
                  FROM " . $this->table . " t
                  JOIN users u ON t.user_id = u.id
                  JOIN categories c ON t.category_id = c.id
                  WHERE t.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function toggleLike($topicId, $userId) {
        // Check if liked
        $query = "SELECT id FROM topic_likes WHERE topic_id = :topic_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            // Unlike
            $delQuery = "DELETE FROM topic_likes WHERE topic_id = :topic_id AND user_id = :user_id";
            $delStmt = $this->conn->prepare($delQuery);
            $delStmt->bindParam(':topic_id', $topicId);
            $delStmt->bindParam(':user_id', $userId);
            $delStmt->execute();
            return false; // Unliked
        } else {
            // Like
            $insQuery = "INSERT INTO topic_likes (topic_id, user_id) VALUES (:topic_id, :user_id)";
            $insStmt = $this->conn->prepare($insQuery);
            $insStmt->bindParam(':topic_id', $topicId);
            $insStmt->bindParam(':user_id', $userId);
            $insStmt->execute();
            return true; // Liked
        }
    }

    public function hasLiked($topicId, $userId) {
        $query = "SELECT COUNT(*) FROM topic_likes WHERE topic_id = :topic_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (category_id, user_id, title, content, community_id) VALUES (:category_id, :user_id, :title, :content, :community_id)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':category_id', $data['category_id']);
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        
        $communityId = $data['community_id'] ?? null;
        $stmt->bindParam(':community_id', $communityId);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getByUserId($userId) {
        $query = "SELECT t.*, c.name as category_name 
                  FROM " . $this->table . " t
                  JOIN categories c ON t.category_id = c.id
                  WHERE t.user_id = :user_id
                  ORDER BY t.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countTopics() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
