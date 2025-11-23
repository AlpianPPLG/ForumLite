<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class User {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function register($data) {
        $query = "INSERT INTO " . $this->table . " (username, email, password_hash, full_name) VALUES (:username, :email, :password_hash, :full_name)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $data['username']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password_hash', $data['password']); // Already hashed
        $stmt->bindParam(':full_name', $data['full_name']);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function login($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function countUsers() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    public function getById($id) {
        $query = "SELECT id, username, email, full_name, role, reputation_score, created_at, avatar, bio, location FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($id, $data) {
        $query = "UPDATE " . $this->table . " SET full_name = :full_name, bio = :bio, location = :location";
        if (isset($data['avatar'])) {
            $query .= ", avatar = :avatar";
        }
        $query .= " WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':full_name', $data['full_name']);
        $stmt->bindParam(':bio', $data['bio']);
        $stmt->bindParam(':location', $data['location']);
        if (isset($data['avatar'])) {
            $stmt->bindParam(':avatar', $data['avatar']);
        }
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
