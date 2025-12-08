<?php
namespace App\Models;
use PDO;

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($firstname, $lastname, $email, $password, $token) {
        $sql = "INSERT INTO \"user\" (firstname, lastname, email, pwd, is_active, date_created, token) 
                VALUES (:firstname, :lastname, :email, :pwd, false, NOW(), :token)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'pwd' => password_hash($password, PASSWORD_DEFAULT),
            'token' => $token
        ]);
    }
    
    public function findByEmail($email) {
        $sql = "SELECT * FROM \"user\" WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function verify($token) {
        $sql = "UPDATE \"user\" SET is_active = true WHERE token = :token";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['token' => $token]);
    }

        public function setResetToken($email, $token) {
        $sql = "UPDATE \"user\" SET reset_token = :token, reset_expires = NOW() + INTERVAL '1 hour' 
                WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['email' => $email, 'token' => $token]);
    }
    
    public function findByResetToken($token) {
        $sql = "SELECT * FROM \"user\" WHERE reset_token = :token AND reset_expires > NOW()";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function updatePassword($id, $password) {
        $sql = "UPDATE \"user\" SET pwd = :pwd, reset_token = NULL, reset_expires = NULL 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'pwd' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }
    
    public function getAll() {
        $sql = "SELECT id, firstname, lastname, email, is_active, date_created FROM \"user\" ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM \"user\" WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $firstname, $lastname, $email) {
        $sql = "UPDATE \"user\" SET firstname = :firstname, lastname = :lastname, 
                email = :email, date_updated = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM \"user\" WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}