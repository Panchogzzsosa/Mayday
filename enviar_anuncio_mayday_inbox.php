<?php
session_start();
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Solo el administrador autenticado en dashboard.php puede usar esta herramienta
if (!isset($_SESSION['dashboard_auth']) || $_SESSION['dashboard_auth'] !== true) {
    http_response_code(403);
    die('No autorizado. Inicia sesión en el dashboard primero.');
}

$secrets = require __DIR__ . '/config/secrets.php';

// Función para enviar correo ultra optimizado para bandeja principal
function enviarCorreoInbox($destinatario, $nombre_destinatario, $asunto, $contenido_html, $contenido_texto) {
    global $secrets;
    try {
        // Verificar que la imagen existe
        $imagen_path = 'img/Portada.jpeg';
        if (!file_exists($imagen_path)) {
            throw new Exception("La imagen $imagen_path no existe");
        }

        $phpmailer = new PHPMailer(true);

        // Configurar SMTP
        $phpmailer->isSMTP();
        $phpmailer->Host = $secrets['smtp']['host'];
        $phpmailer->SMTPAuth = true;
        $phpmailer->Username = $secrets['smtp']['username'];
        $phpmailer->Password = $secrets['smtp']['password'];
        $phpmailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $phpmailer->Port = $secrets['smtp']['port'];
        $phpmailer->CharSet = 'UTF-8';
        $phpmailer->Encoding = 'quoted-printable';
        
        // Configuraciones ULTRA agresivas para bandeja principal
        $phpmailer->XMailer = 'Personal Mailer';
        $phpmailer->Priority = 1; // Máxima prioridad
        $phpmailer->addCustomHeader('X-Priority', '1 (Highest)');
        $phpmailer->addCustomHeader('X-MSMail-Priority', 'High');
        $phpmailer->addCustomHeader('Importance', 'High');
        $phpmailer->addCustomHeader('X-Mailer', 'Personal Mailer');
        
        // Headers ULTRA anti-promociones
        $phpmailer->addCustomHeader('X-Auto-Response-Suppress', 'OOF, AutoReply');
        $phpmailer->addCustomHeader('Precedence', 'personal');
        $phpmailer->addCustomHeader('X-MSMail-Priority', 'High');
        $phpmailer->addCustomHeader('X-Priority', '1');
        $phpmailer->addCustomHeader('Importance', 'High');
        $phpmailer->addCustomHeader('X-Report-Abuse', 'Please report abuse here');
        $phpmailer->addCustomHeader('X-Report-Spam', 'Please report spam here');
        $phpmailer->addCustomHeader('List-Unsubscribe', '<mailto:day2k@mayday2k.com?subject=unsubscribe>');
        $phpmailer->addCustomHeader('List-Unsubscribe-Post', 'List-Unsubscribe=One-Click');
        
        // Configurar remitente personal
        $phpmailer->setFrom('day2k@mayday2k.com', 'day2k');
        
        // Configurar destinatario
        $phpmailer->addAddress($destinatario, $nombre_destinatario);
        
        // Configurar contenido
        $phpmailer->isHTML(true);
        $phpmailer->Subject = $asunto;
        $phpmailer->Body = $contenido_html;
        $phpmailer->AltBody = $contenido_texto;
        
        // Agregar imagen como adjunto embebido
        $phpmailer->addEmbeddedImage($imagen_path, 'mayday_portada', 'mayday_portada.jpeg');
        
        // Enviar correo
        return $phpmailer->send();
        
    } catch (Exception $e) {
        throw new Exception("Error enviando correo: " . $e->getMessage());
    }
}

// Función para obtener el contenido HTML ultra optimizado
function getEmailContent() {
    return '
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MAYDAY - Personal Message</title>
        <style>
            body {
                margin: 0;
                padding: 20px;
                font-family: "Arial", sans-serif;
                background: #ffffff;
                color: #000000;
                line-height: 1.6;
            }
            
            .container {
                max-width: 600px;
                margin: 0 auto;
                background: #ffffff;
                padding: 40px 20px;
            }
            
            .header-image {
                text-align: center;
                margin-top: 50px;
            }
            
            .header-image img {
                max-width: 500px;
                width: 100%;
                height: auto;
                border-radius: 5px;
            }
            
            .content {
                text-align: center;
            }
            
            .main-title {
                font-size: 2.5em;
                font-weight: bold;
                margin-bottom: 40px;
                color: #000000;
            }
            
            .message {
                font-size: 1.2em;
                margin: 25px 0;
                color: #333333;
            }
            
            .album-title {
                font-size: 1.8em;
                font-weight: bold;
                color: #000000;
                margin: 35px 0;
            }
            
            .tour-section {
                background: #f5f5f5;
                margin: 40px 0;
                padding: 25px;
                border-radius: 3px;
            }
            
            .tour-item {
                font-size: 1.2em;
                margin: 15px 0;
                color: #333333;
            }
            
            .exclusive-note {
                background: #e8e8e8;
                padding: 25px;
                border-radius: 3px;
                margin: 35px 0;
            }
            
            .exclusive-note p {
                margin: 0;
                font-weight: bold;
                color: #000000;
                font-size: 1.1em;
            }
            
            .signature {
                font-size: 1.3em;
                font-weight: bold;
                color: #000000;
                margin-top: 40px;
                text-align: right;
            }
            
            .footer {
                margin-top: 50px;
                text-align: center;
                color: #666666;
                font-size: 0.9em;
            }
            
            .personal-note {
                background: #f0f8ff;
                padding: 20px;
                border-left: 4px solid #0066cc;
                margin: 30px 0;
                text-align: left;
            }
            
            .personal-note p {
                margin: 0;
                font-style: italic;
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="content">
                <h1 class="main-title">GRACIAS POR ESTAR ANTES DE MAYDAY</h1>
                
                <div class="album-title">¥¥¥¥¥¥</div>
                
                <div class="message">
                    <p>HAY 1 SORPRESA PARA TI HOY EN YOUTUBE</p>
                </div>
                
                <div class="message">
                    <p>/// https://youtu.be/CftFN_lF01k /// ESTRENO FULL ALBUM</p>
                </div>
                
                <div class="message">
                    <p>te veo ahí</p>
                </div>
                <br>
                <br>
                <br>
                <div class="album-title">***¥***¥</div>
                <br>
                <br>
                <br>
                <div class="message">
                    <p>esto apenas comienza…</p>
                </div>
                
                <div class="tour-section">
                    <div class="tour-item">**/**/25 MAYDAY TOUR</div>
                    <div class="tour-item">**/**/25 MAYDAY MERCH</div>
                </div>
                
                <div class="exclusive-note">
                    <p>+++ habrá sorpresas exclusivas para quienes estaban antes de MAYDAY</p>
                </div>
                
                <div class="message">
                    <p>gracias por creer. espero disfrutes MAYDAY.</p>
                </div>
                
                <div class="signature">
                    - day2k
                </div>
                
                <div class="personal-note">
                    <p>Este es un mensaje personal, no marketing masivo. Gracias por tu apoyo.</p>
                </div>
            </div>
            
            <br>
            <br>
            <br>
            <br>
            <br>
            <div class="header-image">
                <img src="cid:mayday_portada" alt="MAYDAY - day2k">
            </div>
        </div>
    </body>
    </html>';
}

// Función para obtener el contenido de texto plano
function getTextContent() {
    return "GRACIAS POR ESTAR ANTES DE MAYDAY

¥¥¥¥¥¥

HAY 1 SORPRESA PARA TI HOY EN YOUTUBE 

/// https://youtu.be/CftFN_lF01k /// ESTRENO FULL ALBUM 

te veo ahí

***¥***¥

esto apenas comienza…

**/**/25 MAYDAY TOUR 
**/**/25 MAYDAY MERCH 
+++ habrá sorpresas exclusivas para quienes estaban antes de MAYDAY 

gracias por creer. espero disfrutes MAYDAY.

	- day2k

---
Este es un mensaje personal, no marketing masivo.";
}

// Función para enviar correos masivos
function enviarCorreosMasivos($asunto, $contenido_html, $contenido_texto) {
    try {
        require_once 'config/database.php';
        $conn = getConnection();
        
        if (!$conn) {
            throw new Exception("No se pudo conectar a la base de datos");
        }
        
        $sql = "SELECT nombre, correo FROM registros ORDER BY id DESC";
        $result = $conn->query($sql);
        
        if (!$result) {
            throw new Exception("Error en la consulta SQL: " . $conn->error);
        }
        
        $enviados = 0;
        $errores = [];
        $total = $result->num_rows;
        
        if ($total > 0) {
            while($row = $result->fetch_assoc()) {
                try {
                    enviarCorreoInbox(
                        $row['correo'],
                        $row['nombre'],
                        $asunto,
                        $contenido_html,
                        $contenido_texto
                    );
                    $enviados++;
                    
                    // Pausa más larga para evitar spam
                    usleep(2000000); // 2 segundos
                    
                } catch (Exception $e) {
                    $errores[] = [
                        'correo' => $row['correo'],
                        'nombre' => $row['nombre'],
                        'error' => $e->getMessage()
                    ];
                }
            }
        }
        
        closeConnection($conn);
        
        return [
            'enviados' => $enviados,
            'errores' => $errores,
            'total' => $total
        ];
        
    } catch (Exception $e) {
        if (isset($conn)) {
            closeConnection($conn);
        }
        throw new Exception("Error en envío masivo: " . $e->getMessage());
    }
}

// Función para enviar prueba
function enviarPrueba($correo_destino, $nombre_destino) {
    try {
        $asunto = "/// hoy se estrena MAYDAY ///";
        $contenido_html = getEmailContent();
        $contenido_texto = getTextContent();
        
        enviarCorreoInbox($correo_destino, $nombre_destino, $asunto, $contenido_html, $contenido_texto);
        
        return [
            'success' => true,
            'mensaje' => "Correo enviado exitosamente a $correo_destino"
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

// Procesar la solicitud
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Habilitar reporte de errores para debugging
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    $accion = $_POST['accion'] ?? '';
    
    try {
        switch ($accion) {
            case 'enviar_prueba':
                $correo = $_POST['correo'] ?? '';
                $nombre = $_POST['nombre'] ?? 'Usuario';
                $resultado = enviarPrueba($correo, $nombre);
                break;
                
            case 'verificar_db':
                require_once 'config/database.php';
                $conn = getConnection();
                if (!$conn) {
                    $resultado = ['success' => false, 'error' => 'No se pudo conectar a la base de datos'];
                } else {
                    $sql = "SELECT COUNT(*) as total FROM registros";
                    $result = $conn->query($sql);
                    if (!$result) {
                        $resultado = ['success' => false, 'error' => 'Error en consulta: ' . $conn->error];
                    } else {
                        $row = $result->fetch_assoc();
                        $resultado = [
                            'success' => true,
                            'total' => $row['total'],
                            'mensaje' => "Conexión exitosa. Total de registros: " . $row['total']
                        ];
                    }
                    closeConnection($conn);
                }
                break;
                
            case 'obtener_correos':
                require_once 'config/database.php';
                $conn = getConnection();
                if (!$conn) {
                    $resultado = ['success' => false, 'error' => 'No se pudo conectar a la base de datos'];
                } else {
                    $sql = "SELECT id, nombre, correo FROM registros ORDER BY id DESC";
                    $result = $conn->query($sql);
                    if (!$result) {
                        $resultado = ['success' => false, 'error' => 'Error en consulta: ' . $conn->error];
                    } else {
                        $correos = [];
                        while ($row = $result->fetch_assoc()) {
                            $correos[] = [
                                'id' => $row['id'],
                                'nombre' => $row['nombre'],
                                'correo' => $row['correo']
                            ];
                        }
                        $resultado = [
                            'success' => true,
                            'correos' => $correos,
                            'total' => count($correos)
                        ];
                    }
                    closeConnection($conn);
                }
                break;
                
            case 'enviar_masivo':
                $asunto = "/// hoy se estrena MAYDAY ///";
                $contenido_html = getEmailContent();
                $contenido_texto = getTextContent();
                $resultado_masivo = enviarCorreosMasivos($asunto, $contenido_html, $contenido_texto);
                $resultado = [
                    'success' => true,
                    'enviados' => $resultado_masivo['enviados'],
                    'errores' => $resultado_masivo['errores'],
                    'total' => $resultado_masivo['total']
                ];
                break;
                
            case 'enviar_individual':
                $correo = $_POST['correo'] ?? '';
                $nombre = $_POST['nombre'] ?? '';
                $asunto = "/// hoy se estrena MAYDAY ///";
                $contenido_html = getEmailContent();
                $contenido_texto = getTextContent();
                
                try {
                    enviarCorreoInbox($correo, $nombre, $asunto, $contenido_html, $contenido_texto);
                    $resultado = [
                        'success' => true,
                        'mensaje' => "✅ Enviado a: $correo ($nombre)"
                    ];
                } catch (Exception $e) {
                    $resultado = [
                        'success' => false,
                        'error' => "❌ Error enviando a $correo: " . $e->getMessage()
                    ];
                }
                break;
                
            default:
                $resultado = ['success' => false, 'error' => 'Acción no válida'];
        }
        
    } catch (Exception $e) {
        $resultado = ['success' => false, 'error' => $e->getMessage()];
    }
    
    // Asegurar que no hay salida antes del JSON
    if (ob_get_length()) ob_clean();
    
    header('Content-Type: application/json');
    header('Cache-Control: no-cache, must-revalidate');
    echo json_encode($resultado);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Anuncio MAYDAY - INBOX</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .section {
            margin: 30px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        
        .section h2 {
            color: #666;
            margin-top: 0;
        }
        
        button {
            background: #4ecdc4;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 10px 5px;
        }
        
        button:hover {
            background: #45b7d1;
        }
        
        button.danger {
            background: #e74c3c;
        }
        
        button.danger:hover {
            background: #c0392b;
        }
        
        input[type="email"], input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        
        .result {
            margin: 20px 0;
            padding: 15px;
            border-radius: 5px;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .image-preview {
            text-align: center;
            margin: 20px 0;
        }
        
        .image-preview img {
            max-width: 300px;
            height: auto;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .tips {
            background: #e8f4fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .tips h3 {
            color: #0066cc;
            margin-top: 0;
        }
        
        .tips ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        .tips li {
            margin: 5px 0;
        }
        
        .warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Enviar Anuncio MAYDAY - INBOX</h1>
        
        <div class="warning">
            <strong>⚠️ IMPORTANTE:</strong> Si aún llega a promociones, prueba estos pasos:
            <ol>
                <li>Pide a los destinatarios que marquen tu correo como "No es spam"</li>
                <li>Agrega day2k@mayday2k.com a sus contactos</li>
                <li>Responde a los correos para crear engagement</li>
                <li>Envía en horarios normales (10am-6pm)</li>
            </ol>
        </div>
        
        <div class="image-preview">
            <h3>📸 Imagen que se incluirá en el correo:</h3>
            <img src="img/Portada.jpeg" alt="MAYDAY - day2k">
        </div>
        
        <div class="tips">
            <h3>🚀 Configuraciones ULTRA para INBOX:</h3>
            <ul>
                <li>✅ Prioridad MÁXIMA configurada</li>
                <li>✅ Headers ultra personalizados</li>
                <li>✅ Remitente personal (day2k)</li>
                <li>✅ Sin elementos de marketing</li>
                <li>✅ Contenido personal y directo</li>
                <li>✅ Pausas de 2 segundos entre envíos</li>
                <li>✅ Encoding optimizado</li>
                <li>✅ Nota personal al final</li>
            </ul>
        </div>
        
        <div class="section">
            <h2>📧 Envío de Prueba</h2>
            <p>Envía una copia de prueba ultra optimizada para INBOX:</p>
            <form id="formPrueba">
                <input type="email" name="correo" placeholder="Correo de destino" required>
                <input type="text" name="nombre" placeholder="Nombre" value="Usuario" required>
                <button type="submit">Enviar Prueba</button>
            </form>
            <div id="resultadoPrueba"></div>
        </div>
        
        <div class="section">
            <h2>📊 Verificar Base de Datos</h2>
            <p>Verifica la conexión y cuenta de registros:</p>
            <button onclick="verificarDB()">Verificar DB</button>
            <div id="resultadoDB"></div>
        </div>
        
        <div class="section">
            <h2>📢 Envío Masivo</h2>
            <p>Envía el anuncio a todos los registros:</p>
            <button onclick="enviarMasivo()" class="danger">Enviar a Todos (Tradicional)</button>
            <div id="resultadoMasivo"></div>
        </div>
        
        <div class="section">
            <h2>🚀 Envío en Tiempo Real</h2>
            <p>Envía correos uno por uno con feedback en tiempo real:</p>
            <button onclick="iniciarEnvioTiempoReal()" class="danger">Iniciar Envío en Tiempo Real</button>
            <button onclick="detenerEnvio()" style="background: #666;">Detener Envío</button>
            <div id="progresoEnvio">
                <div id="estadoEnvio"></div>
                <div id="logEnvio" style="max-height: 300px; overflow-y: auto; background: #f8f9fa; padding: 10px; border-radius: 5px; margin-top: 10px;"></div>
            </div>
        </div>
        
        <div class="section">
            <h2>💡 Técnicas adicionales:</h2>
            <ul>
                <li>Envía desde una dirección personal, no genérica</li>
                <li>Incluye el nombre del destinatario en el asunto</li>
                <li>Usa un tono conversacional, no comercial</li>
                <li>Evita palabras como "oferta", "descuento", "gratis"</li>
                <li>Envía a menos de 50 personas por día</li>
            </ul>
        </div>
    </div>

    <script>
        // Función para enviar prueba
        document.getElementById('formPrueba').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('accion', 'enviar_prueba');
            
            fetch('enviar_anuncio_mayday_inbox.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const resultado = document.getElementById('resultadoPrueba');
                if (data.success) {
                    resultado.innerHTML = `<div class="result success">${data.mensaje}</div>`;
                } else {
                    resultado.innerHTML = `<div class="result error">Error: ${data.error}</div>`;
                }
            })
            .catch(error => {
                document.getElementById('resultadoPrueba').innerHTML = 
                    `<div class="result error">Error de conexión: ${error.message}</div>`;
            });
        });
        
        // Función para envío masivo
        function enviarMasivo() {
            if (!confirm('¿Estás seguro de que quieres enviar el anuncio a TODOS los registros? Esta acción no se puede deshacer.')) {
                return;
            }
            
            const resultado = document.getElementById('resultadoMasivo');
            resultado.innerHTML = '<div class="result">⏳ Enviando correos, por favor espera...</div>';
            
            const formData = new FormData();
            formData.append('accion', 'enviar_masivo');
            
            fetch('enviar_anuncio_mayday_inbox.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Respuesta del servidor:', text);
                        throw new Error('Respuesta no válida del servidor: ' + text.substring(0, 200));
                    }
                });
            })
            .then(data => {
                if (data.success) {
                    let erroresHtml = '';
                    if (data.errores && data.errores.length > 0) {
                        erroresHtml = '<div style="margin-top: 10px;"><strong>Errores:</strong><ul>';
                        data.errores.forEach(error => {
                            erroresHtml += `<li>${error.correo}: ${error.error}</li>`;
                        });
                        erroresHtml += '</ul></div>';
                    }
                    
                    resultado.innerHTML = `
                        <div class="result success">
                            <h3>✅ Envío Completado</h3>
                            <p><strong>Enviados:</strong> ${data.enviados}</p>
                            <p><strong>Total:</strong> ${data.total}</p>
                            <p><strong>Errores:</strong> ${data.errores ? data.errores.length : 0}</p>
                            ${erroresHtml}
                        </div>
                    `;
                } else {
                    resultado.innerHTML = `<div class="result error">Error: ${data.error}</div>`;
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                resultado.innerHTML = `<div class="result error">Error de conexión: ${error.message}</div>`;
            });
        }
        
        // Función para verificar base de datos
        function verificarDB() {
            const resultado = document.getElementById('resultadoDB');
            resultado.innerHTML = '<div class="result">⏳ Verificando conexión...</div>';
            
            const formData = new FormData();
            formData.append('accion', 'verificar_db');
            
            fetch('enviar_anuncio_mayday_inbox.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Respuesta del servidor:', text);
                        throw new Error('Respuesta no válida del servidor: ' + text.substring(0, 200));
                    }
                });
            })
            .then(data => {
                if (data.success) {
                    resultado.innerHTML = `<div class="result success">${data.mensaje}</div>`;
                } else {
                    resultado.innerHTML = `<div class="result error">Error: ${data.error}</div>`;
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                resultado.innerHTML = `<div class="result error">Error de conexión: ${error.message}</div>`;
            });
        }
        
        // Variables para el envío en tiempo real
        let correosPendientes = [];
        let indiceActual = 0;
        let enEnvio = false;
        let enviados = 0;
        let errores = 0;
        
        // Función para iniciar envío en tiempo real
        function iniciarEnvioTiempoReal() {
            if (!confirm('¿Estás seguro de que quieres enviar el anuncio a TODOS los registros en tiempo real?')) {
                return;
            }
            
            const estadoEnvio = document.getElementById('estadoEnvio');
            const logEnvio = document.getElementById('logEnvio');
            
            estadoEnvio.innerHTML = '⏳ Obteniendo lista de correos...';
            logEnvio.innerHTML = '';
            
            // Obtener lista de correos
            const formData = new FormData();
            formData.append('accion', 'obtener_correos');
            
            fetch('enviar_anuncio_mayday_inbox.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Respuesta no válida: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                if (data.success) {
                    correosPendientes = data.correos;
                    indiceActual = 0;
                    enviados = 0;
                    errores = 0;
                    enEnvio = true;
                    
                    estadoEnvio.innerHTML = `🚀 Iniciando envío a ${data.total} correos...`;
                    logEnvio.innerHTML = `<div style="color: #0066cc;">📋 Lista cargada: ${data.total} correos encontrados</div>`;
                    
                    // Iniciar envío
                    enviarSiguiente();
                } else {
                    estadoEnvio.innerHTML = `<div style="color: #e74c3c;">❌ Error: ${data.error}</div>`;
                }
            })
            .catch(error => {
                estadoEnvio.innerHTML = `<div style="color: #e74c3c;">❌ Error: ${error.message}</div>`;
            });
        }
        
        // Función para enviar el siguiente correo
        function enviarSiguiente() {
            if (!enEnvio || indiceActual >= correosPendientes.length) {
                finalizarEnvio();
                return;
            }
            
            const correo = correosPendientes[indiceActual];
            const estadoEnvio = document.getElementById('estadoEnvio');
            const logEnvio = document.getElementById('logEnvio');
            
            estadoEnvio.innerHTML = `📤 Enviando a ${indiceActual + 1}/${correosPendientes.length}: ${correo.correo}`;
            
            const formData = new FormData();
            formData.append('accion', 'enviar_individual');
            formData.append('correo', correo.correo);
            formData.append('nombre', correo.nombre);
            
            fetch('enviar_anuncio_mayday_inbox.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text().then(text => {
                try {
                    return JSON.parse(text);
                } catch (e) {
                    throw new Error('Respuesta no válida: ' + text.substring(0, 200));
                }
            }))
            .then(data => {
                const timestamp = new Date().toLocaleTimeString();
                
                if (data.success) {
                    enviados++;
                    logEnvio.innerHTML += `<div style="color: #27ae60; margin: 2px 0;">✅ [${timestamp}] ${data.mensaje}</div>`;
                } else {
                    errores++;
                    logEnvio.innerHTML += `<div style="color: #e74c3c; margin: 2px 0;">❌ [${timestamp}] ${data.error}</div>`;
                }
                
                // Auto-scroll al final
                logEnvio.scrollTop = logEnvio.scrollHeight;
                
                indiceActual++;
                
                // Continuar con el siguiente después de una pausa
                setTimeout(() => {
                    if (enEnvio) {
                        enviarSiguiente();
                    }
                }, 2000); // 2 segundos de pausa
            })
            .catch(error => {
                errores++;
                const timestamp = new Date().toLocaleTimeString();
                logEnvio.innerHTML += `<div style="color: #e74c3c; margin: 2px 0;">❌ [${timestamp}] Error: ${error.message}</div>`;
                logEnvio.scrollTop = logEnvio.scrollHeight;
                
                indiceActual++;
                setTimeout(() => {
                    if (enEnvio) {
                        enviarSiguiente();
                    }
                }, 2000);
            });
        }
        
        // Función para detener envío
        function detenerEnvio() {
            enEnvio = false;
            const estadoEnvio = document.getElementById('estadoEnvio');
            estadoEnvio.innerHTML = `<div style="color: #f39c12;">⏹️ Envío detenido por el usuario</div>`;
        }
        
        // Función para finalizar envío
        function finalizarEnvio() {
            enEnvio = false;
            const estadoEnvio = document.getElementById('estadoEnvio');
            const logEnvio = document.getElementById('logEnvio');
            
            estadoEnvio.innerHTML = `<div style="color: #27ae60;">✅ Envío completado</div>`;
            logEnvio.innerHTML += `<div style="color: #0066cc; font-weight: bold; margin-top: 10px; padding: 10px; background: #e8f4fd; border-radius: 5px;">
                📊 RESUMEN FINAL:<br>
                ✅ Enviados: ${enviados}<br>
                ❌ Errores: ${errores}<br>
                📧 Total procesados: ${indiceActual}
            </div>`;
            logEnvio.scrollTop = logEnvio.scrollHeight;
        }
    </script>
</body>
</html> 