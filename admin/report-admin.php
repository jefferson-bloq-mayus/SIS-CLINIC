<?php
require_once __DIR__ . '/../vendor/autoload.php';
include('../connection.php');
session_start();
ini_set('display_errors',1); error_reporting(E_ALL);

// Solo administrador
if(!isset($_SESSION['user']) || $_SESSION['usertype']!='a'){
    header('Location: ../login.php');
    exit;
}

// --- Consulta robusta de todas las citas ---
$citas_res = $database->query("
    SELECT 
        a.appoid AS id, 
        p.pname AS paciente,  
        p.pemail AS email_paciente,
        p.ptel AS tel_paciente,
        d.docname AS doctor,  
        d.doctel AS tel_doctor,
        d.specialties AS especialidad,  
        s.title AS sesion, 
        s.scheduledate AS fecha, 
        s.scheduletime AS hora 
    FROM appointment a
    JOIN patient p ON a.pid = p.pid
    JOIN schedule s ON a.scheduleid = s.scheduleid
    JOIN doctor d ON s.docid = d.docid
    ORDER BY s.scheduledate, s.scheduletime ");

$logo_path = __DIR__ . '/../imagen/sis.png';
$logo_base64 = file_exists($logo_path) ? base64_encode(file_get_contents($logo_path)) : '';
$logo = $logo_base64 ? 'data:image/png;base64,' . $logo_base64 : '';
$fecha_reporte = date('d/m/Y H:i');

$html = '<div style="background:#f7fbfe; padding:30px 34px 10px 34px; border-radius:16px;">'
.'<table width="100%" style="border:none;">
<tr>
<td style="width:80%;vertical-align:top;">
<span style="font-family:Georgia,sans-serif;font-size:28px;color:#1c67a5;"><b>Clínica SIS Salud</b></span><br>
<span style="color:#377;font-size:16px;">Reporte general de citas</span><br>
<span style="color:#599; font-size:13px;">Panel de administración</span>
</td>
<td style="text-align:right; vertical-align:top;">';
if($logo){
    $html .= '<img src="'.$logo.'" alt="Logo" style="height:65px;width:65px;border-radius:50%;background:#e1eaea;box-shadow:0 0 6px #bbc;">';
}
$html .= '</td></tr></table>';

$html .= '<div style="margin:16px 0;font-size:14px;text-align:right;"><b>Fecha de reporte:</b> '.$fecha_reporte.'</div>';

$html.='<h3 style="margin-top:18px;color:#1669b2;font-family:Georgia,sans-serif;">Citas médicas agendadas</h3>';
$html.='<table width="100%" cellpadding="6" style="border-collapse:collapse; font-size:12px;box-shadow:0 2px 4px #bce;margin-bottom:18px;">
<tr style="background:#1c67a5;color:white;">
    <th>ID</th>
    <th>Paciente</th>
    <th>Correo Paciente</th>
    <th>Tel. Paciente</th>
    <th>Doctor</th>
    <th>Tel. Doctor</th>
    <th>Especialidad</th>
    <th>Sesión</th>
    <th>Fecha</th>
    <th>Hora</th>
</tr>';
$contador = 0;
if($citas_res && $citas_res->num_rows > 0){
    while($row = $citas_res->fetch_assoc()){
        $contador++;
        $html .= '<tr style="background:' . ($contador%2==0?'#eaf6fa':'#fff'). '">';
        $html .= '<td>'. htmlspecialchars($row['id']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['paciente']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['email_paciente']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['tel_paciente']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['doctor']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['tel_doctor']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['especialidad']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['sesion']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['fecha']) .'</td>';
        $html .= '<td>'. htmlspecialchars(substr($row['hora'],0,5)) .'</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="10" style="text-align:center; color:#688;">No existen citas programadas.</td></tr>';
}
$html.='</table>';

$html .= '<div style="background:#eaf6fa;padding:14px 30px;border-radius:10px;font-size:13px;margin-bottom:8px;margin-top:10px;">
<b>Nota:</b> Reporte general generado por el administrador del sistema. Ante cualquier inconsistencia, consulte la base de datos.</div>';
$html.='<div style="font-size:10px;color:#299;text-align:right;margin-top:8px;">Generado electrónicamente — no requiere firma</div>';
$html.='<div style="height:28px;background:linear-gradient(90deg,#eaf6fa 60%, #64acda 120%);margin-top:8px;border-radius:0 0 16px 16px;"></div>';

$nombre_archivo = 'reporte-citas-admin-'.date('Ymd').'.pdf';
$mpdf = new \Mpdf\Mpdf([
    "format" => "A4",
    "margin_left" => 0,
    "margin_right" => 0,
    "margin_top" => 0,
    "margin_bottom" => 0
]);
$mpdf->SetTitle('Reporte de citas — Admin');
$mpdf->WriteHTML($html);
$mpdf->Output($nombre_archivo, 'D');
exit;
?>
