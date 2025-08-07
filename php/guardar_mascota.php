<?php
session_start();
include 'conexion.php';


if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombreMascota = $_POST['nombreMascota'];
    $especie = $_POST['especie'];
    $edadMascota = $_POST['edadMascota'];
    $usuariosid = $_SESSION['usuario_id'];

   
    $sql_check = "SELECT * FROM animal WHERE nombre = ? AND edad = ? AND UsuariosID = ?";
    $stmt_check = $conn->prepare($sql_check);

    if ($stmt_check) {
        $stmt_check->bind_param("sii", $nombreMascota, $edadMascota, $usuariosid);
        $stmt_check->execute();
        $result = $stmt_check->get_result();


        if ($result->num_rows > 0) {
            header("Location: ../mascota_existente.html");
            exit(); 
        } else {
            $sql = "INSERT INTO animal (nombre, especie, edad, UsuariosID) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if ($stmt) {
                $stmt->bind_param("ssii", $nombreMascota, $especie, $edadMascota, $usuariosid);

                if ($stmt->execute()) {
                    header("Location: ../confirmacion_mascota.html");
                    exit();
                } else {
                    echo "Error al agregar la mascota: " . $stmt->error;
                }

                $stmt->close();
            } else {
                echo "Error en la preparación de la consulta: " . $conn->error;
            }
        }

        $stmt_check->close();
    } else {
        echo "Error en la verificación de la mascota: " . $conn->error;
    }
}


$conn->close();
?>
