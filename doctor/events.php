<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../connection.php'; // ajusta path si es necesario
session_start();
header('Content-Type: application/json');

// Asegúrate que el id del doctor esté en sesión
$userid = $_SESSION["docid"] ?? null;
if(!$userid){ echo json_encode([]); exit; }

$start = $_GET['start'] ?? null;
$end = $_GET['end'] ?? null;

$sql = "SELECT appointment.appoid AS id, 
                patient.pname AS title, 
                schedule.scheduledate, 
                schedule.scheduletime, 
                schedule.title as session_name
        FROM appointment
        INNER JOIN patient ON appointment.pid = patient.pid
        INNER JOIN schedule ON appointment.scheduleid = schedule.scheduleid
        INNER JOIN doctor ON schedule.docid = doctor.docid
        WHERE doctor.docid = $userid";
if($start && $end){
    $sql .= " AND schedule.scheduledate >= '$start' AND schedule.scheduledate <= '$end'";
}

$res = $database->query($sql);
$eventos = [];
while($row = $res->fetch_assoc()) {
$ev_time = $row['scheduletime'] ? 'T'.substr($row['scheduletime'], 0, 5) : '';
$eventos[] = [
    "id" => $row['id'],
    "title" => $row['title'] . " (" . $row["session_name"] . ")",
    "start" => $row['scheduledate'] . $ev_time
    ];
}   
echo json_encode($eventos);
?>

