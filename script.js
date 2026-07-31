// Cuenta regresiva
const FECHA_OBJETIVO = new Date('2025-08-06T18:00:00-06:00');

function getTimeLeft() {
  const now = new Date();
  const diff = FECHA_OBJETIVO - now;
  const days = Math.max(0, Math.floor(diff / (1000 * 60 * 60 * 24)));
  const hours = Math.max(0, Math.floor((diff / (1000 * 60 * 60)) % 24));
  const minutes = Math.max(0, Math.floor((diff / (1000 * 60)) % 60));
  return { days, hours, minutes };
}

let isFirstCountdown = true;

function animateNumberChange(id, newValue) {
  const el = document.getElementById(id);
  if (!el) return; // Evitar error si el elemento no existe
  if (el.textContent !== newValue) {
    el.textContent = newValue;
    if (!isFirstCountdown) {
      el.classList.remove('pop-animate');
      void el.offsetWidth; // Forzar reflow para reiniciar animación
      el.classList.add('pop-animate');
    }
  }
}

function updateCountdown() {
  const { days, hours, minutes } = getTimeLeft();
  // Mostrar los números reales (sin signos de interrogación)
  const daysStr = String(days).padStart(2, '0');
  const hoursStr = String(hours).padStart(2, '0');
  const minutesStr = String(minutes).padStart(2, '0');
  
  animateNumberChange('days', daysStr);
  animateNumberChange('hours', hoursStr);
  animateNumberChange('minutes', minutesStr);
  isFirstCountdown = false;
}

setInterval(updateCountdown, 1000);
updateCountdown();

// Manejo del formulario
const form = document.getElementById('registroForm');
const mensajeDiv = document.getElementById('mensaje');
const mensajeTexto = mensajeDiv ? mensajeDiv.querySelector('.texto') : null;
const mensajeIcono = mensajeDiv ? mensajeDiv.querySelector('.icono') : null;
const barraProgreso = mensajeDiv ? mensajeDiv.querySelector('.barra-progreso') : null;

function mostrarToast(tipo, texto) {
  if (!mensajeDiv || !mensajeTexto || !mensajeIcono || !barraProgreso) return;
  mensajeTexto.textContent = texto;
  if (tipo === 'exito') {
    mensajeIcono.textContent = '✔';
    mensajeIcono.style.color = '#1a7f1a';
    barraProgreso.style.background = 'linear-gradient(90deg, #1a7f1a, #e0ffe0)';
  } else if (tipo === 'error') {
    mensajeIcono.textContent = '✖';
    mensajeIcono.style.color = '#e60000';
    barraProgreso.style.background = 'linear-gradient(90deg, #e60000, #ffe0e0)';
  } else {
    mensajeIcono.textContent = 'ℹ';
    mensajeIcono.style.color = '#333';
    barraProgreso.style.background = 'linear-gradient(90deg, #333, #ccc)';
  }
  barraProgreso.style.animation = 'none';
  void barraProgreso.offsetWidth;
  barraProgreso.style.animation = null;
  mensajeDiv.classList.add('show');
  setTimeout(() => {
    mensajeDiv.classList.remove('show');
  }, 3000);
}

if (form) {
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    fetch('registrar.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      if (data.trim() === 'correo registrado') {
        mostrarToast('error', '¡El correo ya está registrado!');
      } else if (data.trim() === '¡Registro exitoso!') {
        mostrarToast('exito', '¡Registro exitoso!');
        form.reset();
      } else {
        mostrarToast('error', 'Ocurrió un error. Intenta de nuevo.');
      }
    })
    .catch(() => {
      mostrarToast('error', 'Ocurrió un error de red.');
    });
  });
}

// Efecto fade de color sobre la frase principal
const mainTitle = document.getElementById('main-title-highlight');
if (mainTitle) {
  mainTitle.addEventListener('mouseenter', function() {
    mainTitle.classList.add('fade-anim');
  });
  mainTitle.addEventListener('mouseleave', function() {
    mainTitle.classList.remove('fade-anim');
  });
}

// Funcionalidad minimalista de autenticación
document.addEventListener('DOMContentLoaded', function() {
  const toggleButtons = document.querySelectorAll('.toggle-btn');
  const authForms = document.querySelectorAll('.auth-form');
  
  toggleButtons.forEach(button => {
    button.addEventListener('click', function() {
      const targetMode = this.getAttribute('data-mode');
      
      // Remover clase active de todos los botones y formularios
      toggleButtons.forEach(btn => btn.classList.remove('active'));
      authForms.forEach(form => form.classList.remove('active'));
      
      // Agregar clase active al botón clickeado
      this.classList.add('active');
      
      // Mostrar el formulario correspondiente
      const targetForm = document.querySelector(`.auth-form[data-mode="${targetMode}"]`);
      if (targetForm) {
        targetForm.classList.add('active');
      }
    });
  });
  
  // Manejo del formulario de login
  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(loginForm);
      fetch('login.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        if (data.trim() === 'login exitoso') {
          mostrarToast('exito', '¡Inicio de sesión exitoso!');
          loginForm.reset();
        } else if (data.trim() === 'correo no encontrado') {
          mostrarToast('error', 'Correo no encontrado. Regístrate primero.');
        } else {
          mostrarToast('error', 'Ocurrió un error. Intenta de nuevo.');
        }
      })
      .catch(() => {
        mostrarToast('error', 'Ocurrió un error de red.');
      });
    });
  }
}); 

// Mostrar panel de usuario móvil (bottom sheet)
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