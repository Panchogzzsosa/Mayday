<?php
// Configuración de la base de datos local
$secrets = require __DIR__ . '/secrets.php';
$servername = $secrets['db']['host'];
$username = $secrets['db']['username'];
$password = $secrets['db']['password'];
$dbname = $secrets['db']['dbname'];

// Crear conexión
function getConnection() {
    global $servername, $username, $password, $dbname;

    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Verificar conexión
    if ($conn->connect_error) {
        die("Conexión fallida: " . $conn->connect_error);
    }
    
    // Establecer charset
    $conn->set_charset("utf8mb4");
    
    return $conn;
}

// Función para cerrar conexión
function closeConnection($conn) {
    if ($conn) {
        $conn->close();
    }
}
?> 