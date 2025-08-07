<?php

include('conexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombreAnimal = $_POST['nombreMascota'];
    $fechaInicio = $_POST['fechaInicio'];
    $fechaFin = $_POST['fechaFin'];
    $tipoMascota = $_POST['mascota'];
    $tarjetaCliente = password_hash($_POST['tarjeta'], PASSWORD_BCRYPT);  

    if (empty($nombreAnimal) || empty($fechaInicio) || empty($fechaFin) || empty($tipoMascota)) {
        echo "Por favor, completa todos los campos.";
    } else {
        // Validación de fechas
        $fechaInicioDate = new DateTime($fechaInicio);
        $fechaFinDate = new DateTime($fechaFin);

        if ($fechaFinDate <= $fechaInicioDate) {
            header("Location: ../error_fecha.html");
            exit();
        } else {
            $sql_disponibilidad = "
                SELECT h.ID, h.Precio 
                FROM Habitacion h
                LEFT JOIN reserva r ON r.HabitacionID = h.ID
                WHERE (r.fechaInicio > '$fechaFin' OR r.fechaFin < '$fechaInicio' OR r.ID IS NULL)
            ";

            $resultado = $conn->query($sql_disponibilidad);

            if ($resultado->num_rows > 0) {
                $habitacionDisponible = $resultado->fetch_assoc();
                $habitacionID = $habitacionDisponible['ID'];
                $precioHabitacion = $habitacionDisponible['Precio'];
                $diferencia = $fechaInicioDate->diff($fechaFinDate);
                $numeroDeDias = $diferencia->days;
                $precioTotal = $numeroDeDias * $precioHabitacion;
                session_start(); 
                $dueñoID = $_SESSION['usuario_id']; 

                $sql_animal = "SELECT ID FROM Animal WHERE Nombre = '$nombreAnimal' AND usuariosID = '$dueñoID'";
                $result_animal = $conn->query($sql_animal);

                if ($result_animal->num_rows > 0) {
                    $animal = $result_animal->fetch_assoc();
                    $animalID = $animal['ID'];
                    $sql_reserva = "INSERT INTO reserva (fechaInicio, fechaFin, Estado, HabitacionID, AnimalID, tarjetaCliente) 
                                    VALUES ('$fechaInicio', '$fechaFin', 'Activa', '$habitacionID', '$animalID', '$tarjetaCliente')";
                    if ($conn->query($sql_reserva) === TRUE) {
                        $reservaID = $conn->insert_id;
                        echo "<script>
                            window.location.href = '../gracias_reserva.html?id=$reservaID&precio=$precioTotal';
                        </script>";
                    } else {
                        echo "Error al realizar la reserva: " . $conn->error;
                    }
                } else {
                    echo "No se encontró un animal con ese nombre asociado a tu cuenta.";
                }
            } else {
                echo "Lo sentimos, no hay habitaciones disponibles para las fechas seleccionadas.";
            }
        }
    }

    $conn->close();
}
?>
