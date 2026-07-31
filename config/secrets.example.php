<?php
// Plantilla de credenciales. Copia este archivo a config/secrets.php
// y rellena los valores reales. config/secrets.php NUNCA se sube a git.

return [
    'db' => [
        'host' => 'localhost',
        'username' => 'root',
        'password' => '',
        'dbname' => 'mayday_db',
    ],
    'smtp' => [
        'host' => 'smtp-relay.brevo.com',
        'port' => 587,
        'username' => 'tu-usuario@smtp-brevo.com',
        'password' => 'tu-password-smtp',
        'from_email' => 'noreply@tudominio.com',
        'from_name' => 'MAYDAY',
    ],
    'dashboard_password' => 'cambia-esta-contraseña',
];
