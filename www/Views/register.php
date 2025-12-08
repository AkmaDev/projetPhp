<h2>Inscription</h2>

<?php if (isset($success)): ?>
    <p style="color: green;"><?= $success ?></p>
<?php endif; ?>

<?php if (isset($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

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
    <button type="submit">S'inscrire</button>
</form>

<p>Déjà inscrit ? <a href="/login">Se connecter</a></p>