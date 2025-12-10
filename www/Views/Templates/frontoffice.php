<?php 
// Session AVANT tout HTML
if (session_status() === PHP_SESSION_NONE) session_start();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Frontoffice</title>
</head>
<body>
    <header>
        <h1>Welcome to the Frontoffice</h1>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <p>Bonjour, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="/logout">Déconnexion</a></p>
        <?php endif; ?>
    </header>


    <?php include $this->viewPath; ?>

    <footer>
        <marquee>© Skrzypczyk</marquee>
    </footer>
</body>
</html>