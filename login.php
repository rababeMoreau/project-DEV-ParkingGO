
<?php
require_once "config/database.php";
require_once "config/auth.php";

if (isLoggedIn()) {
    redirectByRole();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id_user"];
        $_SESSION["nom"] = $user["nom"];
        $_SESSION["prenom"] = $user["prenom"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        redirectByRole();

    } else {

        $error = "Email ou mot de passe incorrect.";

    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - ParkiGo</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="auth-card">

    <a href="index.php" class="auth-logo">
        ParkiGo.
    </a>

    <h1>Bienvenue !</h1>

    <p class="auth-description">
        Connectez-vous à votre compte.
    </p>

    <?php if (isset($_GET["registered"])): ?>
        <div class="success-message">
            Votre compte a été créé avec succès.
            Connectez-vous maintenant.
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email</label>

        <input type="email" name="email" required>

        <label>Mot de passe</label>

        <input type="password" name="password" required>

        <button type="submit" class="auth-submit">
            Se connecter
        </button>

    </form>

    <p class="auth-link">
        Pas encore de compte ?
        <a href="register.php">Créer un compte</a>
    </p>

</div>

</body>
</html>
