<?php
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class BrevoMailer {
    private $mailer;
    private $smtp_host;
    private $smtp_port;
    private $smtp_user;
    private $smtp_pass;
    private $remitente_email;
    private $remitente_nombre;

    public function __construct() {
        $secrets = require __DIR__ . '/secrets.php';
        $this->smtp_host = $secrets['smtp']['host'];
        $this->smtp_port = $secrets['smtp']['port'];
        $this->smtp_user = $secrets['smtp']['username'];
        $this->smtp_pass = $secrets['smtp']['password'];
        $this->remitente_email = $secrets['smtp']['from_email'];
        $this->remitente_nombre = $secrets['smtp']['from_name'];

        $this->mailer = new PHPMailer(true);
        $this->configureSMTP();
    }
    
    private function configureSMTP() {
        try {
            // Configuración del servidor
            $this->mailer->isSMTP();
            $this->mailer->Host = $this->smtp_host;
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $this->smtp_user;
            $this->mailer->Password = $this->smtp_pass;
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = $this->smtp_port;
            
            // Configuración de caracteres
            $this->mailer->CharSet = 'UTF-8';
            $this->mailer->Encoding = 'base64';
            
            // Configuración de debug (opcional)
            // $this->mailer->SMTPDebug = SMTP::DEBUG_SERVER;
            
        } catch (Exception $e) {
            throw new Exception("Error configurando SMTP: " . $e->getMessage());
        }
    }
    
    /**
     * Envía un correo individual
     */
    public function enviarCorreo($destinatario, $nombre_destinatario, $asunto, $contenido_html, $contenido_texto = '') {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            
            // Configurar remitente
            $this->mailer->setFrom($this->remitente_email, $this->remitente_nombre);
            
            // Configurar destinatario
            $this->mailer->addAddress($destinatario, $nombre_destinatario);
            
            // Configurar contenido
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $asunto;
            $this->mailer->Body = $contenido_html;
            $this->mailer->AltBody = $contenido_texto;
            
            // Enviar correo
            return $this->mailer->send();
            
        } catch (Exception $e) {
            throw new Exception("Error enviando correo: " . $e->getMessage());
        }
    }
    
    /**
     * Envía correos masivos a todos los registros
     */
    public function enviarCorreosMasivos($asunto, $contenido_html, $contenido_texto = '') {
        require_once 'database.php';
        $conn = getConnection();
        
        $sql = "SELECT nombre, correo FROM registros ORDER BY id DESC";
        $result = $conn->query($sql);
        
        $enviados = 0;
        $errores = [];
        
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                try {
                    $this->enviarCorreo(
                        $row['correo'],
                        $row['nombre'],
                        $asunto,
                        $contenido_html,
                        $contenido_texto
                    );
                    $enviados++;
                    
                    // Pausa pequeña para evitar límites de rate
                    usleep(100000); // 0.1 segundos
                    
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
            'total' => $result ? $result->num_rows : 0
        ];
    }
    
    /**
     * Envía correos a un grupo específico de registros
     */
    public function enviarCorreosGrupo($registros_ids, $asunto, $contenido_html, $contenido_texto = '') {
        require_once 'database.php';
        $conn = getConnection();
        
        $ids = implode(',', array_map('intval', $registros_ids));
        $sql = "SELECT nombre, correo FROM registros WHERE id IN ($ids) ORDER BY id DESC";
        $result = $conn->query($sql);
        
        $enviados = 0;
        $errores = [];
        
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                try {
                    $this->enviarCorreo(
                        $row['correo'],
                        $row['nombre'],
                        $asunto,
                        $contenido_html,
                        $contenido_texto
                    );
                    $enviados++;
                    
                    usleep(100000);
                    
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
            'total' => $result ? $result->num_rows : 0
        ];
    }
    
    /**
     * Prueba la conexión SMTP
     */
    public function probarConexion() {
        try {
            $this->mailer->smtpConnect();
            $this->mailer->smtpClose();
            return true;
        } catch (Exception $e) {
            throw new Exception("Error probando conexión SMTP: " . $e->getMessage());
        }
    }
}
?> 