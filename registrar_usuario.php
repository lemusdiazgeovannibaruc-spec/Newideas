<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Conexión a la base de datos
$host = "localhost";
$user = "root";
$password = "";
$dbname = "psicapp";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos: " . $conn->connect_error]);
    exit();
}

// Capturar los datos enviados desde el frontend
$nombre = $_POST['nombre'] ?? null;
$email = $_POST['email'] ?? null;
$telefono = $_POST['telefono'] ?? null;
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
$genero = $_POST['genero'] ?? null;
$direccion = $_POST['direccion'] ?? null;
$rol = $_POST['rol'] ?? null;
$contraseña = isset($_POST['contraseña']) ? password_hash($_POST['contraseña'], PASSWORD_BCRYPT) : null;
$foto_perfil_base64 = $_POST['foto_perfil_base64'] ?? null;

// Validar si es doctor y obtener datos adicionales
$especialidad = $rol === 'doctor' && isset($_POST['especialidad']) ? $_POST['especialidad'] : null;
$licencia = $rol === 'doctor' && isset($_POST['licencia']) ? $_POST['licencia'] : null;
$ubicacion = $rol === 'doctor' && isset($_POST['ubicacion']) ? $_POST['ubicacion'] : null;

// Insertar los datos básicos en la tabla `usuarios`
$consulta_usuario = "INSERT INTO usuarios (nombre, email, telefono, fecha_nacimiento, genero, direccion, foto_perfil, rol, contraseña, fecha_registro) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

if ($stmt = $conn->prepare($consulta_usuario)) {
    $stmt->bind_param("sssssssss", $nombre, $email, $telefono, $fecha_nacimiento, $genero, $direccion, $foto_perfil_base64, $rol, $contraseña);

    if ($stmt->execute()) {
        $usuario_id = $stmt->insert_id; // Obtener el ID del usuario recién insertado

        // Si el rol es doctor, insertar datos adicionales en la tabla `doctores`
        if ($rol === 'doctor') {
            $consulta_doctor = "INSERT INTO doctores (usuario_id, especialidad, licencia_medica, ubicacion) VALUES (?, ?, ?, ?)";

            if ($stmt_doctor = $conn->prepare($consulta_doctor)) {
                $stmt_doctor->bind_param("isss", $usuario_id, $especialidad, $licencia, $ubicacion);

                if ($stmt_doctor->execute()) {
                    echo json_encode(["message" => "Usuario y datos de doctor registrados exitosamente"]);
                } else {
                    echo json_encode(["error" => "Error al registrar datos de doctor: " . $stmt_doctor->error]);
                }

                $stmt_doctor->close();
            } else {
                echo json_encode(["error" => "Error al preparar consulta para doctores: " . $conn->error]);
            }
        } else {
            echo json_encode(["message" => "Usuario registrado exitosamente"]);
        }
    } else {
        echo json_encode(["error" => "Error al registrar usuario: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "Error al preparar consulta para usuarios: " . $conn->error]);
}

$conn->close();
?>
