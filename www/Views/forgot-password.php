<h2>Mot de passe oublié</h2>

<?php if (isset($success)): ?>
    <p style="color: green;"><?= $success ?></p>
<?php endif; ?>

<form method="POST">
    <div>
        <label>Email:</label>
        <input type="email" name="email" required>
    </div>
    <button type="submit">Envoyer</button>
</form>

<p><a href="/login">Retour à la connexion</a></p>