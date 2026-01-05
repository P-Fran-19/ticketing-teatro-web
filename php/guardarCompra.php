<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
$conexion = new mysqli("localhost", "root", "", "entradas");

// Recibir datos del fetch (JSON)
$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    echo json_encode(["ok" => false, "error" => "No llegaron datos"]);
    exit;
}

// Extraer
$nombre   = $conexion->real_escape_string($datos["nombre"]);
$apellido = $conexion->real_escape_string($datos["apellido"]);
$email    = $conexion->real_escape_string($datos["email"]);
$cantidad = (int)$datos["cantidad"];

//mandar mail 
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'email';
    $mail->Password = 'contraseña'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('email', 'equipo tabla');
    $mail->addAddress($email);
    $mail->Subject = 'RECERVA DE ENTRADA';
    $mail->Body = "Estimad@ {$nombre} {$apellido},\nLa reserva fue exitosa. Por favor, envíe el comprobante de la transferencia de 10.000 por persona.\n\nSaludos,\nEquipo tabla";

    $mail->send();
    echo 'Correo enviado correctamente';
} catch (Exception $e) {
    echo "Error al enviar el correo: {$mail->ErrorInfo}";
}
//fin de mandar mail 

// Insertar en la DB
$sql = "INSERT INTO tabla (nombre, apellido, email, entradas) VALUES ('$nombre', '$apellido', '$email', $cantidad)";
if ($conexion->query($sql)) {

    
    $webhookUrl = "https://TU_DOMINIO_N8N/webhook/entradas";

    $payload = [
    "nombre"   => $nombre,
    "apellido" => $apellido,
    "email"    => $email,
    "cantidad" => $cantidad
    ];

    $ch = curl_init($webhookUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    $response = curl_exec($ch);
    curl_close($ch);

    echo json_encode(["ok" => true]);
} else {
    echo json_encode(["ok" => false, "error" => $conexion->error]);
}
