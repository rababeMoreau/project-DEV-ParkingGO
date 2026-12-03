
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Protéger les pages selon le rôle
function requireRole($role) {

    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit;
    }

    if ($_SESSION['role'] !== $role) {
        header("Location: ../index.php");
        exit;
    }
}

// Redirection selon le rôle
function redirectByRole() {

    if ($_SESSION['role'] === 'automobiliste') {
        header("Location: automobiliste/dashboard.php");
    } elseif ($_SESSION['role'] === 'gestionnaire') {
        header("Location: gestionnaire/dashboard.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    }

    exit;
}
