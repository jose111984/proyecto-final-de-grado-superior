<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../iniciar_sesion.html");
    exit();
}

echo "Bienvenido, " . $_SESSION['usuario_nombre'] . "!";
?>