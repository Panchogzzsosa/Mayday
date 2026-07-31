<?php
session_start();
require_once 'config/database.php';

$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : null;
$correo = isset($_SESSION['correo']) ? $_SESSION['correo'] : null;

// Conexión a la base de datos
$conn = getConnection();
$sql = "SELECT nombre FROM registros ORDER BY id ASC";
$result = $conn->query($sql);
$registros = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $registros[] = $row['nombre'];
    }
}
closeConnection($conn);
// Calcular filas de 3 nombres
$perRow = 3;
$rows = array_chunk($registros, $perRow);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Muro de Registro</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="App">
    <div class="header-bar">
      <a href="index.php" class="texto-principal"><span class="mayday-neon">MAYDAY</span></a>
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
        <a href="muro.php" class="active">MURO DE REGISTRO</a>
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
                <div style="color:#222; font-size:1rem; word-break:break-all;"> <?php echo $correo ? htmlspecialchars($correo) : 'No disponible'; ?> </div>
              </div>
              <a href="poster.php" style="display:block; padding:12px 18px; color:#e60000; text-decoration:none; font-weight:bold; font-family:'Impact',Arial,sans-serif; border-bottom:1px solid #eee;">Ver mi poster</a>
            </div>
          </div>
          <!-- Bottom sheet para móvil -->
          <div id="userBottomSheet" class="user-bottom-sheet">
            <div class="user-sheet-content" style="bottom: 120px;">
              <button class="user-sheet-close" id="closeUserSheet">×</button>
              <div class="user-sheet-icon">
                <svg width="48" height="48" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="18" cy="18" r="18" fill="#fff" fill-opacity="0.08"/>
                  <ellipse cx="18" cy="14" rx="7" ry="7" fill="#e60000" fill-opacity="0.9"/>
                  <ellipse cx="18" cy="28" rx="11" ry="6" fill="#e60000" fill-opacity="0.7"/>
                </svg>
              </div>
              <div class="user-sheet-nombre"><?php echo htmlspecialchars($nombre); ?></div>
              <div class="user-sheet-correo"><?php echo $correo ? htmlspecialchars($correo) : 'No disponible'; ?></div>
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
  <div class="muro-title">MURO DE REGISTRO</div>
  <div class="muro-scroll" id="muroScroll">
    <div class="muro-grid">
      <?php $num = 1; foreach($registros as $nombre): ?>
        <?php
          $partes = explode(' ', trim($nombre));
          $primerNombre = $partes[0];
          $inicialApellido = isset($partes[1]) ? strtoupper(substr($partes[1],0,1)).'.' : '';
          $nombreMostrar = $primerNombre . ($inicialApellido ? ' ' . $inicialApellido : '');
          // Limitar a 10 caracteres y agregar '...'
          $nombreMostrar = (mb_strlen($nombreMostrar) > 10) ? mb_substr($nombreMostrar, 0, 10) . '...' : $nombreMostrar;
        ?>
        <div class="muro-nombre">#<?php echo $num++; ?> <?php echo htmlspecialchars($nombreMostrar); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div style="width:100vw; text-align:center; margin-top:2rem; margin-bottom:2rem; font-family:'Impact',Arial,sans-serif; font-size:1.5rem; color:#e60000; letter-spacing:1px;">
    <?php echo number_format(count($registros)); ?> personas aquí antes de mayday
  </div>
  <script>
let autoScroll = false;
const muro = document.getElementById('muroScroll');
function scrollDown() {
  if (autoScroll) {
    muro.scrollTop += 1;
    if (muro.scrollTop + muro.clientHeight >= muro.scrollHeight) {
      setTimeout(() => { muro.scrollTop = 0; }, 1000); // Reinicia al llegar abajo
    }
  }
}
let scrollInterval = setInterval(scrollDown, 20);

// Iniciar auto-scroll 3 segundos después de cargar la página
window.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => { autoScroll = true; }, 3000);
});

muro.addEventListener('mousedown', () => { autoScroll = false; });
muro.addEventListener('touchstart', () => { autoScroll = false; });
muro.addEventListener('wheel', () => { autoScroll = false; });

// Si el usuario deja de interactuar, vuelve a activar el auto-scroll después de 10 segundos
let userScrollTimeout;
function resetAutoScroll() {
  clearTimeout(userScrollTimeout);
  userScrollTimeout = setTimeout(() => { autoScroll = true; }, 10000);
}
muro.addEventListener('mouseup', resetAutoScroll);
muro.addEventListener('touchend', resetAutoScroll);
muro.addEventListener('mouseleave', resetAutoScroll);
muro.addEventListener('wheel', resetAutoScroll);
</script>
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
  .user-bottom-sheet {
    display: none;
  }

  .texto-principal{
    text-decoration: none;
  }
  .mayday-neon:hover {
    color: #fff;
  }

  /* Forzar visibilidad de los nombres en el muro */
  .muro-nombre {
    opacity: 1 !important;
    transform: none !important;
  }

  @media (max-width: 700px) {
    .muro-grid {
      display: grid !important;
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 6vw 4vw;
      width: 98vw;
      margin: 0 auto;
      justify-items: center;
    }
    .muro-nombre {
      font-size: 1.1rem;
      text-align: center;
      justify-self: center;
      opacity: 1 !important;
      transform: none !important;
    }
    .user-sheet-close {
      display: none !important;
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
    .user-sheet-btn {
      display: block;
      width: 100%;
      background: #e60000;
      color: #fff;
      font-family: 'Impact', Arial, sans-serif;
      font-size: 1.3rem;
      font-weight: bold;
      border: none;
      border-radius: 8px;
      padding: 16px 0;
      margin: 0 auto;
      text-align: center;
      text-decoration: none;
      letter-spacing: 1px;
      box-shadow: 0 2px 12px #e6000033;
      transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    }
    .user-sheet-btn:hover {
      background: #fff;
      color: #e60000;
      border: 2px solid #e60000;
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
    /* SOLO EN MÓVIL: Mostrar el botón de INICIO arriba de MURO DE REGISTRO en el menú hamburguesa */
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