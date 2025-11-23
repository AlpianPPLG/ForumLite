<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Report {
    private $conn;
    private $table = 'reports';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table . " (reporter_id, reported_user_id, topic_id, post_id, reason, details) 
                  VALUES (:reporter_id, :reported_user_id, :topic_id, :post_id, :reason, :details)";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':reporter_id', $data['reporter_id']);
        $stmt->bindParam(':reported_user_id', $data['reported_user_id']);
        $stmt->bindParam(':topic_id', $data['topic_id']);
        $stmt->bindParam(':post_id', $data['post_id']);
        $stmt->bindParam(':reason', $data['reason']);
        $stmt->bindParam(':details', $data['details']);

        return $stmt->execute();
    }
}
