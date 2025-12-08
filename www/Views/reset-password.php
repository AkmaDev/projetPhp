<h2>Réinitialiser le mot de passe</h2>

<?php if (isset($success)): ?>
    <p style="color: green;"><?= $success ?></p>
    <p><a href="/login">Se connecter</a></p>
<?php elseif (isset($error)): ?>
    <p style="color: red;"><?= $error ?></p>
<?php else: ?>
    <form method="POST">
        <input type="hidden" name="token" value="<?= $token ?>">
        <div>
            <label>Nouveau mot de passe:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Réinitialiser</button>
    </form>
<?php endif; ?>