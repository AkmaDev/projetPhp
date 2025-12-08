<?php
namespace App\Models;
use PDO;

class Page {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($title, $slug, $content, $status) {
        $sql = "INSERT INTO pages (title, slug, content, status, created_at) 
                VALUES (:title, :slug, :content, :status, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'status' => $status
        ]);
    }
    
    public function findBySlug($slug) {
        $sql = "SELECT * FROM pages WHERE slug = :slug AND status = 'published'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAll() {
        $sql = "SELECT * FROM pages ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

        
    public function getPublished() {
        $sql = "SELECT * FROM pages WHERE status = 'published' ORDER BY created_at DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function findById($id) {
        $sql = "SELECT * FROM pages WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function update($id, $title, $slug, $content, $status) {
        $sql = "UPDATE pages SET title = :title, slug = :slug, content = :content, 
                status = :status, updated_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'status' => $status
        ]);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM pages WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}