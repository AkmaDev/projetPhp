<h2>Connexion</h2>

<?php if (isset($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<form method="POST">
    <div>
        <label>Email:</label>
        <input type="email" name="email" required> 
    </div>
    <div>
        <label>Mot de passe:</label>
        <input type="password" name="password" required>
    </div>
    <button type="submit">Se connecter</button>
</form>

<p>Pas encore inscrit ? <a href="/register">S'inscrire</a></p>
<p><a href="/forgot-password">Mot de passe oublié ?</a></p>