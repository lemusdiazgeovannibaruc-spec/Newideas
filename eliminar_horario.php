<?php
header('Content-Type: application/json');

$horario_id = isset($_GET['horario_id']) ? intval($_GET['horario_id']) : 0;

if ($horario_id > 0) {
    $conn = new mysqli("localhost", "root", "", "psicapp");

    if ($conn->connect_error) {
        die(json_encode(["success" => false, "message" => "Error de conexión a la base de datos."]));
    }

    $stmt = $conn->prepare("DELETE FROM horarios_disponibles WHERE id = ?");
    $stmt->bind_param("i", $horario_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "No se pudo eliminar el horario."]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "ID de horario no válido."]);
}
?>
