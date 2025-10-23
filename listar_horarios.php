<?php
header('Content-Type: application/json');

$doctor_id = isset($_GET['doctor_id']) ? intval($_GET['doctor_id']) : 0;

if ($doctor_id > 0) {
    $conn = new mysqli("localhost", "root", "", "psicapp");

    if ($conn->connect_error) {
        die(json_encode(["success" => false, "message" => "Error de conexión a la base de datos."]));
    }

    $stmt = $conn->prepare("SELECT id, fecha, hora_inicio, hora_fin FROM horarios_disponibles WHERE doctor_id = ?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $horarios = [];
    while ($row = $result->fetch_assoc()) {
        $horarios[] = $row;
    }

    echo json_encode(["success" => true, "horarios" => $horarios]);

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "ID del doctor no válido."]);
}
?>
