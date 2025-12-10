<?php $pages = json_decode($pages, true); ?>

<h2>Gestion des pages</h2>

<p><a href="/admin/pages/create">+ Créer une page</a></p>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Titre</th>
        <th>Slug</th>
        <th>Statut</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($pages as $page): ?>
    <tr>
        <td><?= $page['id'] ?></td>
        <td><?= htmlspecialchars($page['title']) ?></td>
        <td><?= htmlspecialchars($page['slug']) ?></td>
        <td><?= $page['status'] ?></td>
        <td>
            <a href="/page?slug=<?= $page['slug'] ?>">Voir</a>
            <a href="/admin/pages/edit?id=<?= $page['id'] ?>">Modifier</a>
            <a href="/admin/pages/delete?id=<?= $page['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<p><a href="/">← Retour à l'accueil</a></p>