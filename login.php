<?php
header('Content-Type: application/json; charset=utf-8');
include 'conexion.php';

// Intentar decodificar el cuerpo JSON
$input = file_get_contents("php://input");
$data = json_decode($input, true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
    exit;
}

$query = "SELECT usuarios.id, usuarios.contraseña, usuarios.rol, doctores.id AS doctor_id 
          FROM usuarios 
          LEFT JOIN doctores ON usuarios.id = doctores.usuario_id 
          WHERE usuarios.email = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($id, $hashed_password, $rol, $doctor_id);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        $response = [
            "success" => true,
            "rol" => $rol,
            "id" => $id
        ];
        // Si el usuario es doctor, agregar el doctor_id
        if ($rol === 'doctor') {
            $response["doctor_id"] = $doctor_id;
        }
        echo json_encode($response);
    } else {
        echo json_encode(["success" => false, "message" => "Contraseña incorrecta"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Usuario no encontrado"]);
}

$stmt->close();
$conexion->close();
?>
