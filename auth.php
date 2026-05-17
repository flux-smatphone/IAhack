<?php
require_once 'users.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userIn = $_POST['username'] ?? '';
    $passIn = $_POST['password'] ?? '';

    // Verificamos si el usuario existe y si la contraseña es correcta
    if (isset($users[$userIn]) && password_verify($passIn, $users[$userIn])) {
        // Éxito en el login
        echo "<h1>Bienvenido, " . htmlspecialchars($userIn) . "!</h1>";
        echo "<p>Has iniciado sesión correctamente.</p>";
        echo '<a href="login.php">Cerrar sesión</a>';
    } else {
        // Fallo en el login
        header("Location: login.php?error=1");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}