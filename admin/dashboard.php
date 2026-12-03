
<?php
require_once "../config/auth.php";
requireRole("admin");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Administrateur - ParkiGo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Bienvenue <?= htmlspecialchars($_SESSION["prenom"]) ?> !</h1>

<h2>Espace Administrateur</h2>

<p>Gestion complète de la plateforme ParkiGo.</p>

<a href="../logout.php">Déconnexion</a>

</body>
</html>
