<?php
session_start();
include 'conexion.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['correo']) && isset($_POST['contrasena'])) {

        $correo = $_POST['correo'];
        $contrasena = trim($_POST['contrasena']);


        if (empty($correo) || empty($contrasena)) {
            echo "<div class='error'>Por favor complete ambos campos.</div>";
        } else {

            $sql = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
            $sql->bind_param("s", $correo);
            $sql->execute();
            $resultado = $sql->get_result();

            if ($resultado->num_rows > 0) {
                $usuario = $resultado->fetch_assoc();
               $hash= $usuario['contrasena'];
                echo "Hash en BD: " . $hash . "<br>";
                echo "contrasena: " . $contrasena;
     
                if (password_verify($contrasena, $hash)) {
                    $_SESSION['usuario_id'] = $usuario['ID'];
                    $_SESSION['usuario_nombre'] = $usuario['nombre'];
                 header("Location: ../agregarMascota.html");
                    exit; 
                } else {
                    echo "<div class='error'>Contraseña incorrecta.</div>";
                }
            } else {
                echo "<div class='error'>No se encuentra un usuario con ese correo.</div>";
            }
        }
    } else {
        echo "<div class='error'>Por favor complete ambos campos.</div>";
    }

    $conn->close(); 
}
?>


<form method="POST" action="login.php">
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="password" name="contrasena" placeholder="Contraseña" required>
    <button type="submit">Iniciar Sesión</button>
</form>
