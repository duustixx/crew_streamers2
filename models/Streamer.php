<?php

class Streamer {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    // Obtener todos los streamers
    public function getAll() {
        $sql = "SELECT * FROM streamers ORDER BY destacado DESC, username ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    // Obtener streamer destacado
    public function getFeatured() {
        $sql = "SELECT * FROM streamers WHERE destacado = 1 LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }

    // Quitar destacado de todos
    public function removeAllFeatured() {
        $sql = "UPDATE streamers SET destacado = 0";
        return $this->db->exec($sql);
    }

    // Destacar un streamer específico
    public function setFeatured($id) {
        // 1. Quitar destacado a todos
        $this->removeAllFeatured();
        
        // 2. Destacar el nuevo
        $sql = "UPDATE streamers SET destacado = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // Obtener un streamer por ID
    public function getById($id) {
        $sql = "SELECT * FROM streamers WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
}