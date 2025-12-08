<?php $page = json_decode($page, true); ?>

<h1><?= htmlspecialchars($page['title']) ?></h1>

<div>
    <?= nl2br(htmlspecialchars($page['content'])) ?>
</div>

<p><a href="/">Retour à l'accueil</a></p>