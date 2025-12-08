<?php $user = json_decode($user, true); ?>

<h2>Modifier l'utilisateur</h2>

<form method="POST">
    <div>
        <label>Prénom:</label>
        <input type="text" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>" required>
    </div>
    <div>
        <label>Nom:</label>
        <input type="text" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>" required>
    </div>
    <div>
        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <button type="submit">Modifier</button>
</form>

<p><a href="/admin/users">Retour</a></p>