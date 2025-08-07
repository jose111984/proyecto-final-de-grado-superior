<?php
session_start();
include 'conexion.php';

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if (!isset($_SESSION['usuario_id'])) {
    die("No se ha iniciado sesión. Por favor, inicia sesión para continuar.");
}

$usuario_id = $_SESSION['usuario_id'];


$conn->begin_transaction();

try {

    $animal_ids = [];
    $sql = "SELECT ID FROM animal WHERE usuariosID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $animal_ids[] = $row['ID'];
    }
    $stmt->close();
    
    if (!empty($animal_ids)) {
        $placeholders = implode(',', array_fill(0, count($animal_ids), '?'));
        $types = str_repeat('i', count($animal_ids));    
        $sql = "DELETE FROM servicios WHERE AnimalID IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$animal_ids);
        $stmt->execute();
        $stmt->close();
        $sql = "DELETE FROM reserva WHERE AnimalID IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$animal_ids);
        $stmt->execute();
        $stmt->close();  
        $sql = "DELETE FROM animal WHERE ID IN ($placeholders)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$animal_ids);
        $stmt->execute();
        $stmt->close();
    }
    $sql = "DELETE FROM usuarios WHERE ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $stmt->close();  
    $conn->commit();
    header("Location: ../registro_eliminado.html");
    exit();
} catch (Exception $e) {
    $conn->rollback();
    echo "Error al eliminar el registro: " . $e->getMessage();
}

$conn->close();
?>
