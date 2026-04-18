<?php
require_once 'models/Chambre.php';

class ChambreController {
    private $chambre;

    public function __construct($db) {
        $this->chambre = new Chambre($db);
    }

    // List all rooms
    public function index() {
        $stmt = $this->chambre->lire();
        $chambres = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $content = include 'views/back/gestion_chambres.php';
        include 'templates/back_template.php';
    }

    // Create a room
    public function creer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->chambre->numero = $_POST['numero'];
            $this->chambre->type = $_POST['type'];
            $this->chambre->prix = $_POST['prix'];
            $this->chambre->statut = $_POST['statut'];

            if ($this->chambre->creer()) {
                header("Location: index.php?action=gestion_chambres");
            } else {
                echo "Erreur lors de la création de la chambre.";
            }
        }
    }

    // Delete a room
    public function supprimer($id) {
        $this->chambre->id = $id;
        if ($this->chambre->supprimer()) {
            header("Location: index.php?action=gestion_chambres");
        } else {
            echo "Erreur lors de la suppression.";
        }
    }
}
?>
