
<?php
require_once "../config/auth.php";
requireRole("gestionnaire");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Gestionnaire - ParkiGo</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Bienvenue <?= htmlspecialchars($_SESSION["prenom"]) ?> !</h1>

<h2>Espace Gestionnaire</h2>

<p>Gestion des parkings et des réservations.</p>

<a href="../logout.php">Déconnexion</a>

</body>
</html>
