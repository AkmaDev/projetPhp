
<!DOCTYPE html>
<html>
<head>
    <title>Backoffice</title>
</head>
<body>
    <h1>Welcome to the Frontoffice</h1>
    
    <?php 
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (isset($_SESSION['user_id'])): 
    ?>
        <p>Bonjour, <?= htmlspecialchars($_SESSION['username']) ?> | <a href="/logout">Déconnexion</a></p>
    <?php endif; ?>



    <p>This is a secure area for authorized personnel only.</p>

    <?php include $this->viewPath; ?>
</body>
</html>
