<?php
require_once 'models/Utilisateur.php';

class UtilisateurController {
    private $utilisateur;

    public function __construct($db) {
        $this->utilisateur = new Utilisateur($db);
    }

    // List all users
    public function index() {
        $stmt = $this->utilisateur->lire();
        $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $content = include 'views/back/gestion_utilisateurs.php';
        include 'templates/back_template.php';
    }

    // Create a user
    public function creer() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->utilisateur->nom = $_POST['nom'];
            $this->utilisateur->email = $_POST['email'];
            $this->utilisateur->mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_BCRYPT);
            $this->utilisateur->role = $_POST['role'];

            if ($this->utilisateur->creer()) {
                header("Location: index.php?action=gestion_utilisateurs");
            } else {
                echo "Erreur lors de la création de l'utilisateur.";
            }
        }
    }
}
?>
