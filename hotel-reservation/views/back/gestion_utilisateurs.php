<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Utilisateurs</title>
</head>
<body>
    <h1>Gestion des Utilisateurs</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <tr>
                    <td><?= htmlspecialchars($utilisateur['id']) ?></td>
                    <td><?= htmlspecialchars($utilisateur['nom']) ?></td>
                    <td><?= htmlspecialchars($utilisateur['email']) ?></td>
                    <td><?= htmlspecialchars($utilisateur['role']) ?></td>
                    <td>
                        <a href="index.php?action=modifier_utilisateur&id=<?= htmlspecialchars($utilisateur['id']) ?>">Modifier</a>
                        <a href="index.php?action=supprimer_utilisateur&id=<?= htmlspecialchars($utilisateur['id']) ?>">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Ajouter un utilisateur</h2>
    <form action="index.php?action=creer_utilisateur" method="POST">
        <label for="nom">Nom:</label>
        <input type="text" name="nom" id="nom" required>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
        <label for="mot_de_passe">Mot de passe:</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required>
        <label for="role">Role:</label>
        <select name="role" id="role" required>
            <option value="admin">Admin</option>
            <option value="receptionniste">Réceptionniste</option>
            <option value="client">Client</option>
        </select>
        <input type="submit" value="Ajouter">
    </form>
</body>
</html>
