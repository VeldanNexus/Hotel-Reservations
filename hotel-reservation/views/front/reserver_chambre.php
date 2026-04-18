<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réserver une Chambre</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Réserver la Chambre <?= htmlspecialchars($chambre['numero']) ?></h1>
    <form action="index.php?action=valider_reservation&id=<?= htmlspecialchars($chambre['id']) ?>" method="POST">
        <label for="date_debut">Date de début :</label>
        <input type="date" name="date_debut" id="date_debut" required>
        
        <label for="date_fin">Date de fin :</label>
        <input type="date" name="date_fin" id="date_fin" required>
        
        <input type="submit" value="Confirmer la réservation">
    </form>
</body>
</html>
