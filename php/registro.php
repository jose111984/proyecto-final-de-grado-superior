<?php
session_start(); 
include 'conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    if (isset($_POST['nombre']) && isset($_POST['correo']) && isset($_POST['contrasena'])) {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $contrasena = trim($_POST['contrasena']);


        if (empty($nombre) || empty($correo) || empty($contrasena)) {
            echo "<div class='error'>Por favor complete todos los campos.</div>";
        } else {
            $sql = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
            $sql->bind_param("s", $correo);
            $sql->execute();
            $resultado = $sql->get_result();

            if ($resultado->num_rows > 0) {
                header("Location: ../correo_ya_registrado.html");
                exit;
            } else {
                $hashContrasena = password_hash($contrasena, PASSWORD_DEFAULT);
                $sql_insert = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
                $sql_insert->bind_param("sss", $nombre, $correo, $hashContrasena);
                
                if ($sql_insert->execute()) {
                    header("Location: ../registro_exitoso.html");
                    exit;
                } else {
                    echo "<div class='error'>Error al registrar el usuario: " . $conn->error . "</div>";
                }
            }
        }
    } else {
        echo "<div class='error'>Por favor complete todos los campos.</div>";
    }

    $conn->close(); 
}
?>