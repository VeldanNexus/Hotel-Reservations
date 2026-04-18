<?php
require_once 'models/Reservation.php';

class ReservationController {
    private $reservation;

    public function __construct($db) {
        $this->reservation = new Reservation($db);
    }

    // List all reservations
    public function index() {
        $stmt = $this->reservation->lire();
        $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $content = include 'views/back/gestion_reservations.php';
        include 'templates/back_template.php';
    }
}
?>
