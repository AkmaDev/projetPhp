<?php $pages = json_decode($pages, true); ?>

<h2>Bienvenue sur Mini Wordpress</h2>

<h3>Pages publiées:</h3>

<?php if (empty($pages)): ?>
    <p>Aucune page publiée pour le moment.</p>
<?php else: ?>
    <ul>
        <?php foreach ($pages as $page): ?>
            <li>
                <a href="/page?slug=<?= htmlspecialchars($page['slug']) ?>">
                    <?= htmlspecialchars($page['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (!isset($_SESSION['user_id'])): ?>
    <p><a href="/login">Se Connecter</a></p>
<?php endif; ?>