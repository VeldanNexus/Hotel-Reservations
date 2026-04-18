<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Chambres</title>
</head>
<body>
    <h1>Gestion des Chambres</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Numéro</th>
                <th>Type</th>
                <th>Prix</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($chambres as $chambre): ?>
                <tr>
                    <td><?= htmlspecialchars($chambre['id']) ?></td>
                    <td><?= htmlspecialchars($chambre['numero']) ?></td>
                    <td><?= htmlspecialchars($chambre['type']) ?></td>
                    <td><?= htmlspecialchars($chambre['prix']) ?></td>
                    <td><?= htmlspecialchars($chambre['statut']) ?></td>
                    <td>
                        <a href="index.php?action=supprimer_chambre&id=<?= htmlspecialchars($chambre['id']) ?>">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Ajouter une chambre</h2>
    <form action="index.php?action=creer_chambre" method="POST">
        <label for="numero">Numéro:</label>
        <input type="text" name="numero" id="numero" required>
        <label for="type">Type:</label>
        <select name="type" id="type" required>
            <option value="single">Single</option>
            <option value="double">Double</option>
            <option value="suite">Suite</option>
        </select>
        <label for="prix">Prix:</label>
        <input type="number" step="0.01" name="prix" id="prix" required>
        <label for="statut">Statut:</label>
        <select name="statut" id="statut" required>
            <option value="disponible">Disponible</option>
            <option value="reserve">Réservé</option>
        </select>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>

