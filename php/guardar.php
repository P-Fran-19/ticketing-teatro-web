<?php
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "entradas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$fechaNacimiento = $_POST['fechaNacimiento'];
$email = $_POST['email'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO tabla (nombre, apellido, fechadenacimiento, email, entradas)
        VALUES ('$nombre', '$apellido', '$fechaNacimiento', '$email', $cantidad)";

if ($conn->query($sql) === TRUE) {
header("Location: ../pago2.html");
    // --- Envío de correo ---
    $mail = new PHPMailer(true);
    try {
        // SMTP
        $mail->isSMTP();
        $mail->SMTPDebug = 2; 
        $mail->Debugoutput = 'html';
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'emal'; 
        $mail->Password = 'contraseñaGogle'; 
        $mail->SMTPSecure = 'tls'; 
        $mail->Port = 587;

        // Remitente y destinatario
        $mail->setFrom('emal', 'Equipo tabla');
        $mail->addAddress($email);

        // Contenido del correo
        $mail->isHTML(true);
        $mail->Subject = 'Reserva de entrada confirmada';
        $mail->Body = "
        <html>
            <body style='font-family: Arial, sans-serif; line-height: 1.5;'>
                <p>Estimad@ <strong>$nombre $apellido</strong>,</p>

                <p>Tu reserva fue registrada exitosamente para 
                <strong>$cantidad</strong> entrada 🎟️.</p>

                <p>Por favor, enviá el comprobante de pago de 
                <strong>$11.000</strong> por persona a este correo.</p>

                <div style='background-color:#f5f5f5; border:1px solid #ccc; padding:10px; border-radius:8px;'>
                    <p><strong>Alias:</strong> tabla.obra<br>
                    <strong>CBU:</strong> 0000076500000022097929<br>
                    <strong>CUIT:</strong> 20-44484024-3<br>
                    <strong>Nombre:</strong> Lisandro Itzcovich<br>
                    <strong>Banco:</strong> Personal Pay</p>
                </div>

                <p style='margin-top:20px;'>Saludos,<br>
                <strong>Equipo tabla🕺</strong></p>
            </body>
        </html>";

        $mail->send();
        // consola 
        error_log("Correo enviado correctamente a $email");

    } catch (Exception $e) {
        error_log("Error al enviar correo: {$mail->ErrorInfo}");
    }

    exit();

} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>