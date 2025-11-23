<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Follow {
    private $conn;
    private $table = 'follows';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function follow($followerId, $followingId) {
        if ($followerId == $followingId) return false;

        $query = "INSERT INTO " . $this->table . " (follower_id, following_id) VALUES (:follower_id, :following_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':follower_id', $followerId);
        $stmt->bindParam(':following_id', $followingId);
        
        try {
            return $stmt->execute();
        } catch (\PDOException $e) {
            return false; // Likely duplicate
        }
    }

    public function unfollow($followerId, $followingId) {
        $query = "DELETE FROM " . $this->table . " WHERE follower_id = :follower_id AND following_id = :following_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':follower_id', $followerId);
        $stmt->bindParam(':following_id', $followingId);
        return $stmt->execute();
    }

    public function isFollowing($followerId, $followingId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE follower_id = :follower_id AND following_id = :following_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':follower_id', $followerId);
        $stmt->bindParam(':following_id', $followingId);
        $stmt->execute();
        return $stmt->fetchColumn() > 0;
    }

    public function getFollowersCount($userId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE following_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchColumn();
    }

    public function getFollowingCount($userId) {
        $query = "SELECT COUNT(*) FROM " . $this->table . " WHERE follower_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
