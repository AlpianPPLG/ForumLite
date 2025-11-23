<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Community {
    private $conn;
    private $table = 'communities';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (name, title, description, creator_id) VALUES (:name, :title, :description, :creator_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':creator_id', $data['creator_id']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAll() {
        $query = "SELECT c.*, COUNT(cm.user_id) as member_count 
                  FROM " . $this->table . " c
                  LEFT JOIN community_members cm ON c.id = cm.community_id
                  GROUP BY c.id
                  ORDER BY member_count DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByName($name) {
        $query = "SELECT * FROM " . $this->table . " WHERE name = :name";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function join($communityId, $userId) {
        $query = "INSERT INTO community_members (community_id, user_id, role) VALUES (:community_id, :user_id, 'MEMBER')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':community_id', $communityId);
        $stmt->bindParam(':user_id', $userId);
        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            return false;
        }
    }

    public function leave($communityId, $userId) {
        $query = "DELETE FROM community_members WHERE community_id = :community_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':community_id', $communityId);
        $stmt->bindParam(':user_id', $userId);
        return $stmt->execute();
    }

    public function isMember($communityId, $userId) {
        $query = "SELECT COUNT(*) FROM community_members WHERE community_id = :community_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':community_id', $communityId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }
    
    public function getMemberCount($communityId) {
        $query = "SELECT COUNT(*) FROM community_members WHERE community_id = :community_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':community_id', $communityId);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
