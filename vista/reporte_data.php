<?php
include 'db.php';

$variable = $_GET['variable'] ?? 'fecha_recepcion';
$tipo = $_GET['tipo'] ?? 'bar';

if($variable == 'fecha_recepcion') {
    $sql = "SELECT DATE_FORMAT(fecha_recepcion,'%Y-%m') as categoria, COUNT(*) as total 
            FROM formulario GROUP BY categoria ORDER BY categoria";
} else {
    $sql = "SELECT $variable as categoria, COUNT(*) as total FROM formulario GROUP BY $variable";
}

$res = $conn->query($sql);
$labels = [];
$values = [];

$total = 0;
$temp = [];
while($row = $res->fetch_assoc()){
    $cat = $row['categoria'] ?: 'Sin dato';
    $cant = (int)$row['total'];
    $temp[] = ['cat'=>$cat,'total'=>$cant];
    $total += $cant;
}

foreach($temp as $t){
    $labels[] = $t['cat'];
    $values[] = ($tipo=='pie') ? round(($t['total']/$total)*100,2) : $t['total'];
}

echo json_encode(['labels'=>$labels,'values'=>$values]);
