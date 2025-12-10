<?php
include '../includes/db.php';

// Recibir datos JSON del frontend
$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['email'])) {
    $nombre = $conn->real_escape_string($data['nombre']);
    $apellido = $conn->real_escape_string($data['apellido']);
    $direccion = $conn->real_escape_string($data['direccion']);
    $email = $conn->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT); // Encriptar contraseña

    // Verificar si el correo ya existe
    $checkEmail = $conn->query("SELECT cliente_id FROM Clientes WHERE email = '$email'");
    if($checkEmail->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Este correo ya está registrado."]);
        exit();
    }

    // Insertar nuevo cliente
    // Nota: cliente_id es AUTO_INCREMENT, no es necesario incluirlo
    $sql = "INSERT INTO Clientes (nombre, apellido, direccion, email, password) 
            VALUES ('$nombre', '$apellido', '$direccion', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Usuario registrado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
    }
}
$conn->close();
?>