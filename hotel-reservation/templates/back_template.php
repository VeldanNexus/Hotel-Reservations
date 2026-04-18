<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hôtel - Admin</title>
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <header>
        <h1>Interface d'administration</h1>
        <nav>
            <a href="index.php?action=gestion_utilisateurs">Gestion des utilisateurs</a>
            <a href="index.php?action=gestion_chambres">Gestion des chambres</a>
            <a href="index.php?action=gestion_reservations">Gestion des réservations</a>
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
