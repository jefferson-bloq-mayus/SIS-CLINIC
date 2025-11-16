<?php
    session_start();
    require_once '../connection.php';
    header('Content-Type: application/json');
    if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    echo json_encode(['success' => false, 'msg' => 'Sin sesión']); exit;
    }
    $scheduleid = intval($_POST['scheduleid'] ?? 0);
    $pemail = $_SESSION['user'];
    $pid_row = $database->query("SELECT pid FROM patient WHERE pemail='$pemail'");
    if (!$pid_row || !$pid_row->num_rows) {
    echo json_encode(['success' => false, 'msg' => 'Paciente no encontrado']); exit;
    }
    $pid = $pid_row->fetch_assoc()['pid'];
    // Verifica si ya tiene cita igual
    $check = $database->query("SELECT 1 FROM appointment WHERE scheduleid=$scheduleid AND pid=$pid");
    if ($check->num_rows > 0) {
    echo json_encode(['success' => false, 'msg' => 'Ya reservaste esta cita']); exit;
    }
    // Inserta la nueva reserva
    $insert = $database->query("INSERT INTO appointment (pid, scheduleid, appodate) VALUES ($pid, $scheduleid, CURDATE())");
    if ($insert) {
    echo json_encode(['success' => true]);
    } else {
    echo json_encode(['success' => false, 'msg' => 'Error al reservar']);
    }
?>
