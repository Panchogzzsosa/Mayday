<?php
session_start();
$nombre = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : null;
$numero = isset($_SESSION['numero_registro']) ? $_SESSION['numero_registro'] : null;
if (!$nombre || !$numero) {
  echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Error</title></head><body style="background:#000;color:#fff;font-family:sans-serif;text-align:center;padding-top:100px;">No hay datos de registro.<br><a href="registrar.php" style="color:#e60000;">Ir a registro</a></body></html>';
  exit;
}
$primer_nombre = explode(' ', trim($nombre))[0];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mayday Poster</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    @font-face {
      font-family: 'Impact';
      src: url('Font/Impact.ttf') format('truetype');
      font-weight: normal;
      font-style: normal;
    }
    body {
      background: #000;
      margin: 0;
      min-height: 100vh;
      font-family: 'Impact', Arial, sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }
    .container {
      display: flex;
      gap: 40px;
      margin-top: 40px;
      margin-bottom: 40px;
    }
    .poster {
      width: 450px;
      min-height: 600px;
      display: flex;
      flex-direction: column;
      border: 3px solid #fff;
      box-sizing: border-box;
      cursor: pointer;
      transition: box-shadow 0.2s, border-color 0.2s;
    }
    .poster.seleccionada {
      outline: 5px solid #868686;
      outline-offset: 0px;
      z-index: 2;
    }
    .poster.red {
      background: #ff0000;
      border-color: #ff0000;
    }
    .poster.white {
      background: #fff;
      border-color: #fff;
    }
    .poster-header {
      background: inherit;
      color: #fff;
      font-size: 130px;
      text-align: center;
      padding: -10px 0 0 0 !important;
      line-height: 1;
      letter-spacing: 2px;
      border-bottom: 3px solid #000;
    }
    .poster.red .poster-header {
      color: #fff;
      border-bottom: 3px solid #000;
    }
    .poster.white .poster-header {
      color: #ff0000;
      border-bottom: 3px solid #000;
    }
    .poster-body {
      padding: 14px 14px 18px 14px;
      color: #000;
      font-size: 70px;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      line-height: 0.9;
      border-bottom: 3px solid #000;
      background: inherit;
    }
    .poster.red .poster-body {
      color: #000;
    }
    .poster.white .poster-body {
      color: #000;
    }
    .poster-footer {
      display: flex;
      border-bottom: 3px solid #000;
      background: inherit;
    }
    .poster-footer > div {
      flex: 1;
      text-align: center;
      font-size: 70px;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      padding: 25px 0;
      color: #000;
      background: inherit;
    }
    .poster.red .poster-footer > div {
      color: #000;
    }
    .poster.white .poster-footer > div {
      color: #000;
    }
    .poster-footer > div:first-child {
      flex: 0.7;
      border-right: 3px solid #000;
    }
    .poster-footer > div:last-child {
      flex: 1.3;
    }
    .poster-bottom {
      display: flex;
      justify-content: center;
      align-items: flex-end;
      background: inherit;
      padding: 18px 0 10px 0;
    }
    .countdown {
      display: flex;
      gap: 10px;
      font-size: 40px;
      color: #000;
      font-family: 'Impact', Arial, sans-serif;
      font-weight: bold;
      background: inherit;
    }
    .poster.red .countdown {
      color: #000;
    }
    .poster.white .countdown {
      color: #000;
    }
    .countdown span {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
      min-height: 80px;
      padding-top: 15px;
    }
    .countdown .label {
      font-size: 20px;
      font-weight: normal;
      margin-top: -70px;
    }
    .buttons {
      position: relative;
      width: 100vw;
      max-width: none;
      margin-bottom: 30px;
      min-height: 60px;
      box-sizing: border-box;
      padding: 0;
    }
    .btn {
      font-family: 'Impact', Arial, sans-serif;
      font-size: 32px;
      padding: 10px 32px;
      border: none;
      cursor: pointer;
      background: #ff0000;
      color: #fff;
      letter-spacing: 1px;
      transition: background 0.2s;
    }
    .btn:hover {
      background: #d10000;
    }
    .btn.secondary {
      background: none;
      color: #fff;
      border: none;
      font-size: 28px;
      padding: 10px 18px;
    }
    .btn-descargar {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }
    .btn-regresar {
      position: absolute;
      right: 10px;
      top: 0;
    }
    #notificacion {
      position: fixed;
      top: 30px;
      right: 30px;
      background: #e53935;
      color: #fff;
      padding: 8px 18px;
      border-radius: 7px;
      font-family: Impact, Arial, sans-serif;
      font-size: 16px;
      box-shadow: 0 2px 8px #0006;
      z-index: 9999;
      letter-spacing: 1px;
      border: 2px solid #fff;
      min-width: 180px;
      max-width: 260px;
      text-align: center;
      opacity: 0;
      pointer-events: none;
      transform: translateX(120%);
      transition: opacity 0.3s, transform 0.5s cubic-bezier(.4,1.6,.6,1);
      display: block;
    }
    #notificacion.mostrar {
      opacity: 1;
      transform: translateX(0);
      pointer-events: auto;
    }
    /* --- SOLO MÓVIL --- */
    @media (max-width: 834px) {
      body {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        min-height: 135vh !important;
      }
      .container {
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0;
        margin: 0;
        padding: 0;
        width: 100vw;
        min-height: 0;
      }
      .poster {
        width: 450px;
        min-height: 600px;
        max-width: none;
        height: auto;
        margin: 40px auto 0 auto;
        border-width: 3px;
        display: none;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 2px 16px #0005;
      }
      .poster.mostrar-movil {
        display: flex;
      }
      .poster-header {
        font-size: 6rem;
        padding: 0 0 0 0 !important;
      }
      .poster-body {
        font-size: 4.5rem;
        padding: 10px 6px 12px 6px;
      }
      .poster-footer > div {
        font-size: 1.5rem;
        padding: 10px 0;
      }
      .btn-descargar {
        display: none;
      }
      .poster.seleccionada {
        outline: none;
      }
      .btn-regresar {
        display: block;
        position: static;
        margin: 24px auto 0 auto;
      }
      .poster-bottom {
        padding: 10px 0 6px 0;
      }
      .btn, .btn.secondary {
        font-size: 1.1rem;
        padding: 8px 10px;
      }
      .toggle-poster-btn {
        display: flex;
        position: static;
        margin: 18px auto 0 auto;
        background: transparent;
        border: none;
        box-shadow: none;
        padding: 0;
        cursor: pointer;
        align-items: center;
        justify-content: center;
      }
      .texto-guardar-movil {
        font-size: 1.35rem !important;
      }
      .btn-regresar {
        font-size: 2.2rem !important;
        padding: 16px 32px !important;
      }
    }
    @media (max-width: 700px) {
      body {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        min-height: 135vh !important;
      }
      .container {
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100vw !important;
        min-height: 0 !important;
      }
      .buttons {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 100vw;
        margin-bottom: 30px;
        min-height: 60px;
        box-sizing: border-box;
        padding: 0;
      }
      .poster {
        width: 94vw;
        height: 88vh;
        min-width: 0;
        min-height: 0;
        max-width: 98vw;
        margin: 40px auto 0 auto;
        border-width: 2px;
        display: none;
        flex-direction: column;
        justify-content: center;
        box-shadow: 0 2px 16px #0005;
      }
      .poster.mostrar-movil {
        display: flex;
      }
    }
    @media (min-width: 835px) and (max-width: 1194px) {
      .btn-descargar {
        display: none !important;
      }
      .poster.seleccionada {
        outline: none !important;
        box-shadow: none !important;
      }
      .texto-guardar-movil {
        display: block !important;
        font-size: 1.35rem !important;
        text-align: center;
        color: #fff;
        margin-top: 32px;
        margin-bottom: 8px;
      }
    }
    @media (max-width: 834px), (min-width: 835px) and (max-width: 1194px) {
      .btn-regresar {
        margin-top: 38px !important;
      }
    }
    @media (min-width: 835px) and (max-width: 1194px) {
      .btn-regresar {
        margin-top: 64px !important;
        margin-left: 32px !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
      }
    }
    @media (min-width: 835px) and (max-width: 1194px) {
      body {
        padding-top: 60px !important;
        padding-bottom: 30px !important;
      }
    }
  </style>
</head>
<body>
  <div id="notificacion">Selecciona una tarjeta para descargar.</div>
  <div class="container">
    <button class="toggle-poster-btn" id="togglePosterBtn" style="display:none;">
      <span id="dotRojo" style="display:inline-block;width:18px;height:18px;border-radius:50%;border:2px solid #ff0000;margin:0 6px;vertical-align:middle;background:#ff0000;"></span>
      <span id="dotBlanco" style="display:inline-block;width:18px;height:18px;border-radius:50%;border:2px solid #ff0000;margin:0 6px;vertical-align:middle;background:#fff;"></span>
    </button>
    <div class="poster red mostrar-movil" id="poster-rojo">
      <div class="poster-header">MAYDAY</div>
      <div class="poster-body">YO ESCUCHABA<br>A DAY2K ANTES<br>DE MAYDAY</div>
      <div class="poster-footer">
        <div><span class="numero-registro">#<?php echo htmlspecialchars($numero); ?></span></div>
        <div><?php echo htmlspecialchars($primer_nombre); ?></div>
      </div>
      <div class="poster-bottom">
        <!-- <div class="countdown">
          <span>26<br><span class="label">DAYS</span></span>
          <span>14<br><span class="label">HOURS</span></span>
          <span>36<br><span class="label">MINUTES</span></span>
          <span>57<br><span class="label">SECONDS</span></span>
        </div> -->
        <div style="height: 80px;"></div>
      </div>
    </div>
    <div class="poster white" id="poster-blanco">
      <div class="poster-header">MAYDAY</div>
      <div class="poster-body">YO ESCUCHABA<br>A DAY2K ANTES<br>DE MAYDAY</div>
      <div class="poster-footer">
        <div><span class="numero-registro">#<?php echo htmlspecialchars($numero); ?></span></div>
        <div><?php echo htmlspecialchars($primer_nombre); ?></div>
      </div>
      <div class="poster-bottom">
        <!-- <div class="countdown">
          <span>26<br><span class="label">DAYS</span></span>
          <span>14<br><span class="label">HOURS</span></span>
          <span>36<br><span class="label">MINUTES</span></span>
          <span>57<br><span class="label">SECONDS</span></span>
        </div> -->
        <div style="height: 80px;"></div>
      </div>
    </div>
  </div>
  <div class="buttons">
    <button class="btn btn-descargar">DESCARGA IMAGEN</button>
    <div class="texto-guardar-movil" style="display:none;text-align:center;color:#fff;font-size:0.98rem;margin-top:32px;margin-bottom:8px;">Presiona el póster para guardar la imagen</div>
    <a href="index.php" style="text-decoration:none;"><button class="btn secondary btn-regresar">REGRESAR</button></a>
  </div>

  <!-- Modal para mostrar la imagen generada -->
  <div id="modalImagenPoster" style="display:none;position:fixed;z-index:99999;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.85);justify-content:center;align-items:center;flex-direction:column;">
    <img id="imgPosterGenerado" src="" alt="Poster generado" style="max-width:92vw;max-height:80vh;border:4px solid #fff;box-shadow:0 2px 16px #000a;border-radius:10px;" />
    <span style="color:#fff;margin-top:12px;font-size:0.8rem;">Deja presionada la imagen para guardarla en tu dispositivo</span>
    <button id="cerrarModalPoster" style="margin-top:18px;font-size:1.3rem;padding:8px 18px;border:none;background:#ff0000;color:#fff;border-radius:8px;">CERRAR</button>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  <script>
    // Cuenta regresiva funcional para los posters
    const FECHA_OBJETIVO = new Date('2025-08-06T00:00:00');
    function getTimeLeftPoster() {
      const now = new Date();
      const diff = FECHA_OBJETIVO - now;
      const days = Math.max(0, Math.floor(diff / (1000 * 60 * 60 * 24)));
      const hours = Math.max(0, Math.floor((diff / (1000 * 60 * 60)) % 24));
      const minutes = Math.max(0, Math.floor((diff / (1000 * 60)) % 60));
      const seconds = Math.max(0, Math.floor((diff / 1000) % 60));
      return { days, hours, minutes, seconds };
    }
    function updatePosterCountdowns() {
      const { days, hours, minutes, seconds } = getTimeLeftPoster();
      // Reemplazar números con signos de interrogación
      const daysStr = String(days).replace(/\d/g, '?');
      const hoursStr = String(hours).replace(/\d/g, '?');
      const minutesStr = String(minutes).replace(/\d/g, '?');
      const secondsStr = String(seconds).replace(/\d/g, '?');
      
      document.querySelectorAll('.countdown').forEach(countdown => {
        countdown.innerHTML = `
          <span>${daysStr}<br><span class="label">DAYS</span></span>
          <span>${hoursStr}<br><span class="label">HOURS</span></span>
          <span>${minutesStr}<br><span class="label">MINUTES</span></span>
          <span>${secondsStr}<br><span class="label">SECONDS</span></span>
        `;
      });
    }
    setInterval(updatePosterCountdowns, 1000);
    updatePosterCountdowns();

    // Selección de poster
    const posters = document.querySelectorAll('.poster');
    posters.forEach(poster => {
      poster.addEventListener('click', function() {
        posters.forEach(p => p.classList.remove('seleccionada'));
        this.classList.add('seleccionada');
      });
    });

    // Descargar imagen de la tarjeta seleccionada
    function mostrarNotificacion(mensaje) {
      const notif = document.getElementById('notificacion');
      notif.textContent = mensaje;
      notif.classList.add('mostrar');
      setTimeout(() => {
        notif.classList.remove('mostrar');
      }, 1800);
    }
    document.querySelector('.btn-descargar').addEventListener('click', function() {
      const seleccionado = document.querySelector('.poster.seleccionada');
      if (!seleccionado) {
        mostrarNotificacion('Selecciona una tarjeta para descargar.');
        return;
      }
      // --- AJUSTE TEMPORAL DE ESTILOS PARA LA DESCARGA ---
      const countdown = seleccionado.querySelector('.countdown');
      if (countdown) {
        // Guardar estilos originales
        const numberSpans = Array.from(countdown.querySelectorAll('span:not(.label)'));
        const labelSpans = Array.from(countdown.querySelectorAll('.label'));
        const originalNumberTransforms = numberSpans.map(span => span.style.transform);
        const originalLabelTransforms = labelSpans.map(span => span.style.transform);
        // Aplicar transformaciones
        numberSpans.forEach(span => {
          span.style.transform = 'translateY(26px)';
        });
        labelSpans.forEach(span => {
          span.style.transform = 'translateY(-26px)';
        });
        // Capturar imagen
        html2canvas(seleccionado, {backgroundColor: null, scale: 2}).then(canvas => {
          // Restaurar estilos originales
          numberSpans.forEach((span, i) => {
            span.style.transform = originalNumberTransforms[i] || '';
          });
          labelSpans.forEach((span, i) => {
            span.style.transform = originalLabelTransforms[i] || '';
          });
          // Descargar
          const link = document.createElement('a');
          link.download = 'mayday_poster.png';
          link.href = canvas.toDataURL('image/png');
          link.click();
        });
      } else {
        // Si no hay countdown, solo descargar
        html2canvas(seleccionado, {backgroundColor: null, scale: 2}).then(canvas => {
          const link = document.createElement('a');
          link.download = 'mayday_poster.png';
          link.href = canvas.toDataURL('image/png');
          link.click();
        });
      }
    });
  </script>
  <script>
window.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.poster-footer').forEach(function(footer) {
    footer.style.display = 'flex';
    footer.style.alignItems = 'stretch';
    footer.style.height = '100%';
    footer.style.lineHeight = 'normal';

    // Ajuste del nombre
    const nombreDiv = footer.querySelector('div:last-child');
    let texto = nombreDiv.textContent.trim();
    if (texto.length > 11) {
      texto = texto.substring(0, 11) + '…';
      nombreDiv.textContent = texto;
      nombreDiv.style.fontSize = '40px';
    } else if (texto.length > 8) {
      nombreDiv.style.fontSize = '65px';
    }

    // Ajuste del número SOLO si tiene 4 dígitos
    const numeroDiv = footer.querySelector('div:first-child');
    const numeroSpan = numeroDiv.querySelector('.numero-registro');
    let numeroTexto = numeroSpan.textContent.replace('#', '').trim();
    if (numeroTexto.length === 4) {
      numeroSpan.style.fontSize = '55px';
      numeroDiv.classList.add('numero-4digitos');
    } else {
      numeroSpan.style.fontSize = '70px';
      numeroDiv.classList.remove('numero-4digitos');
    }
  });
});
</script>
<script>
  // Mostrar botón solo en móvil
  function checkMobilePosterToggle() {
    var btn = document.getElementById('togglePosterBtn');
    if(window.innerWidth <= 834) {
      btn.style.display = 'block';
    } else {
      btn.style.display = 'none';
    }
  }
  checkMobilePosterToggle();
  window.addEventListener('resize', checkMobilePosterToggle);
  // Alternar posters en móvil
  var rojo = document.getElementById('poster-rojo');
  var blanco = document.getElementById('poster-blanco');
  var btn = document.getElementById('togglePosterBtn');
  var dotRojo = document.getElementById('dotRojo');
  var dotBlanco = document.getElementById('dotBlanco');
  var mostrandoRojo = true;
  function updateDots() {
    if(mostrandoRojo) {
      dotRojo.style.background = '#ff0000';
      dotBlanco.style.background = '#fff';
      dotRojo.style.border = '2px solid #ff0000';
      dotBlanco.style.border = '2px solid #ff0000';
    } else {
      dotRojo.style.background = '#fff';
      dotBlanco.style.background = '#ff0000';
      dotRojo.style.border = '2px solid #ff0000';
      dotBlanco.style.border = '2px solid #ff0000';
    }
  }
  btn.addEventListener('click', function() {
    mostrandoRojo = !mostrandoRojo;
    if(mostrandoRojo) {
      rojo.classList.add('mostrar-movil');
      blanco.classList.remove('mostrar-movil');
    } else {
      rojo.classList.remove('mostrar-movil');
      blanco.classList.add('mostrar-movil');
    }
    updateDots();
  });
  // Inicialización
  rojo.classList.add('mostrar-movil');
  blanco.classList.remove('mostrar-movil');
  updateDots();
</script>
<script>
// --- CLICK/TAP PARA GUARDAR EN MÓVIL E IPAD VERTICAL ---
(function() {
  var isTouchMobile = window.innerWidth <= 834 && ('ontouchstart' in window || navigator.maxTouchPoints > 0);
  if (!isTouchMobile) return;
  function showPosterModal(imgDataUrl) {
    var modal = document.getElementById('modalImagenPoster');
    var img = document.getElementById('imgPosterGenerado');
    img.src = imgDataUrl;
    modal.style.display = 'flex';
  }
  function hidePosterModal() {
    var modal = document.getElementById('modalImagenPoster');
    modal.style.display = 'none';
    document.getElementById('imgPosterGenerado').src = '';
  }
  document.getElementById('cerrarModalPoster').addEventListener('click', hidePosterModal);
  document.getElementById('modalImagenPoster').addEventListener('click', function(e) {
    if (e.target === this) hidePosterModal();
  });
  document.querySelectorAll('.poster').forEach(function(poster) {
    poster.addEventListener('click', function(e) {
      if (!poster.classList.contains('mostrar-movil')) return;
      html2canvas(poster, {backgroundColor: null, scale: 2}).then(function(canvas) {
        showPosterModal(canvas.toDataURL('image/png'));
      });
    });
  });
})();
// --- CLICK/TAP PARA GUARDAR EN IPAD HORIZONTAL ---
(function() {
  var isIpadHorizontal = window.innerWidth > 834 && window.innerWidth <= 1194 && (navigator.userAgent.match(/iPad/i) || (navigator.maxTouchPoints && navigator.maxTouchPoints > 1));
  if (!isIpadHorizontal) return;
  // Quitar la clase mostrar-movil de ambas cards para evitar restricciones
  document.querySelectorAll('.poster').forEach(function(poster) {
    poster.classList.remove('mostrar-movil');
  });
  function showPosterModal(imgDataUrl) {
    var modal = document.getElementById('modalImagenPoster');
    var img = document.getElementById('imgPosterGenerado');
    img.src = imgDataUrl;
    modal.style.display = 'flex';
  }
  function hidePosterModal() {
    var modal = document.getElementById('modalImagenPoster');
    modal.style.display = 'none';
    document.getElementById('imgPosterGenerado').src = '';
  }
  document.getElementById('cerrarModalPoster').addEventListener('click', hidePosterModal);
  document.getElementById('modalImagenPoster').addEventListener('click', function(e) {
    if (e.target === this) hidePosterModal();
  });
  document.querySelectorAll('.poster').forEach(function(poster) {
    poster.addEventListener('click', function(e) {
      html2canvas(poster, {backgroundColor: null, scale: 2}).then(function(canvas) {
        showPosterModal(canvas.toDataURL('image/png'));
      });
    });
  });
})();
</script>
<script>
  // Mostrar el texto solo en móvil
  function mostrarTextoGuardarMovil() {
    var texto = document.querySelector('.texto-guardar-movil');
    if(window.innerWidth <= 834) {
      texto.style.display = 'block';
    } else {
      texto.style.display = 'none';
    }
  }
  mostrarTextoGuardarMovil();
  window.addEventListener('resize', mostrarTextoGuardarMovil);
</script>
</body>
</html> 