<?php
require_once __DIR__ . '/../vendor/autoload.php';
include('../connection.php');
session_start();
ini_set('display_errors',1); error_reporting(E_ALL);

if(!isset($_SESSION['user']) || $_SESSION['usertype']!='p'){
    header('Location: ../login.php');
    exit;
}

$user_email = $_SESSION['user'];
$patient_res = $database->query("SELECT pid, pemail, pname, paddress, pnic, pdob, ptel FROM patient WHERE pemail='".$database->real_escape_string($user_email)."'");
if(!$patient_res || $patient_res->num_rows==0){
    die('Paciente no encontrado.');
}
$patient = $patient_res->fetch_assoc();
$pid = $patient['pid'];
$pname = $patient['pname'];
$paddress = $patient['paddress'];
$pnic = $patient['pnic'];
$pdob = $patient['pdob'];
$ptel = $patient['ptel'];
$pemail = $patient['pemail'];

// Consulta real de citas (solo campos existentes)
$citas_res = $database->query("
    SELECT s.title AS sesion, s.scheduledate AS fecha, s.scheduletime AS hora, d.docname AS doctor, d.doctel AS telefono
    FROM appointment a
    JOIN schedule s ON a.scheduleid = s.scheduleid
    JOIN doctor d ON s.docid = d.docid
    WHERE a.pid = $pid
    ORDER BY s.scheduledate, s.scheduletime
");

$logo_path = __DIR__ . '/imagen/sis.png';
$logo_base64 = file_exists($logo_path) ? base64_encode(file_get_contents($logo_path)) : '';
$logo = $logo_base64 ? 'data:image/png;base64,' . $logo_base64 : '';
$fecha_reporte = date('d/m/Y H:i');

$html = '<div style="background:#f7fbfe; padding:30px 34px 10px 34px; border-radius:16px;">'
    .'<table width="100%" style="border:none;">
        <tr>
            <td style="width:80%;vertical-align:top;">
            <span style="font-family:Georgia,sans-serif;font-size:30px;color:#1c67a5;"><b>Clínica SIS Salud</b></span><br>
            <span style="color:#377;font-size:16px;">Av. Principal 123 — Ciudad</span><br>
            <span style="color:#599; font-size:13px;">Reporte generado para paciente</span>
            </td>
            <td style="text-align:right; vertical-align:top;">';
if($logo){
    $html .= '<img src="'.$logo.'" alt="Logo" style="height:70px;width:70px;border-radius:50%;background:#e1eaea;box-shadow:0 0 6px #bbc;">';
}
$html .= '</td></tr></table>';

$html .= '<table width="100%" style="margin:16px 0;font-size:13px;">
<tr>
    <td style="min-width:180px;">
        <b>Nombre:</b> '.htmlspecialchars($pname).'<br>
        <b>Email:</b> '.htmlspecialchars($pemail).'<br>
        <b>Dirección:</b> '.htmlspecialchars($paddress).'<br>
        <b>DNI:</b> '.htmlspecialchars($pnic).'<br>
        <b>Fecha nacimiento:</b> '.htmlspecialchars($pdob).'<br>
        <b>Teléfono:</b> '.htmlspecialchars($ptel).'
    </td>
    <td style="text-align:right;min-width:120px;">
        <b>ID Paciente:</b> '.htmlspecialchars($pid).'<br>
        <b>Fecha de reporte:</b> '.$fecha_reporte.'<br>
    </td>
</tr>
</table>';

$html.='<h3 style="margin-top:26px;color:#1669b2;font-family:Georgia,sans-serif;">Citas programadas</h3>';
$html.='<table width="100%" cellpadding="6" style="border-collapse:collapse; font-size:13px;box-shadow:0 2px 4px #bce;margin-bottom:18px;">
<tr style="background:#1c67a5;color:white;">
    <th>#</th>
    <th>Sesión</th>
    <th>Fecha</th>
    <th>Hora</th>
    <th>Doctor</th>
    <th>Teléfono Doctor</th>
</tr>';
$contador=0;
if($citas_res && $citas_res->num_rows>0){
    while($row = $citas_res->fetch_assoc()){
    $contador++;
    $html.='<tr style="background:' . ($contador%2==0?'#eaf6fa':'#fff'). '">
        <td style="text-align:center">'. $contador .'</td>
        <td>'. htmlspecialchars($row['sesion']) .'</td>
        <td>'. htmlspecialchars($row['fecha']) .'</td>
        <td>'. htmlspecialchars(substr($row['hora'],0,5)) .'</td>
        <td>'. htmlspecialchars($row['doctor']) .'</td>
        <td>'. htmlspecialchars($row['telefono']) .'</td>
    </tr>';
    }
} else {
    $html .= '<tr><td colspan="6" style="text-align:center; color:#688;">No existen citas programadas.</td></tr>';
}
$html.='</table>';

$html .= '<div style="background:#eaf6fa;padding:14px 30px;border-radius:10px;font-size:13px;margin-bottom:8px;margin-top:10px;">
<b>Condiciones:</b> Este documento corresponde a tus citas agendadas. Ante cualquier duda, comunícate: Tel. (999) 123-4567</div>';
$html.='<div style="font-size:10px;color:#299;text-align:right;margin-top:8px;">Generado electrónicamente — no requiere firma</div>';
$html.='<div style="height:28px;background:linear-gradient(90deg,#eaf6fa 60%, #64acda 120%);margin-top:8px;border-radius:0 0 16px 16px;"></div>';

$mpdf = new \Mpdf\Mpdf([
    "format" => "A4",
    "margin_left" => 0,
    "margin_right" => 0,
    "margin_top" => 0,
    "margin_bottom" => 0
]);
$mpdf->SetTitle('Reporte de citas - '. $pname);
$mpdf->WriteHTML($html);
$mpdf->Output('reporte-citas-' . $pname . '.pdf', 'D');
exit;
?>
