<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Media {
    private $conn;
    private $table = 'media_attachments';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function upload($file, $userId) {
        $targetDir = __DIR__ . '/../../public/uploads/media/';
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = uniqid() . '_' . basename($file['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Allow certain file formats
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif');
        if (in_array($fileType, $allowTypes)) {
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                // Insert into DB
                $query = "INSERT INTO " . $this->table . " (user_id, file_path, file_type, file_size) VALUES (:user_id, :file_path, :file_type, :file_size)";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':user_id', $userId);
                $stmt->bindParam(':file_path', $fileName);
                $stmt->bindParam(':file_type', $file['type']);
                $stmt->bindParam(':file_size', $file['size']);
                
                if ($stmt->execute()) {
                    return $this->conn->lastInsertId();
                }
            }
        }
        return false;
    }

    public function linkToTopic($mediaId, $topicId) {
        $query = "INSERT INTO post_media (media_id, topic_id) VALUES (:media_id, :topic_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':media_id', $mediaId);
        $stmt->bindParam(':topic_id', $topicId);
        return $stmt->execute();
    }

    public function getByTopicId($topicId) {
        $query = "SELECT m.* FROM " . $this->table . " m 
                  JOIN post_media pm ON m.id = pm.media_id 
                  WHERE pm.topic_id = :topic_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':topic_id', $topicId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
