<?php
session_start();

include '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['email'])) {
    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];

    $sql = "SELECT cliente_id, nombre, password FROM Clientes WHERE email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verificar contraseña encriptada
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['cliente_id'];
            $_SESSION['nombre'] = $row['nombre'];
            
            echo json_encode([
                "success" => true, 
                "message" => "Bienvenido " . $row['nombre'],
                "user" => $row['nombre']
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "Contraseña incorrecta."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Usuario no encontrado."]);
    }
}
$conn->close();
?>