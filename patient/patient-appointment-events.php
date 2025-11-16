<?php
session_start();
require_once '../connection.php';

header('Content-Type: application/json');
if (!isset($_SESSION['user']) || $_SESSION['usertype'] != 'p') {
    echo json_encode([]); exit;
}
$pemail = $_SESSION['user'];
$pid_row = $database->query("SELECT pid FROM patient WHERE pemail='$pemail'");
if (!$pid_row || !$pid_row->num_rows) { echo json_encode([]); exit; }
$pid = $pid_row->fetch_assoc()['pid'];

$sql = "SELECT appointment.appodate, schedule.scheduletime, doctor.docname, schedule.title
        FROM appointment
        INNER JOIN schedule ON appointment.scheduleid=schedule.scheduleid
        INNER JOIN doctor ON schedule.docid=doctor.docid
        WHERE appointment.pid=$pid";
$res = $database->query($sql);

$events = [];
while ($row = $res->fetch_assoc()) {
    $start = $row['appodate'] . 'T' . substr($row['scheduletime'],0,5);
    $events[] = [
        'title' => $row['title'].' ('.$row['docname'].')',
        'start' => $start
    ];
}
echo json_encode($events);
?>
