<?php
session_start();
include 'db.php';

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['user_id'])) {
    // Si no ha iniciado sesión, redirigir al inicio de sesión
    header("Location: PRODU.php");
    exit();
}

// Obtener el correo del usuario desde la sesión
$user_email = $_SESSION['username'];
?>