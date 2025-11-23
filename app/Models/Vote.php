<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Vote {
    private $conn;
    private $table = 'votes';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function toggleVote($postId, $userId, $type) {
        // Check if vote exists
        $query = "SELECT * FROM " . $this->table . " WHERE post_id = :post_id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':post_id', $postId);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();
        $existingVote = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingVote) {
            if ($existingVote['vote_type'] === $type) {
                // Remove vote (toggle off)
                $deleteQuery = "DELETE FROM " . $this->table . " WHERE id = :id";
                $deleteStmt = $this->conn->prepare($deleteQuery);
                $deleteStmt->bindParam(':id', $existingVote['id']);
                $deleteStmt->execute();
                return 'removed';
            } else {
                // Change vote type
                $updateQuery = "UPDATE " . $this->table . " SET vote_type = :vote_type WHERE id = :id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->bindParam(':vote_type', $type);
                $updateStmt->bindParam(':id', $existingVote['id']);
                $updateStmt->execute();
                return 'changed';
            }
        } else {
            // Insert new vote
            $insertQuery = "INSERT INTO " . $this->table . " (post_id, user_id, vote_type) VALUES (:post_id, :user_id, :vote_type)";
            $insertStmt = $this->conn->prepare($insertQuery);
            $insertStmt->bindParam(':post_id', $postId);
            $insertStmt->bindParam(':user_id', $userId);
            $insertStmt->bindParam(':vote_type', $type);
            $insertStmt->execute();
            return 'added';
        }
    }

    public function getScore($postId) {
        $query = "SELECT 
                  (SELECT COUNT(*) FROM " . $this->table . " WHERE post_id = :post_id AND vote_type = 'UPVOTE') - 
                  (SELECT COUNT(*) FROM " . $this->table . " WHERE post_id = :post_id AND vote_type = 'DOWNVOTE') as score";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':post_id', $postId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['score'];
    }
}
