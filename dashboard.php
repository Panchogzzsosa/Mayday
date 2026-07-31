<?php
session_start();
require_once 'config/brevo_mailer.php';
$secrets = require __DIR__ . '/config/secrets.php';

// Si ya está autenticado, no volver a pedir contraseña
if (isset($_SESSION['dashboard_auth']) && $_SESSION['dashboard_auth'] === true) {
    $autenticado = true;
} else {
    $autenticado = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['logout'])) {
        $password = $_POST['password'] ?? '';
        if ($password === $secrets['dashboard_password']) {
            $_SESSION['dashboard_auth'] = true;
            $autenticado = true;
        } else {
            $error = 'Contraseña incorrecta';
        }
    }
}

// Variables para correos masivos
$mensaje_correos = '';
$tipo_mensaje_correos = '';

// Probar conexión SMTP
if (isset($_POST['probar_conexion']) && $autenticado) {
    try {
        $brevo = new BrevoMailer();
        $brevo->probarConexion();
        $mensaje_correos = "✅ Conexión SMTP exitosa con Brevo";
        $tipo_mensaje_correos = 'exito';
    } catch (Exception $e) {
        $mensaje_correos = "❌ Error de conexión: " . $e->getMessage();
        $tipo_mensaje_correos = 'error';
    }
}

// Enviar correo de prueba
if (isset($_POST['enviar_prueba']) && $autenticado) {
    try {
        $brevo = new BrevoMailer();
        $asunto = "Prueba de correo - MAYDAY";
        $contenido_html = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <h2 style='color: #e60000;'>🎉 ¡Prueba de correo exitosa!</h2>
            <p>Este es un correo de prueba para verificar que la configuración de Brevo está funcionando correctamente.</p>
            <p>Fecha y hora: " . date('d/m/Y H:i:s') . "</p>
            <hr>
            <p style='font-size: 12px; color: #666;'>Este correo fue enviado desde el sistema MAYDAY usando Brevo SMTP.</p>
        </div>";
        
        // Enviar a una dirección de prueba (puedes cambiar esto)
        $email_prueba = "franciscogzz03@gmail.com";
        $brevo->enviarCorreo($email_prueba, "Usuario de Prueba", $asunto, $contenido_html);
        $mensaje_correos = "✅ Correo de prueba enviado exitosamente a " . $email_prueba;
        $tipo_mensaje_correos = 'exito';
    } catch (Exception $e) {
        $mensaje_correos = "❌ Error enviando correo de prueba: " . $e->getMessage();
        $tipo_mensaje_correos = 'error';
    }
}

// Enviar correos masivos
if (isset($_POST['enviar_masivos']) && $autenticado) {
    $asunto = $_POST['asunto'] ?? 'Mensaje desde MAYDAY';
    $contenido_html = $_POST['contenido_html'] ?? '';
    $contenido_texto = $_POST['contenido_texto'] ?? '';
    
    if (empty($contenido_html)) {
        $mensaje_correos = "❌ El contenido del correo no puede estar vacío";
        $tipo_mensaje_correos = 'error';
    } else {
        try {
            $brevo = new BrevoMailer();
            $resultado = $brevo->enviarCorreosMasivos($asunto, $contenido_html, $contenido_texto);
            
            $mensaje_correos = "✅ Envío masivo completado:<br>";
            $mensaje_correos .= "📧 Correos enviados: " . $resultado['enviados'] . "<br>";
            $mensaje_correos .= "📊 Total de registros: " . $resultado['total'] . "<br>";
            
            if (!empty($resultado['errores'])) {
                $mensaje_correos .= "❌ Errores: " . count($resultado['errores']);
            }
            
            $tipo_mensaje_correos = 'exito';
        } catch (Exception $e) {
            $mensaje_correos = "❌ Error en envío masivo: " . $e->getMessage();
            $tipo_mensaje_correos = 'error';
        }
    }
}

// Guardar configuración del botón personalizado
$boton_config_file = 'boton_config.json';
$boton_link = '';
$boton_texto = '';
if (file_exists($boton_config_file)) {
    $data = json_decode(file_get_contents($boton_config_file), true);
    $boton_link = $data['link'] ?? '';
    $boton_texto = $data['texto'] ?? '';
}
if (isset($_POST['guardar_boton'])) {
    $boton_link = trim($_POST['boton_link'] ?? '');
    $boton_texto = trim($_POST['boton_texto'] ?? '');
    $resultado = @file_put_contents($boton_config_file, json_encode(['link' => $boton_link, 'texto' => $boton_texto]));
    if ($resultado === false) {
        $mensaje_boton = '<span style="color:#fff;background:#e60000;padding:6px 12px;border-radius:6px;">Error: No se pudo guardar el archivo. Verifica permisos de escritura en la carpeta.</span>';
    } else {
        $mensaje_boton = '¡Botón personalizado guardado!';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - MAYDAY</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { background: linear-gradient(135deg, #000 60%, #1a1a1a 100%); color: #fff; font-family: Arial, sans-serif; margin:0; }
        .navbar { width: 100vw; background: #111; border-bottom: 2.5px solid #e60000; box-shadow: 0 2px 16px #e6000033; padding: 0; margin-bottom: 32px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 100; }
        .navbar-logo { color: #e60000; font-family: 'Impact', Arial, sans-serif; font-size: 2rem; letter-spacing: 3px; padding: 18px 32px; text-shadow: 0 0 8px #e60000cc; }
        .navbar-actions { display: flex; align-items: center; gap: 18px; padding-right: 32px; }
        .dashboard-container { max-width: 900px; margin: 40px auto 0 auto; background: #181818; border-radius: 18px; box-shadow: 0 8px 40px #e6000055, 0 0 0 4px #e60000cc; padding: 38px 32px 28px 32px; border: 1.5px solid #e60000; }
        .dashboard-title { color: #e60000; font-size: 2rem; text-align: center; margin-bottom: 24px; font-family: 'Impact', Arial, sans-serif; letter-spacing: 2px; }
        .dashboard-form { display: flex; flex-direction: column; align-items: center; gap: 16px; }
        .dashboard-form input[type="password"] { padding: 10px; border-radius: 6px; border: 2px solid #e60000; background: #000; color: #fff; font-size: 1.1rem; text-align: center; font-family: 'Impact', Arial, sans-serif; }
        .dashboard-form button { background: linear-gradient(90deg, #e60000 60%, #ff3333 100%); color: #fff; border: none; border-radius: 6px; padding: 12px 32px; font-size: 1.1rem; cursor: pointer; font-family: 'Impact', Arial, sans-serif; letter-spacing: 1.5px; box-shadow: 0 2px 12px #e6000033; transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s; }
        .dashboard-form button:hover { background: linear-gradient(90deg, #fff 60%, #e60000 100%); color: #e60000; box-shadow: 0 0 20px #e60000cc; transform: scale(1.04); }
        .error-msg { color: #e60000; text-align: center; margin-bottom: 10px; }
        .dashboard-table-wrap { overflow-x: auto; margin-top: 24px; }
        table { width: 100%; border-collapse: collapse; background: #111; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 12px #e6000033; }
        th, td { padding: 14px 10px; border-bottom: 1px solid #333; text-align: left; font-size: 1.05rem; }
        th { color: #e60000; font-family: 'Impact', Arial, sans-serif; font-size: 1.1rem; background: #181818; letter-spacing: 1px; }
        tr:last-child td { border-bottom: none; }
        .btn-excel {
            background: linear-gradient(90deg, #e60000 60%, #ff3333 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 24px;
            font-size: 1rem;
            font-family: 'Impact', Arial, sans-serif;
            font-weight: bold;
            letter-spacing: 1.5px;
            cursor: pointer;
            margin-bottom: 18px;
            margin-right: 10px;
            box-shadow: 0 2px 12px #e6000033;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s;
            text-decoration: none;
        }
        .btn-excel:hover { background: linear-gradient(90deg, #fff 60%, #e60000 100%); color: #e60000; box-shadow: 0 0 20px #e60000cc; transform: scale(1.04); }
        .btn-logout { background: #222; color: #e60000; border: 1.5px solid #e60000; border-radius: 6px; padding: 10px 18px; font-size: 1rem; font-family: 'Impact', Arial, sans-serif; letter-spacing: 1px; cursor: pointer; transition: background 0.2s, color 0.2s; }
        .btn-logout:hover { background: #e60000; color: #fff; }
        .boton-config-box { background: #222; border: 1.5px solid #e60000; border-radius: 10px; padding: 22px 18px 18px 18px; margin-bottom: 32px; max-width: 500px; margin-left:auto; margin-right:auto; box-shadow: 0 2px 12px #e6000033; }
        .boton-config-title { color: #e60000; font-family: 'Impact', Arial, sans-serif; font-size: 1.3rem; margin-bottom: 10px; text-align:center; }
        .boton-config-form { display: flex; flex-direction: column; gap: 12px; }
        .boton-config-form label { color: #fff; font-size: 1rem; font-family: Arial, sans-serif; }
        .boton-config-form input[type='text'] { padding: 8px; border-radius: 6px; border: 1.5px solid #e60000; background: #000; color: #fff; font-size: 1rem; font-family: Arial, sans-serif; }
        .boton-config-form button { background: #e60000; color: #fff; border: none; border-radius: 6px; padding: 10px 18px; font-size: 1rem; font-family: 'Impact', Arial, sans-serif; letter-spacing: 1px; cursor: pointer; margin-top: 8px; }
        .boton-config-form button:hover { background: #fff; color: #e60000; }
        .boton-preview { margin-top: 18px; text-align: center; }
        .boton-personalizado { background: linear-gradient(90deg, #e60000 60%, #ff3333 100%); color: #fff; border: none; border-radius: 6px; padding: 14px 32px; font-size: 1.2rem; font-family: 'Impact', Arial, sans-serif; font-weight: bold; letter-spacing: 2px; cursor: pointer; box-shadow: 0 2px 12px #e6000033; transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s; text-decoration:none; display:inline-block; }
        .boton-personalizado:hover { background: linear-gradient(90deg, #fff 60%, #e60000 100%); color: #e60000; box-shadow: 0 0 20px #e60000cc; transform: scale(1.04); }
        .mensaje-boton { color: #e60000; text-align: center; margin-bottom: 10px; font-weight:bold; }
        
        /* Estilos para correos masivos */
        .mensaje-correos {
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .mensaje-correos.exito {
            background: rgba(0, 255, 0, 0.1);
            border-color: #00ff00;
            color: #00ff00;
        }
        
        .mensaje-correos.error {
            background: rgba(255, 0, 0, 0.1);
            border-color: #ff0000;
            color: #ff6666;
        }
        
        .seccion-correos {
            margin: 30px 0;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }
        
        .btn-correo {
            background: linear-gradient(45deg, #0066cc, #0099ff);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
            transition: all 0.3s;
        }
        
        .btn-correo:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 102, 204, 0.3);
        }
        
        .btn-masivo {
            background: linear-gradient(45deg, #cc6600, #ff9933);
        }
        
        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #333;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 14px;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .stats-correos {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            text-align: center;
        }
        
        .stat-item-correos {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 8px;
            flex: 1;
            margin: 0 10px;
        }
        
        .stat-number-correos {
            font-size: 24px;
            font-weight: bold;
            color: #e60000;
        }
        
        @media (max-width: 700px) { .dashboard-container { padding: 12px 2vw 10px 2vw; } .navbar-logo { font-size: 1.2rem; padding: 12px 10px; } .navbar-actions { padding-right: 10px; } }
    </style>
</head>
<body>
<div class="navbar">
    <div class="navbar-logo">MAYDAY</div>
    <div class="navbar-actions">
        <?php if (isset($_SESSION['dashboard_auth']) && $_SESSION['dashboard_auth'] === true): ?>
            <a href="#config-boton" class="btn-excel" style="margin-bottom:0;">Botón personalizado</a>
            <a href="#descargar-excel" class="btn-excel" style="margin-bottom:0;">Descargar Excel</a>
            <a href="#correos-masivos" class="btn-excel" style="margin-bottom:0;">📧 Correos Masivos</a>
            <form method="post" action="dashboard.php" style="display:inline; margin-left:10px;">
                <button class="btn-logout" name="logout" value="1" type="submit">Cerrar sesión</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<div class="dashboard-container">
    <div class="dashboard-title">Dashboard de Registros</div>
    <?php
    // Cerrar sesión
    if (isset($_POST['logout'])) {
        session_destroy();
        header('Location: dashboard.php');
        exit;
    }
    ?>
    <?php if (!$autenticado): ?>
        <?php if (!empty($error)) echo '<div class="error-msg">'.$error.'</div>'; ?>
        <form class="dashboard-form" method="POST">
            <input type="password" name="password" placeholder="Contraseña" required autofocus>
            <button type="submit">Entrar</button>
        </form>
    <?php else: ?>
        <div id="config-boton" class="boton-config-box">
            <div class="boton-config-title">Configura el botón personalizado de la página principal</div>
            <?php if (!empty($mensaje_boton)) echo '<div class="mensaje-boton">'.$mensaje_boton.'</div>'; ?>
            <form class="boton-config-form" method="post" autocomplete="off">
                <label for="boton_link">Link del botón:</label>
                <input type="text" id="boton_link" name="boton_link" value="<?php echo htmlspecialchars($boton_link); ?>" placeholder="https://tulink.com" required>
                <label for="boton_texto">Texto del botón:</label>
                <input type="text" id="boton_texto" name="boton_texto" value="<?php echo htmlspecialchars($boton_texto); ?>" placeholder="Texto que se mostrará" required>
                <button type="submit" name="guardar_boton">Guardar</button>
            </form>
            <div class="boton-preview">
                <span>Vista previa:</span><br>
                <a href="<?php echo htmlspecialchars($boton_link); ?>" class="boton-personalizado" target="_blank"><?php echo htmlspecialchars($boton_texto); ?></a>
            </div>
        </div>
        <div id="descargar-excel" style="display:none;">
            <div style="text-align: center; margin-bottom: 20px;">
                <h3 style="color: #e60000; font-family: 'Impact', Arial, sans-serif; margin-bottom: 15px;">Descargar Registros</h3>
                <p style="color: #ccc; margin-bottom: 20px;">Elige el formato que prefieras para descargar los registros:</p>
            </div>
            <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
                <a href="exportar_excel.php" class="btn-excel" style="text-decoration: none; display: inline-block;">
                    📊 Descargar Excel
                </a>
                <a href="exportar_excel.php?formato=csv" class="btn-excel" style="text-decoration: none; display: inline-block; background: linear-gradient(90deg, #00a800 60%, #00cc00 100%);">
                    📄 Descargar CSV
                </a>
            </div>
            <div style="margin-top: 15px; text-align: center;">
                <small style="color: #888;">
                    💡 <strong>CSV:</strong> Mejor para acentos y caracteres especiales<br>
                    💡 <strong>Excel:</strong> Formato tradicional de Excel
                </small>
            </div>
        </div>
        <div class="dashboard-table-wrap" id="tabla-excel" style="display:none;">
            <table>
                <tr><th>Nombre</th><th>Correo</th></tr>
                <?php
                require_once 'config/database.php';
                
                // Conexión a la base de datos
                $conn = getConnection();
                $sql = "SELECT nombre, correo FROM registros ORDER BY id DESC";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<tr><td>'.htmlspecialchars($row['nombre']).'</td><td>'.htmlspecialchars($row['correo']).'</td></tr>';
                    }
                } else {
                    echo '<tr><td colspan="2">Sin registros</td></tr>';
                }
                closeConnection($conn);
                ?>
            </table>
        </div>
        
        <!-- Sección de Correos Masivos -->
        <div id="correos-masivos" class="seccion-correos" style="display:none;">
            <h3 style="color: #e60000; font-family: 'Impact', Arial, sans-serif; text-align: center; margin-bottom: 20px;">
                📧 Sistema de Correos Masivos - MAYDAY
            </h3>
            
            <?php if ($mensaje_correos): ?>
                <div class="mensaje-correos <?php echo $tipo_mensaje_correos; ?>">
                    <?php echo $mensaje_correos; ?>
                </div>
            <?php endif; ?>
            
            <!-- Estadísticas -->
            <?php
            $conn = getConnection();
            $sql_total = "SELECT COUNT(*) as total FROM registros";
            $result_total = $conn->query($sql_total);
            $total_registros = $result_total ? $result_total->fetch_assoc()['total'] : 0;
            closeConnection($conn);
            ?>
            
            <div class="stats-correos">
                <div class="stat-item-correos">
                    <div class="stat-number-correos"><?php echo $total_registros; ?></div>
                    <div>Total Registros</div>
                </div>
                <div class="stat-item-correos">
                    <div class="stat-number-correos">📧</div>
                    <div>Brevo SMTP</div>
                </div>
                <div class="stat-item-correos">
                    <div class="stat-number-correos">✅</div>
                    <div>Configurado</div>
                </div>
            </div>
            
            <!-- Sección de Pruebas -->
            <div style="margin: 30px 0; padding: 20px; background: rgba(255, 255, 255, 0.05); border-radius: 8px;">
                <h4 style="color: #e60000; margin-bottom: 15px;">🔧 Pruebas de Configuración</h4>
                <p style="color: #ccc; margin-bottom: 15px;">Prueba la conexión SMTP y envía un correo de prueba.</p>
                
                <form method="POST" style="display: inline;">
                    <button type="submit" name="probar_conexion" class="btn-correo">
                        🔍 Probar Conexión SMTP
                    </button>
                </form>
                
                <form method="POST" style="display: inline;">
                    <button type="submit" name="enviar_prueba" class="btn-correo">
                        📧 Enviar Correo de Prueba
                    </button>
                </form>
            </div>
            
            <!-- Sección de Envío Masivo -->
            <div style="margin: 30px 0; padding: 20px; background: rgba(255, 255, 255, 0.05); border-radius: 8px;">
                <h4 style="color: #e60000; margin-bottom: 15px;">📢 Envío de Correos Masivos</h4>
                <p style="color: #ccc; margin-bottom: 15px;">Envía correos a todos los registros en la base de datos.</p>
                
                <form method="POST">
                    <div>
                        <label for="asunto" style="color: #fff; display: block; margin-bottom: 5px;">Asunto del correo:</label>
                        <input type="text" id="asunto" name="asunto" value="Mensaje desde MAYDAY" required>
                    </div>
                    
                    <div>
                        <label for="contenido_html" style="color: #fff; display: block; margin-bottom: 5px;">Contenido HTML:</label>
                        <textarea id="contenido_html" name="contenido_html" placeholder="Escribe el contenido HTML del correo aquí..." required>
<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
    <h2 style='color: #e60000;'>🎉 ¡Hola desde MAYDAY!</h2>
    <p>Este es un correo masivo enviado desde el sistema MAYDAY.</p>
    <p>Fecha de envío: <?php echo date('d/m/Y H:i:s'); ?></p>
    <hr>
    <p style='font-size: 12px; color: #666;'>Este correo fue enviado automáticamente desde el sistema MAYDAY.</p>
</div>
                        </textarea>
                    </div>
                    
                    <div>
                        <label for="contenido_texto" style="color: #fff; display: block; margin-bottom: 5px;">Contenido de texto plano (opcional):</label>
                        <textarea id="contenido_texto" name="contenido_texto" placeholder="Versión de texto plano del correo...">
¡Hola desde MAYDAY!

Este es un correo masivo enviado desde el sistema MAYDAY.

Fecha de envío: <?php echo date('d/m/Y H:i:s'); ?>

---
Este correo fue enviado automáticamente desde el sistema MAYDAY.
                        </textarea>
                    </div>
                    
                    <button type="submit" name="enviar_masivos" class="btn-correo btn-masivo">
                        📢 Enviar a Todos los Registros (<?php echo $total_registros; ?>)
                    </button>
                </form>
            </div>
        </div>
        
        <script>
        // Mostrar solo la sección seleccionada
        document.addEventListener('DOMContentLoaded', function() {
            const btnBoton = document.querySelector('a[href="#config-boton"]');
            const btnExcel = document.querySelector('a[href="#descargar-excel"]');
            const btnCorreos = document.querySelector('a[href="#correos-masivos"]');
            const seccionBoton = document.getElementById('config-boton');
            const seccionExcel = document.getElementById('descargar-excel');
            const seccionCorreos = document.getElementById('correos-masivos');
            const tablaExcel = document.getElementById('tabla-excel');

            function mostrarBoton() {
                seccionBoton.style.display = '';
                seccionExcel.style.display = 'none';
                seccionCorreos.style.display = 'none';
                tablaExcel.style.display = 'none';
            }
            function mostrarExcel() {
                seccionBoton.style.display = 'none';
                seccionExcel.style.display = '';
                seccionCorreos.style.display = 'none';
                tablaExcel.style.display = '';
            }
            function mostrarCorreos() {
                seccionBoton.style.display = 'none';
                seccionExcel.style.display = 'none';
                seccionCorreos.style.display = '';
                tablaExcel.style.display = 'none';
            }
            btnBoton.addEventListener('click', function(e) {
                e.preventDefault();
                mostrarBoton();
            });
            btnExcel.addEventListener('click', function(e) {
                e.preventDefault();
                mostrarExcel();
            });
            btnCorreos.addEventListener('click', function(e) {
                e.preventDefault();
                mostrarCorreos();
            });
            // Mostrar solo la sección de botón al cargar
            mostrarBoton();
        });
        </script>
    <?php endif; ?>
</div>
</body>
</html> 