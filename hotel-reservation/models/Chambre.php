<?php
class Chambre {
    private $conn;
    private $table_name = "chambres";

    public $id;
    public $numero;
    public $type;
    public $prix;
    public $statut;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new room
    public function creer() {
        $query = "INSERT INTO " . $this->table_name . " SET numero=:numero, type=:type, prix=:prix, statut=:statut";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':numero', $this->numero);
        $stmt->bindParam(':type', $this->type);
        $stmt->bindParam(':prix', $this->prix);
        $stmt->bindParam(':statut', $this->statut);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read all rooms
    public function lire() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Delete a room
    public function supprimer() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
