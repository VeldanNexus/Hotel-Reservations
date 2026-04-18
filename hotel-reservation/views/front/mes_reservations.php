<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Mes Réservations</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Chambre</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
                <th>Annuler</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['chambre_id']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_debut']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_fin']) ?></td>
                    <td><?= htmlspecialchars($reservation['statut']) ?></td>
                    <td><a href="index.php?action=annuler_reservation&id=<?= htmlspecialchars($reservation['id']) ?>">Annuler</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
