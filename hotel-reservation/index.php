<?php
require_once 'config/config.php';
require_once 'controllers/ChambreController.php';
require_once 'controllers/UtilisateurController.php';
require_once 'controllers/ReservationController.php';

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? 'accueil';

echo '<h1>Bienvenue à l\'hôtel!</h1>';
echo '<nav>';
echo '<ul>';
echo '<li><a href="?action=gestion_chambres">Gérer les chambres</a></li>';
echo '<li><a href="?action=creer_chambre">Créer une chambre</a></li>';
echo '<li><a href="?action=gestion_utilisateurs">Gérer les utilisateurs</a></li>';
echo '<li><a href="?action=creer_utilisateur">Créer un utilisateur</a></li>';
echo '<li><a href="?action=gestion_reservations">Gérer les réservations</a></li>';
echo '</ul>';
echo '</nav>';

switch ($action) {
    case 'gestion_chambres':
        $chambreController = new ChambreController($db);
        $chambreController->index();
        break;

    case 'creer_chambre':
        $chambreController = new ChambreController($db);
        $chambreController->creer();
        break;

    case 'supprimer_chambre':
        $chambreController = new ChambreController($db);
        $id = $_GET['id'];
        $chambreController->supprimer($id);
        break;

    case 'gestion_utilisateurs':
        $utilisateurController = new UtilisateurController($db);
        $utilisateurController->index();
        break;

    case 'creer_utilisateur':
        $utilisateurController = new UtilisateurController($db);
        $utilisateurController->creer();
        break;

    case 'gestion_reservations':
        $reservationController = new ReservationController($db);
        $reservationController->index();
        break;

    default:
        echo "Bienvenue à l'hôtel!";
        break;
}
?>
