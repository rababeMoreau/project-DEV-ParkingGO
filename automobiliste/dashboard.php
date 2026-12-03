
<?php
require_once "../config/auth.php";
requireRole("automobiliste");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Automobiliste - ParkiGo</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Bienvenue <?= htmlspecialchars($_SESSION["prenom"]) ?> !</h1>

<p>Espace Automobiliste</p>

<p>Vous pouvez bientôt rechercher et réserver un parking.</p>

<a href="../index.php">Accueil</a>
<a href="../logout.php">Déconnexion</a>

</body>
</html>
