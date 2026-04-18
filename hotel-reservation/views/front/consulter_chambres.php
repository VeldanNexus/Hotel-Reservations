<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos Chambres</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Nos Chambres Disponibles</h1>
    <table border="1">
        <thead>
            <tr>
                <th>Numéro</th>
                <th>Type</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Réserver</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chambres as $chambre): ?>
                <tr>
                    <td><?= htmlspecialchars($chambre['numero']) ?></td>
                    <td><?= htmlspecialchars($chambre['type']) ?></td>
                    <td><?= htmlspecialchars($chambre['prix']) ?>€</td>
                    <td><?= htmlspecialchars($chambre['statut']) ?></td>
                    <td>
                        <?php if ($chambre['statut'] === 'disponible'): ?>
                            <a href="index.php?action=reserver_chambre&id=<?= htmlspecialchars($chambre['id']) ?>">Réserver</a>
                        <?php else: ?>
                            Indisponible
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
