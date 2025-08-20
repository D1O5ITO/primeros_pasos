<?php
$servidor = "192.168.190.128";  // IP del servidor Ubuntu
$usuario = "zea";               // Usuario creado en MySQL Ubuntu
$password = "Admin2025";        // Contraseña del usuario
$base_de_datos = "biblioteca_db";

try {
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_de_datos;port=3306", $usuario, $password);
    // Establecer modo de errores para lanzar excepciones
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ ¡Conexión exitosa a la base de datos!";
} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
}
?>
