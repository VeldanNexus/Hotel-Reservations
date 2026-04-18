<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hôtel - Client</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Bienvenue sur notre site de réservation</h1>
        <nav>
            <a href="index.php">Accueil</a>
            <a href="index.php?action=consulter_reservations">Mes réservations</a>
            <a href="index.php?action=logout">Déconnexion</a>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
    <footer>
        <p>&copy; 2024 Hôtel</p>
    </footer>
</body>
</html>
