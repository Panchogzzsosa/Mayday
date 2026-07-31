<?php
session_start();
$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : null;
$correo = isset($_SESSION['correo']) ? $_SESSION['correo'] : null;
// Leer configuración del botón personalizado
$boton_config_file = 'boton_config.json';
$boton_link = '';
$boton_texto = '';
if (file_exists($boton_config_file)) {
    $data = json_decode(file_get_contents($boton_config_file), true);
    $boton_link = $data['link'] ?? '';
    $boton_texto = $data['texto'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MAYDAY Registro</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="App">
    <div class="header-bar">
      <span class="mayday-neon">MAYDAY</span>
      <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú" style="display:none;">
        <svg width="32" height="32" viewBox="0 0 100 80" fill="#000">
          <rect width="100" height="15"></rect>
          <rect y="30" width="100" height="15"></rect>
          <rect y="60" width="100" height="15"></rect>
        </svg>
      </button>
      <div class="header-links" id="headerLinks">
        <?php if ($nombre): ?>
          <!-- SOLO EN MÓVIL: Botón de INICIO arriba de MURO DE REGISTRO -->
          <a href="index.php" class="header-link header-link-inicio-movil">INICIO</a>
        <?php endif; ?>
        <a href="muro.php" class="header-link">MURO DE REGISTRO</a>
        <?php if ($nombre): ?>
          <div class="user-menu-container" style="position:relative; display:inline-block; margin-left:10px;">
            <button id="userMenuBtn" class="userMenuBtn" style="background:none; border:none; cursor:pointer; padding:0; vertical-align:middle;">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 8-4 8-4s8 0 8 4"/></svg>
            </button>
            <div id="userMenuDropdown" class="user-menu-dropdown" style="display:none; top:50px; right: -20px;">
              <div style="position:absolute; top:-14px; right:19px; width:0; height:0; border-left:12px solid transparent; border-right:12px solid transparent; border-bottom:14px solid #fff; z-index:100000;"></div>
              <div style="padding:16px 18px 10px 18px; border-bottom:1px solid #eee;">
                <div style="font-weight:bold; color:#e60000; font-size:1.1rem; margin-bottom:2px; font-family:'Impact',Arial,sans-serif;">Nombre:</div>
                <div style="margin-bottom:8px; color:#222; font-size:1rem; word-break:break-all;"> <?php echo htmlspecialchars($nombre); ?> </div>
                <div style="font-weight:bold; color:#e60000; font-size:1.1rem; margin-bottom:2px; font-family:'Impact',Arial,sans-serif;">Correo:</div>
                <div style="color:#222; font-size:1rem; word-break:break-all;"> <?php echo isset($_SESSION['correo']) ? htmlspecialchars($_SESSION['correo']) : 'No disponible'; ?> </div>
              </div>
              <a href="poster.php" style="display:block; padding:12px 18px; color:#e60000; text-decoration:none; font-weight:bold; font-family:'Impact',Arial,sans-serif; border-bottom:1px solid #eee;">Ver mi poster</a>
              <!-- <a href="cerrar_sesion.php" style="display:block; padding:12px 18px; color:#000; text-decoration:none; font-family:'Impact',Arial,sans-serif;">Cerrar sesión</a> -->
            </div>
          </div>
          <!-- Bottom sheet para móvil -->
          <div id="userBottomSheet" class="user-bottom-sheet">
            <div class="user-sheet-content" style="bottom: 120px;">
              <div class="user-sheet-icon">
                <svg width="48" height="48" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="18" cy="18" r="18" fill="#fff" fill-opacity="0.08"/>
                  <ellipse cx="18" cy="14" rx="7" ry="7" fill="#e60000" fill-opacity="0.9"/>
                  <ellipse cx="18" cy="28" rx="11" ry="6" fill="#e60000" fill-opacity="0.7"/>
                </svg>
              </div>
              <div class="user-sheet-nombre"><?php echo htmlspecialchars($nombre); ?></div>
              <div class="user-sheet-correo"><?php echo isset($_SESSION['correo']) ? htmlspecialchars($_SESSION['correo']) : 'No disponible'; ?></div>
              <a href="poster.php" class="user-sheet-btn">VER MI POSTER</a>
            </div>
            <div class="user-sheet-backdrop" id="userSheetBackdrop"></div>
          </div>
          <script>
            document.addEventListener('DOMContentLoaded', function() {
              var btn = document.getElementById('userMenuBtn');
              var dropdown = document.getElementById('userMenuDropdown');
              btn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
              });
              document.addEventListener('click', function() {
                dropdown.style.display = 'none';
              });
            });
          </script>
        <?php endif; ?>
      </div>
    </div>
    <div class="offcanvas-backdrop" id="offcanvasBackdrop"></div>
    <br>
    <br>
    <div class="main-title"><span id="main-title-highlight" class="main-title-text">MAYDAY YA DISPONIBLE</span></div>
    <div class="auth-container">
      <?php if (!$nombre): ?>
        <button class="big-btn" onclick="window.location.href='iniciar_sesion.php'">INICIAR SESION</button>
      <?php else: ?>
        <?php if ($boton_link && $boton_texto): ?>
          <a href="<?php echo htmlspecialchars($boton_link); ?>" class="big-btn" target="_blank" style="border:2.5px solid #e60000; color:#e60000; background:transparent; font-family:'Impact',Arial,sans-serif; font-size:2vw; font-weight:bold; letter-spacing:1.5px; text-align:center; display:block; margin:0 auto; max-width:420px; text-decoration:none; transition:background 0.2s, color 0.2s;">
            <?php echo htmlspecialchars($boton_texto); ?>
          </a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <?php
    // --- OBTENER LOS ÚLTIMOS 4 REGISTROS ---
    require_once 'config/database.php';
    $ultimos = [];
    $conn = getConnection();
    $sql = "SELECT id, nombre FROM registros ORDER BY id DESC LIMIT 6";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        $ultimos[] = $row;
      }
    }
    closeConnection($conn);
    ?>
    <div id="ultimos-registros">
      <div class="ultimos-title">ESTUVIERON ANTES DE MAYDAY:</div>
      <div class="ultimos-list ultimos-list-desktop">
        <?php
        $ultimos = array_reverse($ultimos); // Para mostrar del más antiguo al más nuevo
        $cols = [[],[],[]];
        foreach($ultimos as $i => $reg) {
          $col = $i % 3;
          $nombre = trim($reg['nombre']);
          $num = $reg['id'];
          $partes = explode(' ', $nombre);
          $primerNombre = $partes[0];
          $inicialApellido = isset($partes[1]) ? ' ' . strtoupper(substr($partes[1],0,1)).'.' : '';
          $nombreMostrar = $primerNombre . $inicialApellido;
          $cols[$col][] = "<div class='ultimos-item'><span class='ultimos-num'>#$num</span> <span class='ultimos-nombre'>$nombreMostrar</span></div>";
        }
        for($c=0;$c<3;$c++) {
          echo "<div class='ultimos-col'>".implode('', $cols[$c])."</div>";
        }
        ?>
      </div>
      <div class="ultimos-list ultimos-list-mobile">
        <?php
        foreach($ultimos as $reg) {
          $nombre = trim($reg['nombre']);
          $num = $reg['id'];
          $partes = explode(' ', $nombre);
          $primerNombre = $partes[0];
          $inicialApellido = isset($partes[1]) ? ' ' . strtoupper(substr($partes[1],0,1)).'.' : '';
          $nombreMostrar = $primerNombre . $inicialApellido;
          echo "<div class='ultimos-item'><span class='ultimos-num'>#$num</span> <span class='ultimos-nombre'>$nombreMostrar</span></div>";
        }
        ?>
      </div>
      <a href="muro.php" class="ultimos-ver">VER TODOS LOS REGISTROS</a>
    </div>
    <div id="mensaje" class="mensaje"><span class="icono"></span><span class="texto"></span><div class="barra-progreso"></div></div>
  </div>
  <script src="script.js"></script>
  <script>
    // Menú hamburguesa off-canvas para móvil
    document.addEventListener('DOMContentLoaded', function() {
      var menuToggle = document.getElementById('menuToggle');
      var headerLinks = document.getElementById('headerLinks');
      var backdrop = document.getElementById('offcanvasBackdrop');
      // Bottom sheet usuario móvil
      var userSheet = document.getElementById('userBottomSheet');
      function isMobile() { return window.innerWidth <= 700; }
      function closeMenu() {
        headerLinks.classList.remove('open');
        backdrop.classList.remove('show');
      }
      function openMenu() {
        headerLinks.classList.add('open');
        backdrop.classList.add('show');
        // Abrir bottom sheet usuario automáticamente en móvil
        if (isMobile() && userSheet) {
          setTimeout(function() {
            userSheet.classList.add('active');
          }, 300);
        }
      }
      function checkWidth() {
        if(window.innerWidth <= 700) {
          menuToggle.style.display = 'block';
          closeMenu();
        } else {
          menuToggle.style.display = 'none';
          headerLinks.classList.remove('open');
          headerLinks.style.transform = '';
          backdrop.classList.remove('show');
        }
      }
      checkWidth();
      window.addEventListener('resize', checkWidth);
      menuToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        if(headerLinks.classList.contains('open')) {
          closeMenu();
        } else {
          openMenu();
        }
      });
      backdrop.addEventListener('click', function() {
        closeMenu();
      });
      // Cierra el menú si se hace scroll o resize
      window.addEventListener('scroll', closeMenu);
      // Cierra el menú si se presiona ESC
      document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') closeMenu();
      });
    });
    // Bottom sheet usuario móvil
    document.addEventListener('DOMContentLoaded', function() {
      var userBtn = document.getElementById('userMenuBtn');
      var userSheet = document.getElementById('userBottomSheet');
      var closeSheet = document.getElementById('closeUserSheet');
      var backdrop = document.getElementById('userSheetBackdrop');
      function isMobile() {
        return window.innerWidth <= 700;
      }
      if (userBtn && userSheet && closeSheet && backdrop) {
        userBtn.addEventListener('click', function(e) {
          if (isMobile()) {
            e.preventDefault();
            userSheet.classList.add('active');
          }
        });
        closeSheet.addEventListener('click', function() {
          userSheet.classList.remove('active');
        });
        backdrop.addEventListener('click', function() {
          userSheet.classList.remove('active');
        });
      }
    });
  </script>
  <style>

    .mayday-neon:hover {
        color: #fff;
        cursor: pointer;
      }


    #ultimos-registros {
      width: 100vw;
      background: #000;
      padding-top: 2vw;
      padding-bottom: 2vw;
      box-shadow: 0 8px 32px #000a;
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 7vw;
      margin-bottom: 2vw;
    }
    .ultimos-title {
      color: #e60000;
      font-size: 3vw;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      margin-bottom: 1vw;
      letter-spacing: 2px;
      text-align: left;
      width: 90vw;
    }
    .ultimos-list {
      display: flex;
      width: 90vw;
      justify-content: space-between;
      margin-bottom: 2vw;
      margin: 0 auto;
    }
    .ultimos-col {
      display: flex;
      flex-direction: column;
      gap: 1vw;
      min-width: 180px;
      text-align: center;
    }
    .ultimos-item {
      color: #fff;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      margin-bottom: 0.5vw;
      text-align: center;
      font-size: 3.5vw;
      white-space: nowrap;
    }
    .ultimos-num {
      font-weight: bold;
      color: #fff;
    }
    .ultimos-nombre {
      font-weight: bold;
      color: #fff;
    }
    .ultimos-ver {
      color: #e60000;
      font-size: 2vw;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      text-align: center;
      margin-top: 3vw;
      text-decoration: none;
      display: block;
      letter-spacing: 1px;
      transition: color 0.2s;
    }
    .ultimos-ver:hover {
      color: #fff;
      text-shadow: 0 0 8px #e60000;
    }
    .ultimos-list-desktop { display: flex; }
    .ultimos-list-mobile { display: none; }
    @media (max-width: 600px) {
      .ultimos-title { font-size: 1.4rem; margin-bottom: 4vw; }
      .ultimos-item { font-size: 1.5rem; }
      .ultimos-ver { font-size: 1.1rem; margin-top: 7vw; }
      .ultimos-list-desktop { display: none; }
      .ultimos-list-mobile {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 6vw 4vw;
        width: 98vw;
        margin: 0 auto;
      }

      .ultimos-title{
        text-align: center;
      }
      .main-title-text {
        font-size: 4.5rem !important;
        line-height: 1.1 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        display: block !important;
      }
      .main-title {
        margin-top: 2vw !important;
      }
      .auth-container {
        margin-top: 2vw !important;
      }
      #ultimos-registros {
        margin-top: 4vw !important;
      }
    }
    /* Bottom sheet usuario móvil */
    .user-bottom-sheet {
      display: none;
    }
    @media (max-width: 700px) {
      html, body {
        height: auto !important;
        min-height: 110vh !important;
        overflow-y: auto !important;
      }
      .user-bottom-sheet {
        display: block;
        position: fixed;
        left: 0; right: 0; bottom: 0; top: 0;
        z-index: 10000;
        pointer-events: none;
      }
      .user-sheet-content {
        position: fixed;
        left: 0; right: 0; bottom: 0;
        background: #fff;
        border-radius: 18px 18px 0 0;
        box-shadow: 0 -8px 40px #0008;
        padding: 32px 18px 28px 18px;
        min-height: 260px;
        max-width: 98vw;
        margin: 0 auto;
        transform: translateY(100%);
        transition: transform 0.35s cubic-bezier(.4,0,.2,1);
        pointer-events: auto;
        text-align: center;
      }
      .user-bottom-sheet.active .user-sheet-content {
        transform: translateY(0);
      }
      .user-sheet-backdrop {
        position: fixed;
        left: 0; right: 0; top: 0; bottom: 0;
        background: rgba(0,0,0,0.45);
        z-index: 1;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
      }
      .user-bottom-sheet.active .user-sheet-backdrop {
        opacity: 1;
        pointer-events: auto;
      }
      .user-sheet-icon {
        margin-bottom: 10px;
      }
      .user-sheet-nombre {
        font-family: 'Impact', Arial, sans-serif;
        font-size: 2rem;
        color: #e60000;
        font-weight: bold;
        margin-bottom: 8px;
        margin-top: 8px;
      }
      .user-sheet-correo {
        font-family: Arial, sans-serif;
        font-size: 1.1rem;
        color: #222;
        margin-bottom: 22px;
        word-break: break-all;
      }
      .user-sheet-close {
        position: absolute;
        right: 18px;
        top: 12px;
        background: none;
        border: none;
        font-size: 2rem;
        color: #e60000;
        cursor: pointer;
        z-index: 2;
      }
      .user-menu-dropdown {
        display: none !important;
      }
      .user-sheet-backdrop {
        display: none !important;
      }
      .userMenuBtn {
        display: none !important;
      }
      .big-btn {
        font-size: 1.6rem !important;
        padding: 18px 0 !important;
      }
      .main-title {
        margin-top: 2vw !important;
      }
      .auth-container {
        margin-top: 2vw !important;
      }
      #ultimos-registros {
        margin-top: 4vw !important;
      }
    }
    /* SOLO EN MÓVIL: Mostrar el botón de INICIO arriba de MURO DE REGISTRO en el menú hamburguesa */
    @media (max-width: 700px) {
      .header-link-inicio-movil {
        display: block !important;
        color: #e60000;
        font-family: 'Impact', Arial, sans-serif;
        font-size: 1.3rem;
        font-weight: bold;
        letter-spacing: 1.5px;
        text-align: left;
        margin-bottom: 10px;
        margin-top: 10px;
        text-decoration: none;
        padding: 10px 0 10px 0;
        border-bottom: 1px solid #eee;
        background: transparent;
        transition: color 0.2s;
      }
      /* Se elimina el hover para INICIO */
    }
    @media (min-width: 701px) {
      .header-link-inicio-movil {
        display: none !important;
      }
    }
  </style>
</body>
</html> 