<?php
require('conexion.php');
require('funciones.php');

$data = obtenerDatos($pdo);
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="tablas.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['grupo_etnico','discapacidad','estado_civil','comuna']);
foreach($data as $row){
    fputcsv($out, $row);
}
fclose($out);
exit;
?>
