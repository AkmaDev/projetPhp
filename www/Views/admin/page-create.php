<h2>Créer une page</h2>

<form method="POST">
    <div>
        <label>Titre:</label>
        <input type="text" name="title" required>
    </div>
    <div>
        <label>Slug (URL):</label>
        <input type="text" name="slug" required>
    </div>
    <div>
        <label>Contenu:</label>
        <textarea name="content" rows="10" required></textarea>
    </div>
    <div>
        <label>Statut:</label>
        <select name="status">
            <option value="draft">Brouillon</option>
            <option value="published">Publié</option>
        </select>
    </div>
    <button type="submit">Créer</button>
</form>

<p><a href="/admin/pages">Retour</a></p>