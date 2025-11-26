<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Crear usuario administrador
$nombre = "Administrador General";
$email = "admin@iglesia.com";
$password = "Admin123!"; // Cambia esta contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Insertar usuario
$query = "INSERT INTO usuarios (nombre_completo, email, password_hash, activo) 
          VALUES (?, ?, ?, 1)";
$stmt = $db->prepare($query);
$stmt->execute([$nombre, $email, $password_hash]);

$user_id = $db->lastInsertId();

// Asignar rol de Administrador General
$query = "INSERT INTO usuarios_roles (id_usuario, id_rol) 
          SELECT ?, id_rol FROM roles WHERE nombre = 'Administrador General (Presidente)'";
$stmt = $db->prepare($query);
$stmt->execute([$user_id]);

echo "Usuario administrador creado:<br>";
echo "Email: " . $email . "<br>";
echo "Password: " . $password . "<br>";
echo "¡Guarda estas credenciales!";
