<?php

class Streamer {
    private $db;

    public function __construct() {
        $this->db = Database::conectar();
    }

    //Obtener todos los streamers que hay pero primero los destacados y después ordenados por número de followers
    public function getAll() {
        $sql = "SELECT * FROM streamers ORDER BY destacado DESC, followers DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    //Busca y devuelve el streamer que está destacado
    public function getFeatured() {
        $sql = "SELECT * FROM streamers WHERE destacado = 1 LIMIT 1";
        $stmt = $this->db->query($sql);
        return $stmt->fetch();
    }

    //Quita el destacado a todos los streamers que lo tienen
    public function removeAllFeatured() {
        $sql = "UPDATE streamers SET destacado = 0 WHERE destacado = 1";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute();
    }

    //Ponerle el destacado a un streamer
    public function setFeatured($id) {
        $this->removeAllFeatured();

        $sql = "UPDATE streamers SET destacado = 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}