<?php $users = json_decode($users, true); ?>

<h2>Gestion des utilisateurs</h2>

<p><a href="/admin/users/create">+ Créer un utilisateur</a></p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Prénom</th>
        <th>Nom</th>
        <th>Email</th>
        <th>Actif</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= htmlspecialchars($user['firstname']) ?></td>
        <td><?= htmlspecialchars($user['lastname']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= $user['is_active'] ? 'Oui' : 'Non' ?></td>
        <td>
            <a href="/admin/users/edit?id=<?= $user['id'] ?>">Modifier</a>
            <a href="/admin/users/delete?id=<?= $user['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<p><a href="/admin/pages">Gestion des Pages →</a></p>