<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Réservations</title>
</head>
<body>
    <h1>Gestion des Réservations</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Chambre</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservations as $reservation): ?>
                <tr>
                    <td><?= htmlspecialchars($reservation['id']) ?></td>
                    <td><?= htmlspecialchars($reservation['utilisateur_id']) ?></td>
                    <td><?= htmlspecialchars($reservation['chambre_id']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_debut']) ?></td>
                    <td><?= htmlspecialchars($reservation['date_fin']) ?></td>
                    <td><?= htmlspecialchars($reservation['statut']) ?></td>
                    <td>
                        <a href="index.php?action=annuler_reservation&id=<?= htmlspecialchars($reservation['id']) ?>">Annuler</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
