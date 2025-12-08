<h2>Créer un utilisateur</h2>

<form method="POST">
    <div>
        <label>Prénom:</label>
        <input type="text" name="firstname" required>
    </div>
    <div>
        <label>Nom:</label>
        <input type="text" name="lastname" required>
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>
    <div>
        <label>Mot de passe:</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit">Créer</button>
</form>

<p><a href="/admin/users">Retour</a></p>