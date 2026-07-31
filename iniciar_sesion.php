<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo_login'];
    $conn = getConnection();
    $sql = "SELECT id, nombre, correo FROM registros WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nombre, $correo_bd);
        $stmt->fetch();
        $_SESSION['nombre'] = $nombre;
        $_SESSION['numero_registro'] = $id;
        $_SESSION['correo'] = $correo_bd;
        $stmt->close();
        closeConnection($conn);
        header('Location: poster.php');
        exit;
    } else {
        $stmt->close();
        closeConnection($conn);
        $error = "Correo no encontrado. Regístrate primero.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - MAYDAY</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    body, html {
      height: 100%;
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #000 60%, #1a1a1a 100%);
    }
    .login-outer {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-box {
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
    .login-icon {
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
    .login-title {
      color: #fff;
      font-size: 2.2rem;
      font-family: 'Impact', Arial, sans-serif;
      margin-bottom: 8px;
      letter-spacing: 2px;
      text-align: center;
    }
    .login-subtitle {
      color: #e60000;
      font-size: 1.1rem;
      margin-bottom: 18px;
      text-align: center;
      font-family: Arial, sans-serif;
      opacity: 0.9;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .login-form {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
    }
    .login-form .input-field {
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
    .login-form .input-field:focus {
      border: 2.5px solid #fff;
      outline: none;
      box-shadow: 0 0 8px #e60000cc;
    }
    .login-form .submit-btn {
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
    .login-form .submit-btn:hover {
      background: linear-gradient(90deg, #fff 60%, #e60000 100%);
      color: #e60000;
      box-shadow: 0 0 20px #e60000cc;
      transform: scale(1.04);
    }
    .login-link {
      color: #fff;
      font-size: 1rem;
      text-align: center;
      text-decoration: none;
      font-family: Arial, sans-serif;
      display: inline;
      border-bottom: 2px solid transparent;
      transition: border-color 0.2s;
    }
    .login-link:hover {
      color: #fff;
      text-decoration: none;
      border-bottom: 2px solid #e60000;
    }
    .login-divider {
      width: 60%;
      height: 1.5px;
      background: linear-gradient(90deg, transparent, #e60000 60%, transparent);
      margin: 18px auto 10px auto;
      border: none;
      border-radius: 1px;
    }
    @media (max-width: 500px) {
      .login-box {
        padding: 18px 2vw 14px 2vw;
        min-width: 0;
      }
      .mayday-logo {
        font-size: 1.2rem;
      }
      .login-title {
        font-size: 1.1rem;
      }
      .login-form .input-field, .login-form .submit-btn {
        max-width: 95vw;
      }
    }
  </style>
</head>
<body>
  <div class="login-outer">
    <div class="login-box">
      <div class="login-icon">
        <!-- Ícono de usuario SVG -->
        <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="18" cy="18" r="18" fill="#fff" fill-opacity="0.08"/>
          <ellipse cx="18" cy="14" rx="7" ry="7" fill="#e60000" fill-opacity="0.9"/>
          <ellipse cx="18" cy="28" rx="11" ry="6" fill="#e60000" fill-opacity="0.7"/>
        </svg>
      </div>
      <div class="mayday-logo">MAYDAY</div>
      <hr class="login-divider" />
      <form class="login-form" id="loginForm" autocomplete="off" action="iniciar_sesion.php" method="POST">
        <?php if (!empty($error)) { echo '<div style="color:#e60000; font-weight:bold; margin-bottom:10px; text-align:center;">'.$error.'</div>'; } ?>
        <input class="input-field" name="correo_login" id="correo_login" type="email" required placeholder="CORREO ELECTRONICO">
        <button class="submit-btn" type="submit">INICIAR SESION</button>
      </form>
      <div class="login-link-wrap" style="margin-top:16px; text-align:center; font-size:1rem; font-family:Arial,sans-serif;">
        <span style="color:#e60000;">¿No tienes cuenta? </span>
        <a class="login-link" href="registrar.php">Regístrate aquí</a>
      </div>
    </div>
  </div>
  <a href="index.php" class="btn secondary btn-regresar">REGRESAR</a>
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
</body>
</html> 