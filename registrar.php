<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexión a la base de datos
    $conn = getConnection();
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    // Verificar si el correo ya está registrado
    $sql_check = "SELECT id FROM registros WHERE correo = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();
    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        closeConnection($conn);
        header('Location: iniciar_sesion.php');
        exit;
    }
    $stmt_check->close();
    // Insertar nuevo registro
    $sql = "INSERT INTO registros (nombre, correo) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nombre, $correo);
    if ($stmt->execute()) {
        $numero_registro = $stmt->insert_id;
        $_SESSION['nombre'] = $nombre;
        $_SESSION['numero_registro'] = $numero_registro;
        $_SESSION['correo'] = $correo;
        $stmt->close();
        closeConnection($conn);
        header('Location: poster.php');
        exit;
    } else {
        $stmt->close();
        closeConnection($conn);
        die("Error al registrar. Intenta de nuevo.");
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - MAYDAY</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #000 60%, #1a1a1a 100%);
      overflow: hidden;
    }
    .register-outer {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .register-box {
      background: #111;
      border-radius: 18px;
      box-shadow: 0 8px 40px #e6000055, 0 0 0 4px #e60000cc;
      padding: 38px 32px 28px 32px;
      display: flex;
      flex-direction: column;
      align-items: center;
      min-width: 340px;
      max-width: 95vw;
      position: relative;
      border: 1.5px solid #e60000;
      overflow: hidden;
    }
    .register-icon {
      margin-bottom: 10px;
      margin-top: -10px;
      width: 60px;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #e60000 60%, #fff 100%);
      border-radius: 50%;
      box-shadow: 0 0 18px #e60000cc;
    }
    .mayday-logo {
      color: #e60000;
      font-family: 'Impact', Arial, sans-serif;
      font-size: 2rem;
      letter-spacing: 3px;
      margin-bottom: 10px;
      text-shadow: 0 0 8px #e60000cc;
      text-align: center;
    }
    .register-divider {
      width: 60%;
      height: 1.5px;
      background: linear-gradient(90deg, transparent, #e60000 60%, transparent);
      margin: 18px auto 10px auto;
      border: none;
      border-radius: 1px;
    }
    .register-form {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
    }
    .register-form .input-field {
      width: 100%;
      max-width: 300px;
      font-size: 1.1rem;
      padding: 12px 10px;
      border: 2px solid #e60000;
      border-radius: 6px;
      background: #000;
      color: #e60000;
      font-family: 'Impact', Arial, sans-serif;
      text-align: center;
      letter-spacing: 1.5px;
      transition: border 0.2s, box-shadow 0.2s;
      box-shadow: 0 2px 8px #e6000011;
    }
    .register-form .input-field:focus {
      border: 2.5px solid #fff;
      outline: none;
      box-shadow: 0 0 8px #e60000cc;
    }
    .register-form .submit-btn {
      width: 100%;
      max-width: 300px;
      background: linear-gradient(90deg, #e60000 60%, #ff3333 100%);
      color: #fff;
      font-size: 1.2rem;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      text-transform: uppercase;
      border: none;
      border-radius: 6px;
      padding: 14px 0;
      cursor: pointer;
      letter-spacing: 2px;
      box-shadow: 0 2px 12px #e6000033;
      transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s;
      position: relative;
      overflow: hidden;
    }
    .register-form .submit-btn:hover {
      background: linear-gradient(90deg, #fff 60%, #e60000 100%);
      color: #e60000;
      box-shadow: 0 0 20px #e60000cc;
      transform: scale(1.04);
    }
    .register-link-wrap {
      margin-top: 16px;
      text-align: center;
      font-size: 1rem;
      font-family: Arial, sans-serif;
    }
    .register-link {
      color: #fff;
      font-size: 1rem;
      text-align: center;
      text-decoration: none;
      font-family: Arial, sans-serif;
      display: inline;
      border-bottom: 2px solid transparent;
      transition: border-color 0.2s;
    }
    .register-link:hover {
      color: #fff;
      text-decoration: none;
      border-bottom: 2px solid #e60000;
    }
    @media (max-width: 500px) {
      .register-box {
        padding: 18px 2vw 14px 2vw;
        min-width: 0;
      }
      .mayday-logo {
        font-size: 1.2rem;
      }
      .register-form .input-field, .register-form .submit-btn {
        max-width: 95vw;
      }
    }
    @media (max-width: 700px) {
      html, body {
        height: 100vh !important;
        min-height: 100vh !important;
        overflow: hidden !important;
      }
      .register-outer {
        min-height: 100vh !important;
        height: 100vh !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
      }
      .btn-regresar {
        left: 0 !important;
        right: 0 !important;
        bottom: 25px !important;
        width: 100vw !important;
        border-radius: 0 !important;
        text-align: center !important;
      }
    }

    /* Checkbox rojo cuando está marcado */
    input[type="checkbox"]:checked {
      accent-color: #e60000;
      /* Para navegadores que no soportan accent-color, fallback visual */
      box-shadow: 0 0 0 2px #e60000;
    }
  </style>
</head>
<body>
  <div class="main-container" style="position:relative; min-height:100vh;">
    <div class="register-outer">
      <div class="register-box">
        <div class="register-icon">
          <!-- Ícono de usuario SVG -->
          <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="18" cy="18" r="18" fill="#fff" fill-opacity="0.08"/>
            <ellipse cx="18" cy="14" rx="7" ry="7" fill="#e60000" fill-opacity="0.9"/>
            <ellipse cx="18" cy="28" rx="11" ry="6" fill="#e60000" fill-opacity="0.7"/>
          </svg>
        </div>
        <div class="mayday-logo">MAYDAY</div>
        <hr class="register-divider" />
        <form class="register-form" id="registroForm" autocomplete="off" action="registrar.php" method="POST">
          <input class="input-field" name="nombre" id="nombre" type="text" required placeholder="NOMBRE">
          <input class="input-field" name="correo" id="correo" type="email" required placeholder="CORREO ELECTRONICO">
          <div style="max-width:300px; margin:0 auto; text-align:left; font-size:0.82rem; color:#fff; font-family:Arial,sans-serif; margin-bottom:10px; line-height:1.1;">
            Al registrarte aceptas el <a href='Aviso de Privacidad - MAYDAY.pdf' target="_blank" style="color:#e60000; text-decoration:underline;">Aviso de Privacidad</a>
          </div>
          <button class="submit-btn" type="submit">REGISTRAME</button>
        </form>
        <div class="register-link-wrap">
          <span style="color:#e60000;">¿Ya tienes cuenta? </span>
          <a class="register-link" href="iniciar_sesion.php">Inicia sesión</a>
        </div>
      </div>
    </div>
    <a href="index.php" class="btn secondary btn-regresar">REGRESAR</a>
    <style>
      .btn-regresar {
        position: fixed;
        right: 18px;
        bottom: 18px;
        z-index: 9999;
        width: auto;
        min-width: 120px;
        text-align: center;
        border-radius: 8px;
        padding: 12px 32px;
        background: #111;
        color: #e60000;
        border: 2px solid #e60000;
        font-family: 'Impact',Arial,sans-serif;
        font-size: 1.1rem;
        font-weight: bold;
        box-shadow: 0 2px 12px #e6000033;
        transition: background 0.2s, color 0.2s;
      }
      @media (max-width: 700px) {
        .btn-regresar {
          left: 0 !important;
          right: 0 !important;
          bottom: 10px !important;
          width: 100vw !important;
          border-radius: 0 !important;
          min-width: 0 !important;
          padding: 14px 0 !important;
          background: #111 !important;
          color: #fff !important;
          font-size: 1.1rem !important;
        }
      }
    </style>
  </div>
<script>
  // Oculta el botón REGRESAR cuando un input está enfocado (teclado abierto)
  const btnRegresar = document.querySelector('.btn-regresar');
  const inputs = document.querySelectorAll('input');
  inputs.forEach(input => {
    input.addEventListener('focus', () => {
      btnRegresar.style.display = 'none';
    });
    input.addEventListener('blur', () => {
      btnRegresar.style.display = '';
    });
  });
</script>
</body>
</html> 