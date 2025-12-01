<?php
// config/email_config.php - Configuración de PHPMailer


require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarEmail($destinatario, $asunto, $mensaje_html, $responder_a = null) {
    $mail = new PHPMailer(true);
    
    try {
        // Configuración del servidor SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';  // Servidor SMTP de Gmail
        $mail->SMTPAuth   = true;
        $mail->Username   = 'empresa.2work@gmail.com';  // 
        $mail->Password   = 'ziywvvptyjkjztcu';  // CONTRASEÑA DE APLICACIÓN
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        
        // Configuración de depuración (comentar en producción)
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        
        // Remitente
        $mail->setFrom('empresa.2work@gmail.com', '2Work - Transporte Empresarial');
        
        // Destinatario
        $mail->addAddress($destinatario);
        
        // Responder a (si se proporciona)
        if ($responder_a) {
            $mail->addReplyTo($responder_a);
        }
        
        // Contenido del email
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $mensaje_html;
        $mail->AltBody = strip_tags($mensaje_html); // Versión en texto plano
        
        // Enviar
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        error_log("Error al enviar email: {$mail->ErrorInfo}");
        return false;
    }
}

// Función para enviar email de confirmación al usuario
function enviarConfirmacionUsuario($email, $nombre) {
    $asunto = "Gracias por contactar a 2Work";
    
    $mensaje = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); 
                     color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background-color: #f8f9fa; padding: 30px; }
            .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; 
                     background-color: #e9ecef; border-radius: 0 0 10px 10px; }
            .button { background-color: #0d6efd; color: white; padding: 12px 30px; 
                     text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
            .logo { font-size: 24px; font-weight: bold; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <div class='logo'>🚌 2Work</div>
                <h2 style='margin: 10px 0 0 0;'>¡Gracias por contactarnos!</h2>
            </div>
            <div class='content'>
                <p>Hola <strong>{$nombre}</strong>,</p>
                <p>Hemos recibido tu mensaje correctamente y nuestro equipo lo está revisando.</p>
                <p>Te responderemos lo antes posible, generalmente en menos de 24 horas hábiles.</p>
                <p>Si tu consulta es urgente, puedes comunicarte con nosotros por:</p>
                <ul>
                    <li>📞 Teléfono: +506 7075-5451</li>
                    <li>💬 WhatsApp: +506 7075-5451</li>
                </ul>
                <center>
                    <a href='http://localhost/2work/' class='button'>Visitar nuestro sitio</a>
                </center>
                <p style='margin-top: 30px;'>Gracias por confiar en 2Work.</p>
                <p><strong>Equipo 2Work</strong><br>
                Transporte Empresarial</p>
            </div>
            <div class='footer'>
                <p>Este es un mensaje automático, por favor no respondas a este correo.</p>
                <p>© " . date('Y') . " 2Work - Todos los derechos reservados</p>
                <p>La Uruca, San José, Costa Rica</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    return enviarEmail($email, $asunto, $mensaje);
}
?>