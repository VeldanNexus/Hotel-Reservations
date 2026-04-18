<?php
class Reservation {
    private $conn;
    private $table_name = "reservations";

    public $id;
    public $utilisateur_id;
    public $chambre_id;
    public $date_debut;
    public $date_fin;
    public $statut;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new reservation
    public function creer() {
        $query = "INSERT INTO " . $this->table_name . " SET utilisateur_id=:utilisateur_id, chambre_id=:chambre_id, date_debut=:date_debut, date_fin=:date_fin, statut=:statut";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':utilisateur_id', $this->utilisateur_id);
        $stmt->bindParam(':chambre_id', $this->chambre_id);
        $stmt->bindParam(':date_debut', $this->date_debut);
        $stmt->bindParam(':date_fin', $this->date_fin);
        $stmt->bindParam(':statut', $this->statut);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read all reservations
    public function lire() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>
