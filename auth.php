<?php
// auth.php - Funcții pentru autentificare și permisiuni

function checkLogin() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}

function isAdmin() {
    // Verifică dacă rolul este exact 'admin'
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function getUserRole() {
    return $_SESSION['role'] ?? 'guest';
}
?>
