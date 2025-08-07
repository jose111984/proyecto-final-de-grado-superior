<?php

include('conexion.php');


$nombreAnimal = $_POST['nombreAnimal'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$animal = $_POST['animal'];
$servicioSeleccionado = $_POST['servicio'];

$precioTotal = 0;
$cortePelo = 0;
$corteUnas = 0;
$lavado = 0;


switch ($servicioSeleccionado) {
    case 'Corte de pelo':
        $precioTotal = 10;
        $cortePelo = 1;
        break;
    case 'Corte de uñas':
        $precioTotal = 5;
        $corteUnas = 1;
        break;
    case 'Lavado':
        $precioTotal = 10;
        $lavado = 1;
        break;
    case 'Corte de pelo, Corte de uñas':
        $precioTotal = 15;
        $cortePelo = 1;
        $corteUnas = 1;
        break;
    case 'Corte de pelo, Lavado':
        $precioTotal = 20;
        $cortePelo = 1;
        $lavado = 1;
        break;
    case 'Corte de pelo, Corte de uñas, Lavado':
        $precioTotal = 25;
        $cortePelo = 1;
        $corteUnas = 1;
        $lavado = 1;
        break;
    default:
        echo "Por favor, selecciona un servicio.";
        exit;
}


$verificar = "SELECT * FROM servicios WHERE Fecha = '$fecha' AND Hora = '$hora'";
$resultadoVerificacion = $conn->query($verificar);

if ($resultadoVerificacion->num_rows > 0) {
    header("Location: ../citaPeluqueriaExistente.html");
    exit;
}


$sqlAnimal = "SELECT ID FROM animal WHERE nombre = '$nombreAnimal' AND especie = '$animal'";
$result = $conn->query($sqlAnimal);

if ($result->num_rows > 0) {
    $animalID = $result->fetch_assoc()['ID'];
} else {
    echo "Animal no encontrado.";
    exit;
}

$sql = "INSERT INTO servicios (Fecha, Hora, Precio, Cortepelo, CorteUnas, Lavado, AnimalID) 
        VALUES ('$fecha', '$hora', '$precioTotal', '$cortePelo', '$corteUnas', '$lavado', '$animalID')";

if ($conn->query($sql) === TRUE) {
    header("Location: ../citaPeluqueriaReservada.html?precio=$precioTotal");
    exit;
} else {
    echo "Error al reservar la cita: " . $conn->error;
}

$conn->close();
?>
