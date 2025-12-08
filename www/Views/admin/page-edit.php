<?php $page = json_decode($page, true); ?>

<h2>Modifier la page</h2>

<form method="POST">
    <div>
        <label>Titre:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($page['title']) ?>" required>
    </div>
    <div>
        <label>Slug (URL):</label>
        <input type="text" name="slug" value="<?= htmlspecialchars($page['slug']) ?>" required>
    </div>
    <div>
        <label>Contenu:</label>
        <textarea name="content" rows="10" required><?= htmlspecialchars($page['content']) ?></textarea>
    </div>
    <div>
        <label>Statut:</label>
        <select name="status">
            <option value="draft" <?= $page['status'] == 'draft' ? 'selected' : '' ?>>Brouillon</option>
            <option value="published" <?= $page['status'] == 'published' ? 'selected' : '' ?>>Publié</option>
        </select>
    </div>
    <button type="submit">Modifier</button>
</form>

<p><a href="/admin/pages">Retour</a></p>