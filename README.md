# 🚨 MAYDAY - Sistema de Registro y Marketing

Sistema web de registro de usuarios con generación de pósters personalizados, muro de registros y panel de administración con envío de correos masivos.

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![PHPMailer](https://img.shields.io/badge/PHPMailer-6.10-CB3837?logo=mail.ru&logoColor=white)

---

## 📋 Características

### 🎯 Para Usuarios
- **Registro de usuarios** con nombre y correo electrónico
- **Inicio de sesión** para usuarios registrados
- **Póster personalizado** generado con el número de registro y nombre del usuario
- **Muro de registros** con scroll automático mostrando todos los participantes
- **Diseño responsive** adaptado para móvil, tablet y escritorio

### 🔧 Para Administradores
- **Panel de administración** protegido con contraseña
- **Exportación de registros** a Excel (.xlsx) y CSV
- **Sistema de correos masivos** integrado con Brevo SMTP
- **Configuración de botón personalizado** en la página principal
- **Prueba de conexión SMTP** y envío de correos de prueba

---

## 🛠️ Requisitos Técnicos

- **PHP** 8.2 o superior
- **MySQL/MariaDB** 10.4 o superior
- **Servidor web** Apache/Nginx (recomendado XAMPP)
- **Extensiones PHP**: `mysqli`, `mbstring`, `openssl`
- **Composer** para gestión de dependencias

---

## 🚀 Instalación

### 1. Clonar o descargar el proyecto

```bash
cd /ruta/a/xampp/htdocs
git clone <repositorio> mayday
```

### 2. Crear la base de datos

1. Accede a **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Crea una nueva base de datos llamada `mayday_db`
3. Importa el archivo `db/mayday_db.sql`

```sql
-- Estructura de la tabla principal
CREATE TABLE `registros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3. Configurar la conexión a la base de datos

Edita el archivo `config/database.php`:

```php
$servername = "localhost";
$username = "root";      // Usuario de MySQL
$password = "";          // Contraseña de MySQL
$dbname = "mayday_db";   // Nombre de la base de datos
```

### 4. Instalar dependencias

```bash
cd mayday
composer install
```

### 5. Configurar el correo (Brevo SMTP)

Edita el archivo `config/brevo_mailer.php` con tus credenciales:

```php
private $smtpUsername = 'tu-smtp-usuario@brevo.com';
private $smtpPassword = 'tu-smtp-password';
private $fromEmail = 'noreply@mayday.com';
private $fromName = 'MAYDAY';
```

### 6. Configurar permisos

Asegúrate de que las carpetas tengan permisos de escritura:

```bash
chmod 777 uploads/
chmod 777 uploads/images/
chmod 777 uploads/videos/
```

---

## 📁 Estructura del Proyecto

```
mayday/
├── config/
│   ├── database.php              # Configuración de conexión a BD
│   ├── brevo_mailer.php          # Clase para envío de correos vía Brevo
│   └── brevo_mailer_improved.php # Versión mejorada del mailer
├── db/
│   └── mayday_db.sql             # Esquema de la base de datos
├── uploads/
│   ├── images/                   # Imágenes subidas
│   └── videos/                   # Videos subidos
├── vendor/                       # Dependencias de Composer
├── Font/
│   └── Impact.ttf                # Fuente personalizada
├── index.php                     # Página principal
├── registrar.php                 # Formulario de registro
├── iniciar_sesion.php            # Formulario de login
├── cerrar_sesion.php             # Cierre de sesión
├── poster.php                    # Generador de pósters personalizados
├── muro.php                      # Muro de registros
├── dashboard.php                 # Panel de administración
├── exportar_excel.php            # Exportación de registros
├── enviar_anuncio_mayday_inbox.php # Envío de correos masivos
├── boton_config.json             # Configuración del botón principal
├── styles.css                    # Estilos globales
├── script.js                     # Scripts globales
├── composer.json                 # Dependencias PHP
└── README.md                     # Este archivo
```

---

## 🎮 Uso

### Acceso de Usuario

1. **Registro**: Accede a `registrar.php` y completa el formulario
2. **Login**: Usuarios registrados pueden iniciar sesión en `iniciar_sesion.php`
3. **Póster**: Después del registro, se genera un póster personalizado con tu número de registro
4. **Muro**: Visualiza todos los participantes en `muro.php`

### Acceso de Administrador

1. Accede a `dashboard.php`
2. Ingresa la contraseña: `2kMayDay`
3. Desde el panel puedes:
   - Configurar el botón principal de la página
   - Exportar registros a Excel/CSV
   - Enviar correos masivos a todos los registrados
   - Probar la conexión SMTP

---

## 📧 Configuración de Correos Masivos

El sistema utiliza **Brevo (Sendinblue)** para el envío de correos:

1. Crea una cuenta en [Brevo](https://www.brevo.com/)
2. Obtén tus credenciales SMTP en: **Senders & IP** → **SMTP**
3. Configura las credenciales en `config/brevo_mailer.php`

### Funciones disponibles:

- **Probar conexión**: Verifica que la configuración SMTP sea correcta
- **Enviar prueba**: Envía un correo de prueba a una dirección específica
- **Envío masivo**: Envía correos a todos los registrados en la base de datos

---

## 🎨 Personalización

### Cambiar colores principales

Los colores del tema están definidos en `styles.css`:

```css
:root {
  --color-primario: #e60000;    /* Rojo MAYDAY */
  --color-secundario: #000;      /* Negro */
  --color-fondo: #fff;           /* Blanco */
}
```

### Modificar el botón principal

Desde el **Dashboard** puedes configurar:
- **Texto del botón**: Ej. "COMPRAR BOLETOS", "REGISTRARME"
- **Link**: URL a donde redirigirá el botón

O manualmente editando `boton_config.json`:

```json
{
  "link": "https://tulink.com",
  "texto": "COMPRAR BOLETOS"
}
```

---

## 🔒 Seguridad

- **Contraseñas**: El panel de administración usa autenticación por sesión
- **SQL Injection**: Uso de prepared statements en todas las consultas
- **XSS**: Escapado de output con `htmlspecialchars()`
- **CSRF**: Validación de sesión en formularios sensibles

### Recomendaciones de producción:

1. Cambia la contraseña del dashboard en `dashboard.php`
2. Usa HTTPS en producción
3. Configura correctamente los permisos de carpetas
4. No subas el archivo `boton_config.json` al repositorio si contiene datos sensibles

---

## 🐛 Solución de Problemas

### Error de conexión a la base de datos

```
Conexión fallida: Access denied for user 'root'@'localhost'
```

**Solución**: Verifica las credenciales en `config/database.php`

### Error al enviar correos

```
Error de conexión: SMTP connect() failed
```

**Solución**: 
- Verifica las credenciales SMTP en `config/brevo_mailer.php`
- Asegúrate de que la extensión `openssl` esté habilitada en PHP
- Comprueba que el puerto 587 no esté bloqueado

### El póster no se descarga

**Solución**: 
- Verifica que la librería `html2canvas` esté cargando correctamente
- Comprueba la consola del navegador por errores de CORS

---

## 📱 Responsive Design

El sistema está optimizado para:

- **Desktop**: Experiencia completa con menú tradicional
- **Tablet**: Adaptación intermedia con menú hamburguesa
- **Móvil**: Bottom sheets, menú hamburguesa, y diseño optimizado para touch

Breakpoints principales:
- `max-width: 700px` - Móvil
- `max-width: 834px` - Tablet vertical
- `max-width: 1194px` - Tablet horizontal

---

## 📄 Licencia

Este proyecto es privado y fue desarrollado para fines específicos de marketing.

---

## 👨‍💻 Desarrollo

Para contribuir o modificar el proyecto:

1. Realiza cambios en un entorno de desarrollo local
2. Prueba en diferentes dispositivos y navegadores
3. Verifica la compatibilidad con las versiones de PHP y MySQL especificadas

---

## 📞 Soporte

Para soporte técnico o preguntas sobre el sistema, contacta al equipo de desarrollo.

---

**© 2025 MAYDAY - Todos los derechos reservados**
