<?php
session_start();
include 'conexion.php'; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['reservaID']) && !empty($_POST['reservaID'])) {
        $reservaID = $_POST['reservaID'];

 
        if (empty($reservaID)) {
            echo "<div class='error'>Por favor, ingresa un ID de reserva válido.</div>";
        } else {
      
            $usuarioID = $_SESSION['usuario_id'];


            $sql_verificar = $conn->prepare("
                SELECT r.ID, r.fechaInicio, h.Precio
                FROM reserva r
                JOIN Animal a ON r.AnimalID = a.ID
                JOIN Habitacion h ON r.HabitacionID = h.ID
                WHERE r.ID = ? AND a.usuariosID = ?
            ");
            $sql_verificar->bind_param("ii", $reservaID, $usuarioID);
            $sql_verificar->execute();
            $resultado = $sql_verificar->get_result();

            if ($resultado->num_rows > 0) {
                $reserva = $resultado->fetch_assoc();
                $fechaInicio = new DateTime($reserva['fechaInicio']);
                $precioHabitacion = $reserva['Precio'];
                $hoy = new DateTime();
                $diferenciaDias = $hoy->diff($fechaInicio)->days; 
                $mensajeRecargo = "";
                $porcentajeRecargo = 0.20; 
                $montoRecargo = 0;

                if ($diferenciaDias <= 14) {
                    $montoRecargo = $precioHabitacion * $porcentajeRecargo;
                    $mensajeRecargo = "ATENCIÓN: Como cancelas con menos de 14 días de anticipación, se te cobrará un recargo de " . number_format($montoRecargo, 2, ',', '.') . " €.";
                }

              
                $sql_cancelar = $conn->prepare("DELETE FROM reserva WHERE ID = ?");
                $sql_cancelar->bind_param("i", $reservaID);
                
                if ($sql_cancelar->execute()) {
                   header("Location: ../cancelacion_reserva_resultado.html?id=$reservaID&recargo=" . number_format($montoRecargo, 2, ',', '.') . "&mensaje=$mensajeRecargo");
                    exit;
                } else {
                    echo "<div class='error'>Error al cancelar la reserva. Intenta nuevamente.</div>";
                }
            } else {
        
                echo "<script>
                    alert('La ID de la reserva ingresada no existe o no está asociada a tu cuenta.');
                    window.location.href = '../cancelar_reserva.html';
                </script>";
                exit;
            }
        }
    } else {
        echo "<div class='error'>Por favor, ingresa el ID de la reserva a cancelar.</div>";
    }
}

$conn->close();
?>
