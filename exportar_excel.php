<?php
session_start();
require_once 'config/database.php';

// Solo el administrador autenticado en dashboard.php puede exportar los registros
if (!isset($_SESSION['dashboard_auth']) || $_SESSION['dashboard_auth'] !== true) {
    http_response_code(403);
    die('No autorizado. Inicia sesión en el dashboard primero.');
}

// Verificar si se solicita formato CSV
$formato = isset($_GET['formato']) ? $_GET['formato'] : 'excel';

if ($formato === 'csv') {
    // Exportar como CSV con codificación UTF-8
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="registros_mayday.csv"');
    
    // BOM para UTF-8 (ayuda con Excel)
    echo "\xEF\xBB\xBF";
    
    echo "Nombre,Correo\n";
    
    $conn = getConnection();
    $sql = "SELECT nombre, correo FROM registros ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Escapar comillas y limpiar caracteres problemáticos
            $nombre = str_replace('"', '""', $row['nombre']);
            $correo = str_replace('"', '""', $row['correo']);
            echo "\"$nombre\",\"$correo\"\n";
        }
    }
    closeConnection($conn);
} else {
    // Exportar como Excel con codificación UTF-8
    header('Content-Type: application/vnd.ms-excel; charset=utf-8');
    header('Content-Disposition: attachment; filename="registros_mayday.xls"');
    
    // BOM para UTF-8
    echo "\xEF\xBB\xBF";
    
    echo "Nombre\tCorreo\n";
    
    $conn = getConnection();
    $sql = "SELECT nombre, correo FROM registros ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            // Limpiar caracteres problemáticos pero mantener acentos
            $nombre = str_replace(array("\t", "\n", "\r"), ' ', $row['nombre']);
            $correo = str_replace(array("\t", "\n", "\r"), ' ', $row['correo']);
            echo $nombre . "\t" . $correo . "\n";
        }
    }
    closeConnection($conn);
} 