<?php
require_once '../connection.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

$pid = $_POST['patient'] ?? null;
$scheduleid = $_POST['scheduleid'] ?? null;

// Obtén la fecha de la sesión (útil para mostrar en el mensaje)
$sres = $database->prepare("SELECT scheduledate FROM schedule WHERE scheduleid = ?");
$sres->bind_param("i", $scheduleid);
$sres->execute();
$sres->bind_result($fecha);
$sres->fetch();
$sres->close();

if (!$pid || !$scheduleid || !$fecha) {
    echo json_encode(["success" => false, "msg" => "Faltan datos obligatorios."]); exit;
}
// 1. Validar si el médico ya tiene otra cita en ese horario/session
$stmt = $database->prepare("SELECT 1 FROM appointment WHERE scheduleid = ?");
$stmt->bind_param("i", $scheduleid);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "msg" => "Error: El médico ya tiene una cita en ese horario. No puede atender a dos pacientes al mismo tiempo."]); exit; // <--- Este es tu mensaje principal
}
$stmt->close();
// 2. Validar que el paciente no tenga dos citas en ese horario (ya cubierto, redundante)
// Si solo quieres mostrar diferente mensaje si el mismo paciente reserva dos veces:
$stmt2 = $database->prepare("SELECT 1 FROM appointment WHERE scheduleid = ? AND pid = ?");
$stmt2->bind_param("ii", $scheduleid, $pid);
$stmt2->execute();
$stmt2->store_result();
if($stmt2->num_rows > 0) {
    echo json_encode(["success" => false, "msg" => "Error: Este paciente ya tiene cita reservada en ese horario."]); exit;
}
$stmt2->close();

// Si todo está libre, asigna el siguiente número de cita y registra
$stmt3 = $database->prepare("SELECT IFNULL(MAX(apponum),0)+1 FROM appointment WHERE scheduleid = ?");
$stmt3->bind_param("i", $scheduleid);
$stmt3->execute();
$stmt3->bind_result($apponum);
$stmt3->fetch();
$stmt3->close();

$stmtIns = $database->prepare("INSERT INTO appointment (pid, apponum, scheduleid, appodate) VALUES (?, ?, ?, ?)");
$stmtIns->bind_param("iiis", $pid, $apponum, $scheduleid, $fecha);
if($stmtIns->execute()) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "msg" => "Error al registrar cita: " . $stmtIns->error]);
}
$stmtIns->close();
?>

