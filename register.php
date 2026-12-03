
<?php
require_once "config/database.php";
require_once "config/auth.php";

if (isLoggedIn()) {
    redirectByRole();
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if ($nom === "" || $prenom === "") {
        $errors[] = "Veuillez saisir votre nom et prénom.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($password !== $confirm) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($errors)) {

        $check = $pdo->prepare(
            "SELECT id_user FROM users WHERE email = ?"
        );

        $check->execute([$email]);

        if ($check->fetch()) {

            $errors[] = "Cette adresse email existe déjà.";

        } else {

            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users
                    (nom, prenom, email, password, role)
                    VALUES (?, ?, ?, ?, 'automobiliste')";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nom,
                $prenom,
                $email,
                $hashedPassword
            ]);

            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - ParkiGo</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

<div class="auth-card">

    <a href="index.php" class="auth-logo">
        ParkiGo.
    </a>

    <h1>Créer un compte</h1>
    <p class="auth-description">
        Rejoignez ParkiGo et réservez votre parking.
    </p>

    <?php foreach ($errors as $error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endforeach; ?>

    <form method="POST" action="register.php">

        <label>Nom</label>
        <input type="text" name="nom"
               value="<?= htmlspecialchars($nom ?? '') ?>"
               required>

        <label>Prénom</label>
        <input type="text" name="prenom"
               value="<?= htmlspecialchars($prenom ?? '') ?>"
               required>

        <label>Email</label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($email ?? '') ?>"
               required>

        <label>Mot de passe</label>
        <input type="password" name="password"
               minlength="8" required>

        <label>Confirmer le mot de passe</label>
        <input type="password" name="confirm"
               minlength="8" required>

        <button type="submit" class="auth-submit">
            Créer mon compte
        </button>

    </form>

    <p class="auth-link">
        Déjà inscrit ?
        <a href="login.php">Se connecter</a>
    </p>

</div>

</body>
</html>
