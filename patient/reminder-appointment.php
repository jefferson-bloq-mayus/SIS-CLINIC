<?php
date_default_timezone_set('America/Lima');
require_once __DIR__ . '/../vendor/autoload.php';
include __DIR__ . '/../connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$now = new DateTime();

$sql = "
SELECT a.appoid, p.pemail, p.pname, s.scheduledate, s.scheduletime, d.docname, s.title as session
FROM appointment a
JOIN patient p ON a.pid = p.pid
JOIN schedule s ON a.scheduleid = s.scheduleid
JOIN doctor d ON s.docid = d.docid
";
$resultado = $database->query($sql);

if (!$resultado) {
    echo "Error en la consulta SQL: " . $database->error . "\n";
    exit;
}

while($row = $resultado->fetch_assoc()) {
    $fecha_cita = $row['scheduledate'] . ' ' . $row['scheduletime'];
    $dt_cita = DateTime::createFromFormat('Y-m-d H:i:s', $fecha_cita);

    if (!$dt_cita) continue;

    $horas_faltan = ($dt_cita->getTimestamp() - $now->getTimestamp()) / 3600;
    $enviar = false;
    $mensaje_tiempo = "";

    // Enviar si falta exactamente 1 día (de 23 a 25 horas)
    if ($horas_faltan > 23 && $horas_faltan <= 25) {
        $enviar = true;
        $mensaje_tiempo = "1 día antes";
    }

    // O si faltan entre 4.5 y 5.5 horas
    else if ($horas_faltan > 4.5 && $horas_faltan <= 5.5) {
        $enviar = true;
        $mensaje_tiempo = "5 horas antes";
    }
    echo "{$row['pname']} - cita: {$fecha_cita} | horas faltan: $horas_faltan\n";

    if ($enviar) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jeffersoncayani@gmail.com'; // <-- TU CORREO GMAIL
            $mail->Password = 'farovmlzazutnnpu';     // <-- TU APP PASSWORD
            $mail->SMTPSecure = 'ssl';
            $mail->Port = 465;
            $mail->setFrom('jeffersoncayani@gmail.com', 'SIS-CLINICA');
            $mail->addAddress($row['pemail'], $row['pname']);
            $mail->isHTML(true);

            $mail->Subject = 'Recordatorio de cita: ' . $row['session'];
            $mail->Body = '
                <h2>Estimado/a ' . htmlspecialchars($row['pname']) . '</h2>
                <p>Te recordamos que tienes una cita médica el <b>' . date('d/m/Y H:i', strtotime($fecha_cita)) . '</b> para la especialidad "<b>'.
                htmlspecialchars($row['session']) . '</b>", con el doctor <b>' . htmlspecialchars($row['docname']) . '</b>.</p>
                <p>Este mensaje fue enviado ' . $mensaje_tiempo . ' de tu cita.</p>
                <p>Gracias por confiar en SIS-CLINICA.</p>';

            $mail->send();
            echo "Recordatorio enviado a: {$row['pemail']} ({$mensaje_tiempo})\n";
        } catch(Exception $e) {
            echo "Error al enviar a {$row['pemail']}: {$mail->ErrorInfo}\n";
        }
    }
}
?>
