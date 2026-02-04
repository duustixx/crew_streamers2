<?php

class User {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function find($username) {
        $sql = "SELECT * FROM usuarios WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }

    public function create($username) {
        $sql = "INSERT INTO usuarios (username, ultima_visita, total_visitas)
                VALUES (:username, NOW(), 1)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':username' => $username]);
    }

    public function updateVisit($id) {
        $sql = "UPDATE usuarios
                SET ultima_visita = NOW(),
                    total_visitas = total_visitas + 1
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // NUEVO: Para obtener datos del usuario actual
    public function getCurrentUserData($username) {
        $sql = "SELECT * FROM usuarios WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch();
    }
}