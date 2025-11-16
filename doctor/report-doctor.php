<?php
require_once __DIR__ . '/../vendor/autoload.php';
include('../connection.php');
session_start();
ini_set('display_errors',1); error_reporting(E_ALL);

// Seguridad: solo acceso para doctores
if(!isset($_SESSION['user']) || $_SESSION['usertype']!='d'){
    header('Location: ../login.php');
    exit;
}

$user_email = $_SESSION['user'];
$doctor_res = $database->query("SELECT docid, docname, docemail, specialties, doctel FROM doctor WHERE docemail='".$database->real_escape_string($user_email)."'");
if(!$doctor_res || $doctor_res->num_rows==0){ die('Doctor no encontrado.'); }
$doctor = $doctor_res->fetch_assoc();
$docid = $doctor['docid'];
$docname = $doctor['docname'];
$docemail = $doctor['docemail'];
$specialties = $doctor['specialties'];
$doctel = $doctor['doctel'];

// Todas las citas programadas del doctor
$citas_res = $database->query("
    SELECT p.pname AS paciente, p.pemail AS email, p.pnic AS dni, p.ptel AS telefono,
    s.title AS sesion, s.scheduledate AS fecha, s.scheduletime AS hora
    FROM appointment a
    JOIN schedule s ON a.scheduleid = s.scheduleid
    JOIN patient p ON a.pid = p.pid
    WHERE s.docid = $docid
    ORDER BY s.scheduledate, s.scheduletime
");

$logo_path = __DIR__ . '/../imagen/sis.png';
$logo_base64 = file_exists($logo_path) ? base64_encode(file_get_contents($logo_path)) : '';
$logo = $logo_base64 ? 'data:image/png;base64,' . $logo_base64 : '';
$fecha_reporte = date('d/m/Y H:i');

$html = '<div style="background:#f7fbfe; padding:30px 34px 10px 34px; border-radius:16px;">'
    .'<table width="100%" style="border:none;">
        <tr>
            <td style="width:80%;vertical-align:top;">
            <span style="font-family:Georgia,sans-serif;font-size:28px;color:#1c67a5;"><b>Clínica SIS Salud</b></span><br>
            <span style="color:#377;font-size:16px;">Reporte de citas de doctor</span><br>
            <span style="color:#599; font-size:13px;">Generado en el sistema</span>
            </td>
            <td style="text-align:right; vertical-align:top;">';
if($logo){
    $html .= '<img src="'.$logo.'" alt="Logo" style="height:65px;width:65px;border-radius:50%;background:#e1eaea;box-shadow:0 0 6px #bbc;">';
}
$html .= '</td></tr></table>';

$html .= '<table width="100%" style="margin:16px 0;font-size:14px;">
<tr>
    <td style="min-width:180px;">
        <b>Doctor:</b> '.htmlspecialchars($docname).'<br>
        <b>Email:</b> '.htmlspecialchars($docemail).'<br>
        <b>Especialidad:</b> '.htmlspecialchars($specialties).'<br>
        <b>Teléfono:</b> '.htmlspecialchars($doctel).'
    </td>
    <td style="text-align:right;min-width:120px;">
        <b>ID Doctor:</b> '.htmlspecialchars($docid).'<br>
        <b>Fecha de reporte:</b> '.$fecha_reporte.'<br>
    </td>
</tr>
</table>';

$html.='<h3 style="margin-top:26px;color:#1669b2;font-family:Georgia,sans-serif;">Citas programadas</h3>';
$html.='<table width="100%" cellpadding="6" style="border-collapse:collapse; font-size:13px;box-shadow:0 2px 4px #bce;margin-bottom:18px;">
<tr style="background:#1c67a5;color:white;">
    <th>#</th>
    <th>Paciente</th>
    <th>Email</th>
    <th>DNI</th>
    <th>Teléfono</th>
    <th>Sesión</th>
    <th>Fecha</th>
    <th>Hora</th>
</tr>';
$contador = 0;
if($citas_res && $citas_res->num_rows > 0){
    while($row = $citas_res->fetch_assoc()){
        $contador++;
        $html .= '<tr style="background:' . ($contador%2==0?'#eaf6fa':'#fff'). '">';
        $html .= '<td style="text-align:center">'. $contador .'</td>';
        $html .= '<td>'. htmlspecialchars($row['paciente']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['email']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['dni']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['telefono']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['sesion']) .'</td>';
        $html .= '<td>'. htmlspecialchars($row['fecha']) .'</td>';
        $html .= '<td>'. htmlspecialchars(substr($row['hora'],0,5)) .'</td>';
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="8" style="text-align:center; color:#688;">No existen citas programadas.</td></tr>';
}
$html.='</table>';

$html .= '<div style="background:#eaf6fa;padding:14px 30px;border-radius:10px;font-size:13px;margin-bottom:8px;margin-top:10px;">
<b>Nota:</b> Este documento corresponde a tus citas agendadas como doctor. Ante cualquier duda, comunícate con el administrador.</div>';
$html.='<div style="font-size:10px;color:#299;text-align:right;margin-top:8px;">Generado electrónicamente — no requiere firma</div>';
$html.='<div style="height:28px;background:linear-gradient(90deg,#eaf6fa 60%, #64acda 120%);margin-top:8px;border-radius:0 0 16px 16px;"></div>';

$nombre_limpio = preg_replace('/[^a-zA-Z0-9-_]/','_', $docname);
$mpdf = new \Mpdf\Mpdf([
    "format" => "A4",
    "margin_left" => 0,
    "margin_right" => 0,
    "margin_top" => 0,
    "margin_bottom" => 0
]);
$mpdf->SetTitle('Reporte de citas - '. $docname);
$mpdf->WriteHTML($html);
$mpdf->Output('reporte-citas-'.$nombre_limpio.'.pdf','D');
exit;
?>
